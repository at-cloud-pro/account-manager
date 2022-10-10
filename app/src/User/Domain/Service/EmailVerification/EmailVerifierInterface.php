<?php

declare(strict_types=1);

namespace App\User\Domain\Service\EmailVerification;

use App\User\Infrastructure\Doctrine\Entity\User;

interface EmailVerifierInterface
{
    public function markCodeCorrect(User $user, string $code): void;
}
