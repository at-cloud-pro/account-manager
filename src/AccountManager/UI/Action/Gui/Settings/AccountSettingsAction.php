<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserRole::ROLE_USER)]
final class AccountSettingsAction extends AbstractController
{
    private readonly UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route(
        '{_locale}/account/{userId}/settings/general',
        name: 'app.account.settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(string $userId): Response
    {
        /** @var User $currentlyLoggedUser */
        $currentlyLoggedUser = $this->getUser();
        $currentlyViewedUser = 'me' === $userId ? $currentlyLoggedUser : $this->userRepository->find($userId);

        return $this->render('pages/account/settings/general/index.html.twig', [
            'account' => $currentlyViewedUser,
        ]);
    }
}
