<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\TwoFactorAuthorization;

use App\AccountManager\Application\Command\ForgetTrustedDevicesCommand;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Session\FlashMessages;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForgetTrustedDevicesAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/account/{user}/forget-trusted-devices',
        name: 'app.account.forget-trusted-devices',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(User $user): Response
    {
        $this->denyAccessUnlessGranted('account.view', $user);

        $command = new ForgetTrustedDevicesCommand($user->getId());
        $this->do($command);

        $this->addFlash(FlashTypes::SUCCESS, FlashMessages::TRUSTED_DEVICE_FORGOTTEN);

        return $this->redirectToRoute('app.account.2fa-settings', ['account' => $user->getId()]);
    }
}
