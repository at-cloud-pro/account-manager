<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Cli;

use App\User\Domain\Event\UserConfirmedEmailEvent;
use App\User\Domain\Event\UserPasswordWasChangedEvent;
use App\User\Domain\Event\UserWasCreatedEvent;
use App\User\Domain\Service\UserFactory\UserRegistrationSource;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * @internal
 *
 * @covers \App\User\UI\Command\RecreateUserEventsCommand
 */
final class RecreateUserEventsCommandTest extends KernelTestCase
{
    private Application $application;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->application = new Application($kernel);

        $container = $kernel->getContainer();

        /** @var UserRepository $userRepository */
        $userRepository = $container->get(UserRepository::class);

        $this->userRepository = $userRepository;

        parent::setUp();
    }

    public function testOnProperlyFixtureDatabase(): void
    {
        $command = $this->application->find('app:accounts:recreate-events');
        $commandTester = new CommandTester($command);
        $commandTester->execute([]);

        $commandTester->assertCommandIsSuccessful();
        self::assertStringContainsString('[OK] All users have at least one event each. Nothing to do, exiting.', $commandTester->getDisplay());
    }

    public function testOnDatabaseWhereUsersDoNotHaveEvents(): void
    {
        // that's how the database will look once migration will be executed
        $allUsers = $this->userRepository->findAll();
        foreach ($allUsers as $user) {
            $user->setEvents(new ArrayCollection());
            $this->userRepository->add($user, true);
        }

        $command = $this->application->find('app:accounts:recreate-events');
        $commandTester = new CommandTester($command);
        $commandTester->execute([]);

        $commandTester->assertCommandIsSuccessful();
        self::assertStringContainsString('[INFO] Found 17 users without events.', $commandTester->getDisplay());
        self::assertStringContainsString('[OK] Events were filled for all mentioned above accounts.', $commandTester->getDisplay());

        /** @var User $alice */
        $alice = $this->userRepository->findOneBy(['email' => 'alice.doe@example.com']);

        self::assertCount(3, $alice->getEvents());
        [$createdUserEvent, $passwordChangedEvent, $emailConfirmedEvent] = $alice->getEvents();

        self::assertInstanceOf(UserWasCreatedEvent::class, $createdUserEvent);
        self::assertEquals($alice->getCreatedAt(), $createdUserEvent->getOccurredOn());
        self::assertEquals('alice.doe@example.com', $createdUserEvent->getPayload()['email']);
        self::assertEquals(UserRegistrationSource::FromAppFixtures, $createdUserEvent->getPayload()['source']);

        self::assertInstanceOf(UserPasswordWasChangedEvent::class, $passwordChangedEvent);
        self::assertEquals($alice->getPasswordLastChange(), $passwordChangedEvent->getOccurredOn());
        self::assertEquals([], $passwordChangedEvent->getPayload());

        self::assertInstanceOf(UserConfirmedEmailEvent::class, $emailConfirmedEvent);
        self::assertEquals([], $emailConfirmedEvent->getPayload());

        /** @var User $john */
        $john = $this->userRepository->findOneBy(['email' => 'john.doe@example.com']);
        self::assertCount(2, $john->getEvents());

        [$createdUserEvent, $passwordChangedEvent] = $alice->getEvents();

        self::assertInstanceOf(UserWasCreatedEvent::class, $createdUserEvent);
        self::assertInstanceOf(UserPasswordWasChangedEvent::class, $passwordChangedEvent);
    }
}
