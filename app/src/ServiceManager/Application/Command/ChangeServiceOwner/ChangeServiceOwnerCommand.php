<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\ChangeServiceOwner;

use Symfony\Component\Uid\Uuid;

final readonly class ChangeServiceOwnerCommand
{
    public Uuid $boardMemberId;

    public function __construct(Uuid $boardMemberId)
    {
        $this->boardMemberId = $boardMemberId;
    }
}
