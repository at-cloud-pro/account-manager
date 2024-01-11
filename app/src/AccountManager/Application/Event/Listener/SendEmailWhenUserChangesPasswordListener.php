<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Service\Mailer\PasswordChangedEmailBuilderInterface;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

#[AsEventListener(event: UserPasswordWasChangedEvent::class)]
final readonly class SendEmailWhenUserChangesPasswordListener
{
    public function __construct(
        private MailerInterface $mailer,
        private UserStoreInterface $userStore,
        private PasswordChangedEmailBuilderInterface $emailBuilder
    ) {}

    /** @throws TransportExceptionInterface */
    public function __invoke(UserPasswordWasChangedEvent $event): void
    {
        $account = $this->userStore->get($event->userId);
        $message = $this->emailBuilder->build($account, $event->occurredOn);

        $this->mailer->send($message);
    }
}
