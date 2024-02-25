<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Security\Voter;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<non-empty-string, Service> */
final class ChangeServiceOwnerVoter extends Voter
{
    private const string ATTRIBUTE = 'change_owner';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && $subject instanceof Service;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        if (!$currentUser instanceof User) {
            return false;
        }

        if ($currentUser->hasRole(UserRole::Administrator)) {
            return true;
        }

        /** @var Service $externalService */
        $externalService = $subject;

        /** @var User $currentServiceOwner */
        $currentServiceOwner = $externalService->getOwner();

        return $currentServiceOwner->getId()->equals($currentUser->getId());
    }
}
