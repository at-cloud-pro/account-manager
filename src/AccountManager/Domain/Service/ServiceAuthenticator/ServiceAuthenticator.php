<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\ServiceAuthenticator;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;

final class ServiceAuthenticator implements ServiceAuthenticatorInterface
{
    public function isUserAllowedToSignIn(User $user, Service $service): bool
    {
        $authorizationStrategy = $service->getAuthorizationStrategy();

        $type = $authorizationStrategy->getType();
        $context = $authorizationStrategy->getContext();

        if (AuthorizationType::ALLOW_ALL === $type) {
            return !$this->userMatchesCriteria($user, $context);
        }

        return $this->userMatchesCriteria($user, $context);
    }

    private function userMatchesCriteria(User $user, AuthorizationContext $context): bool
    {
        $userEmail = $user->getEmail();

        $matchesEmail = $context->getEmails()->has($userEmail);
        $matchesEmailDomain = $context->getEmailDomains()->has($userEmail->getDomain());

        return $matchesEmail || $matchesEmailDomain;
    }
}
