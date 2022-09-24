<?php

declare(strict_types=1);

namespace App\Listener\User;

use App\Entity\User;
use App\Events\UserPasswordChanged;
use App\Repository\UserRepository;
use App\Service\Mailer\EmailBuilder\PasswordChangedEmailBuilder;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\MailerInterface;

#[AsEventListener(event: UserPasswordChanged::class, method: 'onUserPasswordChanged')]
final class SendEmailWhenUserChangesPassword
{
    private MailerInterface $mailer;
    private UserRepository $repository;

    public function __construct(MailerInterface $mailer, UserRepository $repository)
    {
        $this->mailer = $mailer;
        $this->repository = $repository;
    }

    /** @throws \Symfony\Component\Mailer\Exception\TransportExceptionInterface */
    public function onUserPasswordChanged(UserPasswordChanged $event): void
    {
        /** @var User $account */
        $account = $this->repository->find($event->userId);
        $message = PasswordChangedEmailBuilder::buildEmail($account, $event->changedAt);

        $this->mailer->send($message);
    }
}
