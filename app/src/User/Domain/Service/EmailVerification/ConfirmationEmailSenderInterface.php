<?php

declare(strict_types=1);

namespace App\User\Domain\Service\EmailVerification;

use App\User\Infrastructure\Doctrine\Entity\User\User;

interface ConfirmationEmailSenderInterface
{
    public function sendVerificationEmail(User $user): void;

    public function canSendNextEmail(User $user): bool;
}
