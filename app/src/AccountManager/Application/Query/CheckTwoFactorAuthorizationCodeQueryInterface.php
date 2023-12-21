<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Query;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;

interface CheckTwoFactorAuthorizationCodeQueryInterface
{
    public function __invoke(User $user, string $code): bool;
}
