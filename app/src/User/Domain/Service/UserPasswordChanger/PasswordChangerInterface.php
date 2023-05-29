<?php

declare(strict_types=1);

namespace App\User\Domain\Service\UserPasswordChanger;

interface PasswordChangerInterface
{
    public function changePassword(string $newPassword): void;
}
