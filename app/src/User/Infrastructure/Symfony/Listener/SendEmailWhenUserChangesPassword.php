<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Symfony\Listener;

use App\Common\Domain\Service\Mailer\EmailBuilder\PasswordChangedEmailBuilder;
use App\User\Domain\Events\UserPasswordChanged;
use App\User\Infrastructure\Doctrine\Entity\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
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
