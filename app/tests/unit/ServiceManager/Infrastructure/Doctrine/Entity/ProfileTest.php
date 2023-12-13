<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

final class ProfileTest extends TestCase
{
    public function testConstructor(): void
    {
        $uuid = Uuid::v4();
        $user = $this->createStub(User::class);
        $externalService = $this->createStub(Service::class);
        $identifierType = 'email';
        $identifierValue = 'test@example.com';
        $createdAt = new \DateTimeImmutable();

        $profile = new Profile(
            $uuid,
            $user,
            $externalService,
            $identifierType,
            $identifierValue,
            $createdAt
        );

        $this->assertEquals($uuid, $profile->getId());
        $this->assertEquals($user, $profile->getUser());
        $this->assertEquals($externalService, $profile->getService());
        $this->assertEquals($identifierType, $profile->getIdentifierType());
        $this->assertEquals($identifierValue, $profile->getIdentifierValue());
        $this->assertEquals($createdAt, $profile->getCreatedAt());
    }

    public function testUse(): void
    {
        $uuid = Uuid::v4();
        $user = $this->createStub(User::class);
        $externalService = $this->createStub(Service::class);
        $identifierType = 'email';
        $identifierValue = 'test@example.com';
        $createdAt = new \DateTimeImmutable();

        $profile = new Profile(
            $uuid,
            $user,
            $externalService,
            $identifierType,
            $identifierValue,
            $createdAt
        );

        $profile->use(new \DateTimeImmutable('2021-01-01 00:00:00'));

        $this->assertEquals(new \DateTimeImmutable('2021-01-01 00:00:00'), $profile->getLastUsedAt());
    }
}
