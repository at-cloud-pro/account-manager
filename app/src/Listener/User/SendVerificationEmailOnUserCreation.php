<?php

declare(strict_types=1);

namespace App\Listener\User;

use App\Entity\User;
use App\Events\UserWasCreated;
use App\Repository\UserRepository;
use App\Service\EmailVerification\EmailSenderInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: UserWasCreated::class, method: 'whenUserWasCreated')]
final class SendVerificationEmailOnUserCreation
{
    private UserRepository $userRepository;
    private EmailSenderInterface $emailSender;

    public function __construct(UserRepository $userRepository, EmailSenderInterface $emailSender)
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
