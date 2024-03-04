<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserRevokedTwoFactorAuthorizationEvent;
use App\AccountManager\Domain\Service\Mailer\TwoFactorAuthorizationRevokedEmailBuilderInterface;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

#[AsEventListener(event: UserRevokedTwoFactorAuthorizationEvent::class)]
final readonly class SendEmailWhenUserRevokesTwoFactorAuthorizationListener
{
    public function __construct(
        private MailerInterface $mailer,
        private UserStoreInterface $userStore,
        private TwoFactorAuthorizationRevokedEmailBuilderInterface $emailBuilder
    ) {}

    /** @throws TransportExceptionInterface */
    public function __invoke(UserRevokedTwoFactorAuthorizationEvent $event): void
    {
        $account = $this->userStore->get($event->userId);
        $message = $this->emailBuilder->build($account, $event->occurredOn);

        $this->mailer->send($message);
    }
}
