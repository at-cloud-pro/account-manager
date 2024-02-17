<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Security\Voter;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<non-empty-string, User|null> */
final class ShowAccountVoter extends Voter
{
    private const string ATTRIBUTE = 'account.view';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && ($subject instanceof User || null === $subject);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        if (!$currentUser instanceof User) {
            return false;
        }

        if (null === $subject) {
            return false;
        }

        if ($currentUser->hasRole(UserRole::Administrator)) {
            return true;
        }

        return $currentUser->getId()->equals($subject->getId());
    }
}
