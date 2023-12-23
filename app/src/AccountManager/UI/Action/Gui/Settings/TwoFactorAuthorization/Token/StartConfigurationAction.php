<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\TwoFactorAuthorization\Token;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class StartConfigurationAction extends AbstractController
{
    #[Route(
        '/{_locale}/account/me/settings/two-factor-authentication/token/start-configuring',
        name: 'app.account.start-configuring-2fa-with-token',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($user->isTotpAuthenticationEnabled()) {
            return $this->redirectToRoute('app.account.2fa-settings', [
                'account' => $user->getId(),
            ]);
        }

        return $this->render('pages/account/settings/two_factor_authorization/token/start_configuring.html.twig');
    }
}
