<?php

declare(strict_types=1);

namespace App\Controller\Gui\EmailVerification;

use App\Form\VerifyUserEmail\VerifyUserEmailData;
use App\Form\VerifyUserEmail\VerifyUserEmailType;
use App\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\Service\EmailVerification\EmailVerifierInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class VerifyEmailAction extends AbstractController
{
    private EmailVerifierInterface $emailVerifier;
    private ConfirmationEmailSenderInterface $emailSender;

    public function __construct(EmailVerifierInterface $emailVerifier, ConfirmationEmailSenderInterface $emailSender)
    {
        $this->emailVerifier = $emailVerifier;
        $this->emailSender = $emailSender;
    }

    #[Route('/dashboard/accounts/verify_email', name: 'app.dashboard.verify_email')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(VerifyUserEmailType::class);

        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            /** @var \App\User\Infrastructure\Doctrine\Entity\User $currentUser */
            $currentUser = $this->getUser();
            $allowSendNextEmail = $this->emailSender->canSendNextEmail($currentUser);

            return $this->renderForm('domain/dashboard/verify_email/form.html.twig', [
                'form' => $form,
                'allowSendNextEmail' => $allowSendNextEmail,
            ]);
        }

        /** @var VerifyUserEmailData $formData */
        $formData = $form->getData();

        /** @var \App\User\Infrastructure\Doctrine\Entity\User $currentUser */
        $currentUser = $this->getUser();
        $this->emailVerifier->markCodeCorrect($currentUser, $formData->code);

        return $this->redirectToRoute('app.dashboard.show_my_account');
    }
}
