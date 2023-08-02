<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\ConfirmEmail;

use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSender;
use App\AccountManager\Domain\Service\EmailVerification\Exception\EmailAlreadySentException;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ResendConfirmationEmailAction extends AbstractController
{
    private ConfirmationEmailSender $emailSender;

    public function __construct(ConfirmationEmailSender $emailSender)
    {
        $this->emailSender = $emailSender;
    }

    #[Route(
        '{_locale}/account/me/resend-confirmation-email',
        name: 'app.account.resend-confirmation-email',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(): RedirectResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        try {
            $this->emailSender->sendVerificationEmail($user);
        } catch (EmailAlreadySentException) {
            return $this->redirectToRoute('app.account.confirm-email', ['error' => 'wait_15_minutes']);
        }

        return $this->redirectToRoute('app.account.confirm-email');
    }
}
