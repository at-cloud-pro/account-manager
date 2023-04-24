<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Infrastructure\Doctrine\Entity;

use App\Common\Infrastructure\Doctrine\Entity\VerifyEmailCode;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Common\Infrastructure\Doctrine\Entity\VerifyEmailCode
 */
final class VerifyEmailCodeTest extends TestCase
{
    public function testMarkingUserAsEmailVerified(): void
    {
        $userMock = $this->createMock(\App\User\Infrastructure\Doctrine\Entity\User\User::class);

        $sut = new VerifyEmailCode('123456', $userMock, new \DateTimeImmutable('2022-01-01 10:00'));
        self::assertNull($sut->getUsedAt());

        $sut->markUsed(new \DateTimeImmutable('2022-01-01 12:00'));
        self::assertEquals(new \DateTimeImmutable('2022-01-01 12:00'), $sut->getUsedAt());
    }
}
