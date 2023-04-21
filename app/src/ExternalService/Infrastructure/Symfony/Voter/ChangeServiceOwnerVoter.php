<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Symfony\Voter;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceBoard;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ChangeServiceOwnerVoter extends Voter
{
    private const ATTRIBUTE = 'change_owner';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && $subject instanceof ExternalService;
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

        /** @var ExternalService $externalService */
        $externalService = $subject;
        $currentServiceOwner = $externalService->getOwner();

        return $currentServiceOwner->getId()->equals($currentUser->getId());
    }
}
