<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Symfony\Voter;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceBoardRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ListServiceVoter extends Voter
{
    private ExternalServiceBoardRepository $externalServiceBoardRepository;

    public function __construct(ExternalServiceBoardRepository $externalServiceBoardRepository)
    {
        $this->externalServiceBoardRepository = $externalServiceBoardRepository;
    }

    private const ATTRIBUTE = 'list';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && ExternalService::class === $subject;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        $userIsAdmin = $user->hasRole(UserRole::Administrator);

        if ($userIsAdmin) {
            return true;
        }

        $servicesBoards = $this->externalServiceBoardRepository->findBy(['user' => $user]);
        $userIsPartOfServiceBoard = count($servicesBoards) > 0;

        if ($userIsPartOfServiceBoard) {
            return true;
        }

        $userIsServiceCreator = $user->hasRole(UserRole::ServiceCreator);
        $userIsLimitlessServiceCreator = $user->hasRole(UserRole::LimitlessServiceCreator);

        return $userIsServiceCreator || $userIsLimitlessServiceCreator;
    }
}
