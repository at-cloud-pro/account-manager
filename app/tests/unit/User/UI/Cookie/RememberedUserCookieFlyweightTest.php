<?php

declare(strict_types=1);

namespace App\Tests\unit\User\UI\Cookie;

use App\User\UI\Cookie\RememberedUserStore\RememberedUserCookieFlyweight;
use PHPUnit\Framework\TestCase;

final class RememberedUserCookieFlyweightTest extends TestCase
{
    public function testFieldsDeclaration(): void
    {
        $sut = new RememberedUserCookieFlyweight('Test Name', 'test.email@example.com');
        self::assertSame('Test Name', $sut->name);
        self::assertSame('test.email@example.com', $sut->email);
    }

    public function testNameIsReadonly(): void
    {
        $this->expectErrorMessage('Cannot modify readonly property');

        $sut = new RememberedUserCookieFlyweight('Test Name', 'test.email@example.com');
        $sut->name = 'New Name';
    }

    public function testEmailIsReadonly(): void
    {
        $this->expectErrorMessage('Cannot modify readonly property');

        $sut = new RememberedUserCookieFlyweight('Test Name', 'test.email@example.com');
        $sut->email = 'New Name';
    }
}
