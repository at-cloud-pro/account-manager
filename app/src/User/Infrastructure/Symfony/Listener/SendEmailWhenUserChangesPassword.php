<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Symfony\Listener;

use App\Common\Domain\Service\Mailer\EmailBuilder\PasswordChangedEmailBuilder;
use App\User\Application\Event\UserPasswordWasChangedEvent;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

#[AsEventListener(event: UserPasswordWasChangedEvent::class, method: 'onUserPasswordChanged')]
final class SendEmailWhenUserChangesPassword
{
    private MailerInterface $mailer;
    private UserRepository $repository;

    public function __construct(MailerInterface $mailer, UserRepository $repository)
    {
        $this->mailer = $mailer;
        $this->repository = $repository;
    }

    /** @throws TransportExceptionInterface */
    public function onUserPasswordChanged(UserPasswordWasChangedEvent $event): void
    {
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $account */
        $account = $this->repository->find($event->userId);
        $message = PasswordChangedEmailBuilder::buildEmail($account, $event->occurredOn);

        $this->mailer->send($message);
    }
}
