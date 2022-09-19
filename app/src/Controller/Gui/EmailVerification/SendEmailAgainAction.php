<?php

declare(strict_types=1);

namespace App\Controller\Gui\EmailVerification;

use App\Entity\User;
use App\Service\EmailVerification\EmailSender;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;

final class SendEmailAgainAction extends AbstractController
{
    private EmailSender $emailSender;

    public function __construct(EmailSender $emailSender)
    {
        $this->emailSender = $emailSender;
    }

    #[Route('/dashboard/accounts/send_again_verification_email', name: 'app.dashboard.send_again_verification_email')]
    public function __invoke(): RedirectResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $this->emailSender->sendVerificationEmail($user);

        return $this->redirectToRoute('app.dashboard.verify_email');
    }
}
