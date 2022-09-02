<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Account;

use App\Entity\User;
use App\Form\ChangeAccountPassword\ChangeAccountPasswordData;
use App\Form\ChangeAccountPassword\ChangeAccountPasswordFormType;
use App\Service\UserPasswordUpdater\CurrentUserPasswordChangerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ChangeAccountPasswordAction extends AbstractController
{
    private CurrentUserPasswordChangerInterface $userPasswordChanger;

    public function __construct(CurrentUserPasswordChangerInterface $userPasswordChanger)
    {
        $this->userPasswordChanger = $userPasswordChanger;
    }

    #[IsGranted(User::ROLE_USER)]
    #[Route('/dashboard/account/change-password', name: 'app.dashboard.account.password_change')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(ChangeAccountPasswordFormType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/account/password_change_form.html.twig', ['form' => $form]);
        }

        /** @var ChangeAccountPasswordData $formData */
        $formData = $form->getData();
        $this->userPasswordChanger->changePassword($formData->newPassword);

        return $this->redirectToRoute('app.dashboard.show_my_account');
    }
}
