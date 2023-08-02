<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Domain\Service\UserFactory\UserFactoryInterface;
use App\AccountManager\Domain\Service\UserFactory\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\Uid\Uuid;

final class BackgroundUserFixture extends Fixture
{
    private readonly UserFactoryInterface $userFactory;

    public function __construct(UserFactoryInterface $userFactory)
    {
        $this->userFactory = $userFactory;
    }

    /** @throws \Exception */
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        foreach (range(0, 9) as $i) {
            $user = $this->userFactory->createNew(
                Uuid::v4(),
                $faker->name(),
                $faker->unique()->email(),
                $faker->password(),
                [UserRole::User],
                UserRegistrationSource::FromAppFixtures
            );

            if (0 === random_int(0, 1)) {
                $user->confirmEmailAddress(new \DateTimeImmutable());
            }

            $manager->persist($user);

            $faker->unique(true);
        }
        $manager->flush();
    }
}
