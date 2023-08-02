<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserRole::ROLE_USER)]
final class AccountOverviewAction extends AbstractController
{
    private const SELF_ACCOUNT_REFERENCE = 'me';

    private readonly UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route(
        '{_locale}/account/{userId}',
        name: 'app.account.view',
        requirements: ['_locale' => '%app.supported_locale%'],
        defaults: ['userId' => self::SELF_ACCOUNT_REFERENCE]
    )]
    public function __invoke(string $userId): Response
    {
        /** @var User $currentlyLoggedUser */
        $currentlyLoggedUser = $this->getUser();
        $currentlyViewedUser = self::SELF_ACCOUNT_REFERENCE === $userId ? $currentlyLoggedUser : $this->userRepository->find($userId);

        $this->denyAccessUnlessGranted('account.view', $currentlyViewedUser);

        return $this->render('pages/account/overview.html.twig', [
            'account' => $currentlyViewedUser,
        ]);
    }
}
