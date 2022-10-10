<?php

declare(strict_types=1);

namespace App\User\Domain\Service\UserPasswordChanger;

interface CurrentUserPasswordChangerInterface
{
    public function changePassword(string $newPassword): void;
}
