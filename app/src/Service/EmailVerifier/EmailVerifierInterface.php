<?php

declare(strict_types=1);

namespace App\Service\EmailVerifier;

use App\Entity\User;

interface EmailVerifierInterface
{
    public function markCodeCorrect(User $user, string $code): void;
}
