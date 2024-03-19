<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Domain\Role\Name;

use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use PHPUnit\Framework\TestCase;

final class RoleFriendlyNameTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new RoleFriendlyName('Regular user');
        self::assertSame('Regular user', $sut->value);
    }

    public function testEquals(): void
    {
        $sut = new RoleFriendlyName('Regular user');
        $other = new RoleFriendlyName('Regular user');
        self::assertTrue($sut->equals($other));
    }
}
