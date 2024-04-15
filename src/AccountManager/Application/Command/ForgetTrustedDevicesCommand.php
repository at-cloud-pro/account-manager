<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command;

use Symfony\Component\Uid\Uuid;

final readonly class ForgetTrustedDevicesCommand
{
    public Uuid $userId;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }
}
