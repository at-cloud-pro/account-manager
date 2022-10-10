<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Infrastructure\Doctrine;

use App\User\Infrastructure\Doctrine\Entity\User;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\User\Infrastructure\Doctrine\Entity\User
 */
final class UserTest extends TestCase
{
    public function testMarkingUserAsEmailVerified(): void
    {
        $sut = new User();
        $sut->setRoles([User::ROLE_USER]);

        $sut->confirmEmailIsVerified();

        $roles = $sut->getRoles();

        self::assertCount(2, $roles);
        self::assertSame([User::ROLE_USER, 'ROLE_EMAIL_VERIFIED'], $roles);
    }
}
