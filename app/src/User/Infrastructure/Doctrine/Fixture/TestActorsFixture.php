<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Doctrine\Fixture;

use App\User\Domain\Service\UserFactory\UserFactoryInterface;
use App\User\Domain\Service\UserFactory\UserRegistrationSource;
use App\User\Domain\UserRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class TestActorsFixture extends Fixture
{
    private readonly UserFactoryInterface $userFactory;

    public function __construct(UserFactoryInterface $userFactory)
    {
        $this->userFactory = $userFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $john = $this->userFactory->createNew(
            Uuid::fromString('44ac01e2-25bd-4ca4-b709-cd09ff584d73'),
            'John Doe',
            'john.doe@example.com',
            'awesomejoe',
            [UserRole::User, UserRole::Administrator],
            UserRegistrationSource::FromAppFixtures
        );

        $manager->persist($john);
        $this->setReference($john->getEmail(), $john);

        $alice = $this->userFactory->createNew(
            Uuid::fromString('c8200823-04a2-4bb7-b0e1-563e02bb9dda'),
            'Alice Doe',
            'alice.doe@example.com',
            'awesomealice',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $alice->verifyEmail(new \DateTimeImmutable());

        $manager->persist($alice);
        $this->setReference($alice->getEmail(), $alice);

        $manager->flush();
    }
}
