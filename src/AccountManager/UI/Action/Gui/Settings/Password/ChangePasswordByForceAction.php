<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\Password;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Form\Data\ChangePasswordData;
use App\AccountManager\UI\Form\ForcedPasswordChangeType;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChangePasswordByForceAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/account/me/forced-password-change',
        name: 'app.account.forced-password-change',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        // cannot use is_granted because the user is not fully loaded in tests
        if (!$user->hasRole(UserRole::UserMustChangePassword)) {
            return $this->redirectToRoute('app.account.view', ['userId' => $user->getId()]);
        }

        $form = $this->createForm(ForcedPasswordChangeType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render(
                'pages/account/forms/forced_password_change.html.twig',
                ['form' => $form->createView()]
            );
        }

        /** @var ChangePasswordData $formData */
        $formData = $form->getData();

        $command = new ChangePasswordCommand($user->getId(), $formData->newPassword);
        $this->do($command);

        return $this->redirectToRoute('app.account.view', ['userId' => $user->getId()]);
    }
}
