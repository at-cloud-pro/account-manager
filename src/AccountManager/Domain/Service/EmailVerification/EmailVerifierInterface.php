<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;

interface EmailVerifierInterface
{
    public function markCodeCorrect(User $user, string $code): void;
}
