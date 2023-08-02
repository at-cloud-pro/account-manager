<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserWasCreated;
use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: UserWasCreated::class, method: 'whenUserWasCreated')]
final class SendVerificationEmailOnUserCreation
{
    private UserRepository $userRepository;
    private ConfirmationEmailSenderInterface $emailSender;

    public function __construct(UserRepository $userRepository, ConfirmationEmailSenderInterface $emailSender)
    {
        $this->userRepository = $userRepository;
        $this->emailSender = $emailSender;
    }

    public function whenUserWasCreated(UserWasCreated $event): void
    {
        /** @var User $user */
        $user = $this->userRepository->find($event->id);
        $this->emailSender->sendVerificationEmail($user);
    }
}
