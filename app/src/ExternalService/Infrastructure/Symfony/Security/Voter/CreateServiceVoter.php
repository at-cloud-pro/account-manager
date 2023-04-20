<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Symfony\Security\Voter;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class CreateServiceVoter extends Voter
{
    private const ATTRIBUTE = 'create';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && ExternalService::class === $subject;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if(!$user instanceof User) {
            return false;
        }

        $userIsAdmin = $user->hasRole(UserRole::Administrator);

        if($userIsAdmin){
            return true;
        }

        $userIsServiceCreator = $user->hasRole(UserRole::ServiceCreator);
        $userIsLimitlessServiceCreator = $user->hasRole(UserRole::LimitlessServiceCreator);

        return $userIsServiceCreator || $userIsLimitlessServiceCreator;
    }
}
