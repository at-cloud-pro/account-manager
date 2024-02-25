<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Security\Voter;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<non-empty-string, Service> */
final class ViewServiceVoter extends Voter
{
    private const string ATTRIBUTE = 'view';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && $subject instanceof Service;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        /** @var Service $externalService */
        $externalService = $subject;

        $userIsAdmin = $user->hasRole(UserRole::Administrator);

        if ($userIsAdmin) {
            return true;
        }

        $board = $externalService->getBoard();

        $userBoardRoles = $board->filter(
            fn (ServiceBoard $board) => $board->getUser()->getId()->equals($user->getId())
        );

        return count($userBoardRoles) > 0;
    }
}
