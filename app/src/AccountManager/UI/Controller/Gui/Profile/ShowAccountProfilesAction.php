<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Profile;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ShowAccountProfilesAction extends AbstractController
{
    #[Route(
        '{_locale}/account/{account}/profile',
        name: 'app.account.profiles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        return $this->render('pages/account/profile/profiles.html.twig', ['account' => $account]);
    }
}
