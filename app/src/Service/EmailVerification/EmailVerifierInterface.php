<?php

declare(strict_types=1);

namespace App\Service\EmailVerification;

use App\Entity\User;

interface EmailVerifierInterface
{
    public function markCodeCorrect(User $user, string $code): void;
}
