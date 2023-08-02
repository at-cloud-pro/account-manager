<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\ConfirmEmail;

use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\AccountManager\Domain\Service\EmailVerification\EmailVerifierInterface;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Form\ConfirmUserEmail\ConfirmEmailData;
use App\AccountManager\UI\Form\ConfirmUserEmail\ConfirmEmailType;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ConfirmEmailAction extends AbstractCommandBusAwareController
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
        '/{_locale}/account/me/confirm-email',
        name: 'app.account.confirm-email',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $form = $this->createForm(ConfirmEmailType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $allowSendNextEmail = $this->emailSender->canSendNextEmail($currentUser);

            return $this->render('pages/account/forms/confirm_email.html.twig', [
                'form' => $form->createView(),
                'allowSendNextEmail' => $allowSendNextEmail,
            ]);
        }

        /** @var ConfirmEmailData $formData */
        $formData = $form->getData();
        $this->emailVerifier->markCodeCorrect($currentUser, $formData->code);

        return $this->redirectToRoute('app.account.view');
    }
}
