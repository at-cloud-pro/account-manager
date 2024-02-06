<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Domain\Role\Description;

use App\ServiceManager\Domain\Role\Description\RoleDescription;
use PHPUnit\Framework\TestCase;

final class RoleDescriptionTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new RoleDescription('Lorem ipsum dolor sit amet');
        self::assertSame('Lorem ipsum dolor sit amet', $sut->getText());
    }
}
