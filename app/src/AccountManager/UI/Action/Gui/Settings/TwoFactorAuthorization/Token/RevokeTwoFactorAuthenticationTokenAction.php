<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\TwoFactorAuthorization\Token;

use App\AccountManager\Application\Command\RevokeTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Session\FlashMessages;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RevokeTwoFactorAuthenticationTokenAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/account/{account}/settings/two-factor-authentication/token/revoke',
        name: 'app.account.revoke-2fa-token',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        $command = new RevokeTwoFactorAuthorizationTokenCommand($account->getId());
        $this->do($command);

        $this->addFlash(FlashTypes::WARNING, FlashMessages::TWO_FACTOR_AUTHENTICATION_DISABLED);

        return $this->redirectToRoute('app.account.2fa-settings', [
            'account' => $account->getId(),
        ]);
    }
}
