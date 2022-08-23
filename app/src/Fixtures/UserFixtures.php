<?php

declare(strict_types=1);

namespace App\Fixtures;

use App\Service\UserFactoryInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

class UserFixtures extends Fixture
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
            'awesomejoe'
        );

        $manager->persist($testUser);
        $manager->flush();
    }
}
