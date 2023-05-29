<?php

declare(strict_types=1);

namespace App\Tests\unit\Profile\Infrastructure\Doctrine\Entity;

use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\Profile\Infrastructure\Doctrine\Entity\Profile
 *
 * @internal
 */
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
}
