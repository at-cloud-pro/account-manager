<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Email\PasswordChangedEmailBuilder;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

#[AsEventListener(event: UserPasswordWasChangedEvent::class)]
final readonly class SendEmailWhenUserChangesPassword
{
    public function __construct(
        private MailerInterface $mailer,
        private UserRepository $repository,
        private PasswordChangedEmailBuilder $emailBuilder
    ) { }

    /** @throws TransportExceptionInterface */
    public function __invoke(UserPasswordWasChangedEvent $event): void
    {
        /** @var User $account */
        $account = $this->repository->find($event->userId);
        $message = $this->emailBuilder->build($account, $event->occurredOn);

        $this->mailer->send($message);
    }
}
