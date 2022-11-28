<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Infrastructure\Doctrine\Entity;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\User\Infrastructure\Doctrine\Entity\User\User
 */
final class UserTest extends TestCase
{
    public function testMarkingUserAsEmailVerified(): void
    {
        $sut = new User\User();
        $sut->setRoles([User\User::ROLE_USER]);

        $sut->verifyEmail(new \DateTimeImmutable());

        $roles = $sut->getRoles();

        self::assertCount(2, $roles);
        self::assertSame([User::ROLE_USER, 'ROLE_EMAIL_VERIFIED'], $roles);
    }

    public function testMarkingUserToRemoval(): void
    {
        $initiator = $this->createMock(User::class);

        $sut = new User();
        $sut->setRoles([User::ROLE_USER]);

        $sut->markAccountForRemoval($initiator);

        $roles = $sut->getRoles();

        self::assertCount(2, $roles);
        self::assertSame([User::ROLE_USER, User::ROLE_ACCOUNT_FOR_REMOVAL], $roles);
    }

    public function testUnmarkingUser(): void
    {
        $sut = new User();
        $sut->setRoles([User::ROLE_USER, User::ROLE_ACCOUNT_FOR_REMOVAL]);

        $sut->unmark();

        $roles = $sut->getRoles();

        self::assertCount(1, $roles);
        self::assertSame([User::ROLE_USER], $roles);
    }
}
