<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode
 */
final class VerifyEmailCodeTest extends TestCase
{
    public function testMarkingUserAsEmailVerified(): void
    {
        $userMock = $this->createMock(User::class);

        $sut = new ConfirmEmailCode('123456', $userMock, new \DateTimeImmutable('2022-01-01 10:00'));
        self::assertNull($sut->getUsedAt());

        $sut->markUsed(new \DateTimeImmutable('2022-01-01 12:00'));
        self::assertEquals(new \DateTimeImmutable('2022-01-01 12:00'), $sut->getUsedAt());
    }
}
