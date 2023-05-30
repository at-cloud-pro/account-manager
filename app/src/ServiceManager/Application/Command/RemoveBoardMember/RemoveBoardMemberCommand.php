<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\RemoveBoardMember;

use Symfony\Component\Uid\Uuid;

final readonly class RemoveBoardMemberCommand
{
    public Uuid $boardMemberId;

    public function __construct(Uuid $boardMemberId)
    {
        $this->boardMemberId = $boardMemberId;
    }
}
