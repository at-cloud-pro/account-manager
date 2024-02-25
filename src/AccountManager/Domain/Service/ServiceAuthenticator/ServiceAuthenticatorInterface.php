<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\ServiceAuthenticator;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;

interface ServiceAuthenticatorInterface
{
    public function isUserAllowedToSignIn(User $user, Service $service): bool;
}
