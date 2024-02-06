<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Domain\Role\Description;

use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use PHPUnit\Framework\TestCase;

final class EmptyRoleDescriptionTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new EmptyRoleDescription();
        self::assertNull($sut->getText());
    }
}
