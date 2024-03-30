<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Infrastructure\Doctrine\Entity\User;

use App\AccountManager\Domain\Event\UserWasMarkedToBeRemovedEvent;
use App\Tests\PhpUnit\Mock\MockUserFactory;
use PHPUnit\Framework\TestCase;
use Scheb\TwoFactorBundle\Model\Totp\TotpConfiguration;
use Symfony\Component\Uid\Uuid;

final class UserTest extends TestCase
{
    public function testUserCanBeMarkedForRemoval(): void
    {
        $user = MockUserFactory::getFirst();
        $user2 = MockUserFactory::getSecond();

        self::assertCount(1, $user->getEvents());
        $user->markAccountForRemoval($user2);

        $events = $user->getEvents();
        self::assertCount(2, $events);

        $event = $events[1];
        self::assertInstanceOf(UserWasMarkedToBeRemovedEvent::class, $event);
        self::assertEquals(Uuid::fromString('00000000-0000-0002-0000-000000000000'), $event->getPayload()['initiator']['id']);
        self::assertEquals('Mock test user 2', $event->getPayload()['initiator']['name']);
    }

    public function testIsTotpAuthenticationEnabled(): void
    {
        $user = MockUserFactory::getFirst();
        self::assertFalse($user->isTotpAuthenticationEnabled());

        $user->configureTwoFactorAuthentication('secret');
        self::assertFalse($user->isTotpAuthenticationEnabled());

        $user->confirmTwoFactorAuthenticationSetupSuccess();
        self::assertTrue($user->isTotpAuthenticationEnabled());

        $user->revokeTwoFactorAuthorization();
        self::assertFalse($user->isTotpAuthenticationEnabled());
    }

    public function testConfigureTwoFactorAuthentication(): void
    {
        $user = MockUserFactory::getFirst();
        self::assertNull($user->getTotpAuthenticationConfiguration());

        $user->configureTwoFactorAuthentication('secret');
        self::assertNotNull($user->getTotpAuthenticationConfiguration());

        $user->revokeTwoFactorAuthorization();
        self::assertNull($user->getTotpAuthenticationConfiguration());
    }

    public function testRevokeTwoFactorAuthorization(): void
    {
        $user = MockUserFactory::getFirst();
        $user->configureTwoFactorAuthentication('secret');
        $user->confirmTwoFactorAuthenticationSetupSuccess();

        self::assertTrue($user->isTotpAuthenticationEnabled());

        $user->revokeTwoFactorAuthorization();
        self::assertFalse($user->isTotpAuthenticationEnabled());
    }

    public function testGetTotpAuthenticationUsername(): void
    {
        $user = MockUserFactory::getFirst();
        self::assertEquals($user->getEmail()->toString(), $user->getTotpAuthenticationUsername());
    }

    public function testConfirmTwoFactorAuthenticationSetupSuccess(): void
    {
        $user = MockUserFactory::getFirst();
        $user->configureTwoFactorAuthentication('secret');
        self::assertFalse($user->isTotpAuthenticationEnabled());

        $user->confirmTwoFactorAuthenticationSetupSuccess();
        self::assertTrue($user->isTotpAuthenticationEnabled());
    }

    public function testGetTotpAuthenticationConfiguration(): void
    {
        $user = MockUserFactory::getFirst();
        self::assertNull($user->getTotpAuthenticationConfiguration());

        $user->configureTwoFactorAuthentication('secret');
        $user->confirmTwoFactorAuthenticationSetupSuccess();

        self::assertEquals(
            new TotpConfiguration('secret', TotpConfiguration::ALGORITHM_SHA1, 30, 6),
            $user->getTotpAuthenticationConfiguration()
        );
    }

    public function testGetTrustedTokenVersion(): void
    {
        $user = MockUserFactory::getFirst();
        self::assertEquals(0, $user->getTrustedTokenVersion());
    }

    public function testInvalidateAllTrustedDevices(): void
    {
        $user = MockUserFactory::getFirst();
        $user->invalidateAllTrustedDevices();
        self::assertEquals(1, $user->getTrustedTokenVersion());
    }
}
