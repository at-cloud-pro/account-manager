<?php

declare(strict_types=1);

namespace App\Service\EmailVerifier;

use App\Entity\User;

interface EmailSenderInterface
{
    public function sendVerificationEmail(User $user): void;

    public function canSendNextEmail(User $user): bool;
}
