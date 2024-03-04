<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class ProfileFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $this->loadProfilesForService1($manager);
        $this->loadProfilesForService2($manager);
        $this->loadProfilesForService8($manager);

        $manager->flush();
    }

    private function loadProfilesForService1(ObjectManager $manager): void
    {
        /** @var Service $service */
        $service = $this->getReference('942374d2-57d5-4deb-80c6-68713b3dbcd9');

        /** @var User $john */
        $john = $this->getReference('john.doe@example.com');

        /** @var User $alice */
        $alice = $this->getReference('alice.doe@example.com');

        $johnIdProfile = new Profile(
            Uuid::fromString('b1011732-1f34-4086-8f7e-84674004a490'),
            $john,
            $service,
            'id',
            $john->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $aliceIdProfile = new Profile(
            Uuid::fromString('3b64d3db-b1f6-4745-9587-bffbb71a625d'),
            $alice,
            $service,
            'id',
            $alice->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $manager->persist($johnIdProfile);
        $manager->persist($aliceIdProfile);
    }

    private function loadProfilesForService2(ObjectManager $manager): void
    {
        /** @var Service $service */
        $service = $this->getReference('e01ab6f5-782d-4af2-a188-56d14958d986');

        /** @var User $john */
        $john = $this->getReference('john.doe@example.com');

        /** @var User $alice */
        $alice = $this->getReference('alice.doe@example.com');

        $johnEmailProfile = new Profile(
            Uuid::fromString('ac15c8b0-c70f-4f28-9ae4-95a1a5ea13b1'),
            $john,
            $service,
            'email',
            $john->getEmail()->toString(),
            new \DateTimeImmutable()
        );

        $aliceEmailProfile = new Profile(
            Uuid::fromString('18e5788f-35af-4e90-b2de-1e8c04207426'),
            $alice,
            $service,
            'email',
            $alice->getEmail()->toString(),
            new \DateTimeImmutable()
        );

        $manager->persist($johnEmailProfile);
        $manager->persist($aliceEmailProfile);
    }

    private function loadProfilesForService8(ObjectManager $manager): void
    {
        /** @var Service $service */
        $service = $this->getReference('ba47ebe7-7b17-4259-8867-929d5797ed0f');
        $roles = $service->getRoles();

        /** @var User $john */
        $john = $this->getReference('john.doe@example.com');
        $johnProfile = new Profile(
            Uuid::fromString('bd6a6bc3-ca82-4772-89ac-cd6def8c8420'),
            $john,
            $service,
            'id',
            $john->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        foreach ($roles as $role) {
            $johnProfile->assignRole($role);
        }

        $manager->persist($johnProfile);

        /** @var User $alice */
        $alice = $this->getReference('alice.doe@example.com');
        $aliceProfile = new Profile(
            Uuid::fromString('a6bc36b1-7371-4bfa-9de8-9768d601a7a0'),
            $alice,
            $service,
            'id',
            $alice->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        foreach ($roles as $role) {
            $aliceProfile->assignRole($role);
        }

        $manager->persist($aliceProfile);

        /** @var User $rick */
        $rick = $this->getReference('rick.doe@example.com');
        $rickProfile = new Profile(
            Uuid::fromString('49a82c31-7bc9-4871-92ca-f2f465d2c005'),
            $rick,
            $service,
            'id',
            $rick->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        $assignableRoles = $roles->filter(
            fn (ServiceRole $role) => 'Content creator' !== $role->getFriendlyName()->value
            && 'Content editor' !== $role->getFriendlyName()->value
        );

        foreach ($assignableRoles as $role) {
            $rickProfile->assignRole($role);
        }

        $manager->persist($rickProfile);

        /** @var User $susan */
        $susan = $this->getReference('susan.doe@example.com');
        $susanProfile = new Profile(
            Uuid::fromString('7f896d23-0a3f-46e0-9c52-5b6fd948e4a0'),
            $susan,
            $service,
            'id',
            $susan->getId()->toRfc4122(),
            new \DateTimeImmutable()
        );

        foreach ($roles as $role) {
            $susanProfile->assignRole($role);
        }

        $manager->persist($susanProfile);
    }

    /** @return array<class-string<FixtureInterface>> */
    public function getDependencies(): array
    {
        return [
            ServiceFixture::class,
            TestActorsFixture::class,
        ];
    }
}
