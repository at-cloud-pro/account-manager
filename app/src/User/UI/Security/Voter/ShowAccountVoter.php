<?php

declare(strict_types=1);

namespace App\User\UI\Security\Voter;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ShowAccountVoter extends Voter
{
    private const ATTRIBUTE = 'account.view';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && ($subject instanceof User || $subject === null);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        if (!$currentUser instanceof User) {
            return false;
        }

        if($subject === null) {
            return false;
        }

        if ($currentUser->hasRole(UserRole::Administrator)) {
            return true;
        }

        return $currentUser->getId()->equals($subject->getId());
    }
}
