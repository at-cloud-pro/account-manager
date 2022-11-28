<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Symfony\Listener;

use App\User\Application\Event\UserWasCreated;
use App\User\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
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
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $user */
        $user = $this->userRepository->find($event->id);
        $this->emailSender->sendVerificationEmail($user);
    }
}
