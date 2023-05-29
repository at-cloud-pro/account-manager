<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\EmailVerification;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\User\Domain\Service\EmailVerification\EmailVerifierInterface;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\UI\Form\VerifyUserEmail\VerifyUserEmailData;
use App\User\UI\Form\VerifyUserEmail\VerifyUserEmailType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class VerifyEmailAction extends AbstractCommandBusAwareController
{
    private EmailVerifierInterface $emailVerifier;
    private ConfirmationEmailSenderInterface $emailSender;

    public function __construct(EmailVerifierInterface $emailVerifier, ConfirmationEmailSenderInterface $emailSender)
    {
        $this->emailVerifier = $emailVerifier;
        $this->emailSender = $emailSender;
    }

    #[IsGranted(UserRole::ROLE_USER)]
    #[Route(
        '/{_locale}/account/me/verify_email',
        name: 'app.account.verify_email',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $form = $this->createForm(VerifyUserEmailType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $allowSendNextEmail = $this->emailSender->canSendNextEmail($currentUser);

            return $this->render('pages/account/forms/email_confirmation.html.twig', [
                'form' => $form->createView(),
                'allowSendNextEmail' => $allowSendNextEmail,
            ]);
        }

        /** @var VerifyUserEmailData $formData */
        $formData = $form->getData();
        $this->emailVerifier->markCodeCorrect($currentUser, $formData->code);

        return $this->redirectToRoute('app.account.view');
    }
}
