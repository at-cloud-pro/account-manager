<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Settings\Password;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Form\ChangePasswordType;
use App\AccountManager\UI\Form\Data\ChangePasswordData;
use App\AccountManager\UI\Session\FlashMessages;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ChangePasswordAction extends AbstractCommandBusAwareAction
{
    #[IsGranted(UserRole::ROLE_USER)]
    #[Route(
        '/{_locale}/account/me/change-password',
        name: 'app.account.change_password',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render(
                'pages/account/forms/change_password.html.twig',
                ['form' => $form->createView()]
            );
        }

        /** @var ChangePasswordData $formData */
        $formData = $form->getData();

        $command = new ChangePasswordCommand($user->getId(), $formData->newPassword);
        $this->do($command);

        $this->addFlash(FlashTypes::SUCCESS, FlashMessages::PASSWORD_CHANGED);

        return $this->redirectToRoute('app.account.settings', ['userId' => $user->getId()]);
    }
}
