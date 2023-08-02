<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\UI\Cookie;

use App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookieFlyweight;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class RememberedUserCookieFlyweightTest extends TestCase
{
    public function testFieldsDeclaration(): void
    {
        $sut = new RememberedUserCookieFlyweight('Test Name', 'test.email@example.com');
        self::assertSame('Test Name', $sut->name);
        self::assertSame('test.email@example.com', $sut->email);
    }
}
