<?php

declare(strict_types=1);

namespace App\Fixture;

use App\Service\UserFactory\UserFactoryInterface;
use App\Service\UserFactory\UserRegistrationSource;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class UserFixture extends Fixture
{
    private readonly UserFactoryInterface $userFactory;

    public function __construct(UserFactoryInterface $userFactory)
    {
        $this->userFactory = $userFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $testUser = $this->userFactory->createNew(
            Uuid::v4(),
            'John Doe',
            'john.doe@example.com',
            'awesomejoe',
            ['ROLE_USER', 'ROLE_ADMIN'],
            UserRegistrationSource::FROM_APP_FIXTURES
        );

        $admin = $this->userFactory->createNew(
            Uuid::v4(),
            'Alice Doe',
            'alice.doe@example.com',
            'awesomealice',
            ['ROLE_USER'],
            UserRegistrationSource::FROM_APP_FIXTURES
        );

        $manager->persist($testUser);
        $manager->persist($admin);
        $manager->flush();
    }
}
