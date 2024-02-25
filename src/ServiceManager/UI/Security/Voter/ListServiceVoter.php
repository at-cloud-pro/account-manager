<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Security\Voter;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceBoardRepository;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<non-empty-string, class-string> */
final class ListServiceVoter extends Voter
{
    private ServiceBoardRepository $externalServiceBoardRepository;

    private const string ATTRIBUTE = 'list';

    public function __construct(ServiceBoardRepository $externalServiceBoardRepository)
    {
        $this->externalServiceBoardRepository = $externalServiceBoardRepository;
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && Service::class === $subject;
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
