<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\UserPasswordChanger;

interface PasswordChangerInterface
{
    public function changePassword(string $newPassword): void;
}
