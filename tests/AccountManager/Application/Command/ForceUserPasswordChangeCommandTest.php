<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Application\Command;

use App\AccountManager\Application\Command\ForceUserPasswordChangeCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ForceUserPasswordChangeCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new ForceUserPasswordChangeCommand(Uuid::fromString('62a8da73-3397-49a5-a0ab-648cec5b1163'));

        self::assertEquals(
            Uuid::fromString('62a8da73-3397-49a5-a0ab-648cec5b1163'),
            $sut->userId
        );
    }
}
