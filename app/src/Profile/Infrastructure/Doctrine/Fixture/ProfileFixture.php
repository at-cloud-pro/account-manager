<?php

declare(strict_types=1);

namespace App\Profile\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Fixture\ServiceFixture;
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

        /** @var User $alice */
        $alice = $this->getReference('alice.doe@example.com');

        /** @var Service $mockService1 */
        $mockService1 = $this->getReference('942374d2-57d5-4deb-80c6-68713b3dbcd9');

        /** @var Service $mockService2 */
        $mockService2 = $this->getReference('e01ab6f5-782d-4af2-a188-56d14958d986');

        $johnIdProfile = new Profile(
            Uuid::fromString('b1011732-1f34-4086-8f7e-84674004a490'),
            $john,
            $mockService1,
            'id',
            $john->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $manager->persist($johnIdProfile);

        $johnEmailProfile = new Profile(
            Uuid::fromString('ac15c8b0-c70f-4f28-9ae4-95a1a5ea13b1'),
            $john,
            $mockService2,
            'email',
            $john->getEmail(),
            new \DateTimeImmutable()
        );

        $manager->persist($johnEmailProfile);

        $aliceIdProfile = new Profile(
            Uuid::fromString('3b64d3db-b1f6-4745-9587-bffbb71a625d'),
            $alice,
            $mockService1,
            'id',
            $alice->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $manager->persist($aliceIdProfile);

        $aliceEmailProfile = new Profile(
            Uuid::fromString('18e5788f-35af-4e90-b2de-1e8c04207426'),
            $alice,
            $mockService2,
            'email',
            $alice->getEmail(),
            new \DateTimeImmutable()
        );

        $manager->persist($aliceEmailProfile);
        $manager->flush();
    }

    /** @return class-string[] */
    public function getDependencies(): array
    {
        return [
            ServiceFixture::class,
            TestActorsFixture::class,
        ];
    }
}
