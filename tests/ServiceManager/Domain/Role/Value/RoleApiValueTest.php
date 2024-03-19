<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Domain\Role\Value;

use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use PHPUnit\Framework\TestCase;

final class RoleApiValueTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new RoleApiValue('ROLE_USER');
        self::assertSame('ROLE_USER', $sut->value);
    }

    public function testEquals(): void
    {
        $sut = new RoleApiValue('ROLE_USER');
        $other = new RoleApiValue('ROLE_USER');
        self::assertTrue($sut->equals($other));
    }
}
