<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\TwoFactorAuthorization;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class TwoFactorAuthorizationSettingsAction extends AbstractController
{
    #[Route(
        '/{_locale}/account/{account}/settings/two-factor-authentication',
        name: 'app.account.2fa-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        return $this->render('pages/account/settings/two_factor_authorization.html.twig', [
            'account' => $account,
        ]);
    }
}
