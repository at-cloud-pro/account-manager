<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\RemoveMarkedUser;

use Symfony\Component\Uid\Uuid;

final class RemoveMarkedUserCommand
{
    public readonly Uuid $userId;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }
}
