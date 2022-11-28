<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\EmailVerification;

use App\User\Domain\Service\EmailVerification\Exception\EmailAlreadySentException;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;

final class SendEmailAgainAction extends AbstractController
{
    private \App\User\Domain\Service\EmailVerification\ConfirmationEmailSender $emailSender;

    public function __construct(\App\User\Domain\Service\EmailVerification\ConfirmationEmailSender $emailSender)
    {
        $this->emailSender = $emailSender;
    }

    #[Route('/dashboard/accounts/resend_verification_email', name: 'app.dashboard.send_again_verification_email')]
    public function __invoke(): RedirectResponse
    {
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $user */
        $user = $this->getUser();

        try {
            $this->emailSender->sendVerificationEmail($user);
        } catch (EmailAlreadySentException) {
            return $this->redirectToRoute('app.dashboard.verify_email', ['error' => 'wait_15_minutes']);
        }

        return $this->redirectToRoute('app.dashboard.verify_email');
    }
}
