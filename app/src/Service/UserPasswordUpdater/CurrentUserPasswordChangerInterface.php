<?php

declare(strict_types=1);

namespace App\Service\UserPasswordUpdater;

interface CurrentUserPasswordChangerInterface
{
    public function changePassword(string $newPassword): void;
}
