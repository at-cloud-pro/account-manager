<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: UserWasCreatedEvent::class)]
final class SendVerificationEmailOnUserCreation
{
    private UserRepository $userRepository;
    private ConfirmationEmailSenderInterface $confirmationEmailSender;

    public function __construct(UserRepository $userRepository, ConfirmationEmailSenderInterface $emailSender)
    {
        $this->userRepository = $userRepository;
        $this->confirmationEmailSender = $emailSender;
    }

    public function __invoke(UserWasCreatedEvent $event): void
    {
        /** @var User $user */
        $user = $this->userRepository->find($event->id);
        $this->confirmationEmailSender->sendVerificationEmail($user);
    }
}
