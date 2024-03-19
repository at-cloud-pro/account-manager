<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\CreateProfileCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CreateProfileCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new CreateProfileCommand(
            Uuid::fromString('72cd9903-a610-4fe2-b7e0-db99ced03c0a'),
            Uuid::fromString('5a212f9d-c4f5-405c-9bf2-68e8c4e0bfd4'),
            Uuid::fromString('79300b04-1257-4a8f-bc89-98fb20718393'),
            'id'
        );

        self::assertEquals(Uuid::fromString('72cd9903-a610-4fe2-b7e0-db99ced03c0a'), $command->profileId);
        self::assertEquals(Uuid::fromString('5a212f9d-c4f5-405c-9bf2-68e8c4e0bfd4'), $command->serviceId);
        self::assertEquals(Uuid::fromString('79300b04-1257-4a8f-bc89-98fb20718393'), $command->userId);
        self::assertSame('id', $command->identifierType);
    }
}
