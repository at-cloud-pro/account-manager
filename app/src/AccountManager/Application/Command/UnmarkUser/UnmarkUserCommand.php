<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\UnmarkUser;

use Symfony\Component\Uid\Uuid;

final class UnmarkUserCommand
{
    public readonly Uuid $userId;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }
}
