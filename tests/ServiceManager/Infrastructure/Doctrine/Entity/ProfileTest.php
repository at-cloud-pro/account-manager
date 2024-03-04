<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Infrastructure\Doctrine\Entity;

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
        $user = self::createStub(User::class);
        $externalService = self::createStub(Service::class);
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

        self::assertEquals($uuid, $profile->getId());
        self::assertEquals($user, $profile->getUser());
        self::assertEquals($externalService, $profile->getService());
        self::assertEquals($identifierType, $profile->getIdentifierType());
        self::assertEquals($identifierValue, $profile->getIdentifierValue());
        self::assertEquals($createdAt, $profile->getCreatedAt());
    }

    public function testUse(): void
    {
        $uuid = Uuid::v4();
        $user = self::createStub(User::class);
        $externalService = self::createStub(Service::class);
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

        self::assertEquals(new \DateTimeImmutable('2021-01-01 00:00:00'), $profile->getLastUsedAt());
    }
}
