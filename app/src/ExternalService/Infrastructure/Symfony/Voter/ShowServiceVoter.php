<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Symfony\Voter;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceBoard;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ShowServiceVoter extends Voter
{
    private const ATTRIBUTE = 'show';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && $subject instanceof ExternalService;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        /** @var ExternalService $externalService */
        $externalService = $subject;

        $userIsAdmin = $user->hasRole(UserRole::Administrator);

        if ($userIsAdmin) {
            return true;
        }

        $board = $externalService->getBoard();

        $userBoardRoles = $board->filter(
            fn (ExternalServiceBoard $board) => $board->getUser()->getId()->equals($user->getId())
        );

        return count($userBoardRoles) > 0;
    }
}
