<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailBuilder;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;

final class PasswordChangedEmailBuilder
{
    public static function buildEmail(User $user, \DateTimeImmutable $changedAt): TemplatedEmail
    {
        $email = new TemplatedEmail();

        $address = new Address($user->getEmail()->toString(), $user->getName());

        $email
            ->to($address)
            ->subject('[Alert bezpieczeństwa] Hasło do Twojego konta zostało zmienione')
            ->htmlTemplate('emails/user_email_changed.html.twig')
            ->context(['name' => $user->getName(), 'changedAt' => $changedAt])
        ;

        return $email;
    }
}
