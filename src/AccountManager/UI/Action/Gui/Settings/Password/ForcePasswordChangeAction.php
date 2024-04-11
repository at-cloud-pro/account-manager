<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\Password;

use App\AccountManager\Application\Command\ForceUserPasswordChangeCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ForcePasswordChangeAction extends AbstractCommandBusAwareAction
{
    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        '/{_locale}/account/{user}/force-password-change',
        name: 'app.account.force_password_change',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(User $user): Response
    {
        $command = new ForceUserPasswordChangeCommand($user->getId());
        $this->do($command);

        return $this->redirectToRoute('app.account.settings', ['userId' => $user->getId()]);
    }
}
