<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\User\Domain\Service\UserPasswordChanger\PasswordChangerInterface;
use App\User\Domain\UserRole;
use App\User\UI\Form\ChangePassword\ChangePasswordData;
use App\User\UI\Form\ChangePassword\ChangePasswordType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ChangePasswordAction extends AbstractController
{
    private readonly PasswordChangerInterface $userPasswordChanger;

    public function __construct(PasswordChangerInterface $userPasswordChanger)
    {
        $this->userPasswordChanger = $userPasswordChanger;
    }

    #[IsGranted(UserRole::ROLE_USER)]
    #[Route(
        '/{_locale}/account/me/change-password',
        name: 'app.account.change_password',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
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
        $this->userPasswordChanger->changePassword($formData->newPassword);

        return $this->redirectToRoute('app.account.view');
    }
}
