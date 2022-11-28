<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Account;

use App\User\Domain\Service\UserPasswordChanger\CurrentUserPasswordChangerInterface;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\UI\Form\ChangeAccountPassword\ChangeAccountPasswordType;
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

    #[IsGranted(UserRole::ROLE_USER)]
    #[Route('/dashboard/account/change-password', name: 'app.dashboard.account.password_change')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(ChangeAccountPasswordType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/account/password_change_form.html.twig', ['form' => $form]);
        }

        /** @var \App\User\UI\Form\ChangeAccountPassword\ChangeAccountPasswordData $formData */
        $formData = $form->getData();
        $this->userPasswordChanger->changePassword($formData->newPassword);

        return $this->redirectToRoute('app.dashboard.show_my_account');
    }
}
