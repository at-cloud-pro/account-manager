<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\AddBoardMember;

use App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberCommand
 */
final class AddBoardMemberCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new AddBoardMemberCommand(
            'test@example.com',
            Uuid::fromString('e23510fa-840a-4a2d-8056-d0e09e544bb4')
        );

        $this->assertEquals('test@example.com', $command->userEmail);
        $this->assertEquals(Uuid::fromString('e23510fa-840a-4a2d-8056-d0e09e544bb4'), $command->serviceId);
    }
}
