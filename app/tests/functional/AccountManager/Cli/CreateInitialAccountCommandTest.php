<?php

declare(strict_types=1);

namespace App\Tests\functional\AccountManager\Cli;

use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\AccountManager\UI\Command\CreateInitialAccountCommand
 */
final class CreateInitialAccountCommandTest extends KernelTestCase
{
    private Application $application;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->application = new Application($kernel);

        $container = $kernel->getContainer();

        /** @var \App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository $userRepository */
        $userRepository = $container->get(UserRepository::class);

        $this->userRepository = $userRepository;

        parent::setUp();
    }

    public function testUserIsCreatedWithCorrectEmail(): void
    {
        $command = $this->application->find('app:accounts:create-initial');
        $commandTester = new CommandTester($command);
        $commandTester->execute([]);

        $commandTester->assertCommandIsSuccessful();

        $account = $this->userRepository->findOneBy(['name' => 'Initial Admin Account']);

        self::assertNotNull($account);

        // check email
        [$uuid, $domain] = explode('@', $account->getEmail());

        self::assertTrue(Uuid::isValid($uuid));
        self::assertSame('example.com', $domain);
    }
}
