<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command;

use Symfony\Component\Uid\Uuid;

final readonly class ChangePasswordCommand
{
    public function __construct(public Uuid $userId, public string $newPassword) {}
}
