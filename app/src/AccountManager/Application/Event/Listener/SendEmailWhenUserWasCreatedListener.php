<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: UserWasCreatedEvent::class)]
final readonly class SendEmailWhenUserWasCreatedListener
{
    public function __construct(
        private UserStoreInterface $userStore,
        private ConfirmationEmailSenderInterface $emailSender
    ) {}

    public function __invoke(UserWasCreatedEvent $event): void
    {
        $user = $this->userStore->get($event->id);
        $this->emailSender->sendVerificationEmail($user);
    }
}
