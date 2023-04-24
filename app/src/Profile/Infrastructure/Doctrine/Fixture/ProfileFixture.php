<?php

declare(strict_types=1);

namespace App\Profile\Infrastructure\Doctrine\Fixture;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Fixture\ExternalServiceFixture;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class ProfileFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        /** @var User $john */
        $john = $this->getReference('john.doe@example.com');

        /** @var ExternalService $mockService1 */
        $mockService1 = $this->getReference('942374d2-57d5-4deb-80c6-68713b3dbcd9');

        $idProfile = new Profile(
            Uuid::fromString('b1011732-1f34-4086-8f7e-84674004a490'),
            $john,
            $mockService1,
            'id',
            $john->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $manager->persist($idProfile);

        /** @var ExternalService $mockService2 */
        $mockService2 = $this->getReference('e01ab6f5-782d-4af2-a188-56d14958d986');

        $emailProfile = new Profile(
            Uuid::fromString('ac15c8b0-c70f-4f28-9ae4-95a1a5ea13b1'),
            $john,
            $mockService2,
            'email',
            $john->getEmail(),
            new \DateTimeImmutable()
        );

        $manager->persist($emailProfile);

        $manager->flush();
    }

    /** @return class-string[] */
    public function getDependencies(): array
    {
        return [
            ExternalServiceFixture::class,
            TestActorsFixture::class,
        ];
    }
}
