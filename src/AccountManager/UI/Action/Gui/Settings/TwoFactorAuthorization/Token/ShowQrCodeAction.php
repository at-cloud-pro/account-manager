<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\TwoFactorAuthorization\Token;

use App\AccountManager\Application\Command\ConfirmTwoFactorAuthorizationSetupCommand;
use App\AccountManager\Application\Command\CreateTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Form\ConfirmTwoFactorAuthenticationCodeType;
use App\AccountManager\UI\Session\FlashMessages;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ShowQrCodeAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/account/me/settings/two-factor-authentication/token/show-qr-code',
        name: 'app.account.show-2fa-qr-code',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $form = $this->createForm(ConfirmTwoFactorAuthenticationCodeType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            if (!$form->isSubmitted()) {
                $command = new CreateTwoFactorAuthorizationTokenCommand($user->getId());
                $this->do($command);
            }

            return $this->render('pages/account/settings/two_factor_authorization/token/show_code.html.twig', [
                'form' => $form->createView(),
            ]);
        }

        $command = new ConfirmTwoFactorAuthorizationSetupCommand($user->getId());
        $this->do($command);

        $this->addFlash(FlashTypes::SUCCESS, FlashMessages::TWO_FACTOR_AUTHENTICATION_ENABLED);

        return $this->redirectToRoute('app.account.2fa-settings', [
            'account' => $user->getId(),
        ]);
    }
}
