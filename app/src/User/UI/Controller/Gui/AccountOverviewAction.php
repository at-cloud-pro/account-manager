<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[IsGranted(UserRole::ROLE_USER)]
final class AccountOverviewAction extends AbstractController
{
    private const SELF_ACCOUNT_REFERENCE = 'me';

    private readonly UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route('/account/{userId}', name: 'app.account.view', defaults: ['userId'=> self::SELF_ACCOUNT_REFERENCE])]
    public function __invoke(string $userId): Response
    {
        /** @var User $currentlyLoggedUser */
        $currentlyLoggedUser = $this->getUser();
        $currentlyViewedUser = $userId === self::SELF_ACCOUNT_REFERENCE ? $currentlyLoggedUser : $this->userRepository->find($userId);

        return $this->render('domain/account/overview.html.twig', [
            'account' => $currentlyViewedUser
        ]);
    }
}
