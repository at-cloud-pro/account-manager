<?php

declare(strict_types=1);

namespace App\Tests\Unit\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\UseProfileCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UseProfileCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new UseProfileCommand(
            Uuid::fromString('8e222a3c-ea24-4878-9bf9-fe4c47bbc3e7'),
            new \DateTimeImmutable('2021-01-01 00:00:00')
        );

        self::assertEquals(new \DateTimeImmutable('2021-01-01 00:00:00'), $sut->usedAt);
        self::assertTrue($sut->profileId->equals(Uuid::fromString('8e222a3c-ea24-4878-9bf9-fe4c47bbc3e7')));
    }
}
