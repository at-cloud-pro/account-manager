<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\RemoveBoardMember;

use App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberCommand
 */
final class RemoveBoardMemberCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new RemoveBoardMemberCommand(Uuid::fromString('68e04107-0786-483f-b87a-d080068fd127'));

        $this->assertEquals(Uuid::fromString('68e04107-0786-483f-b87a-d080068fd127'), $command->boardMemberId);
    }
}
