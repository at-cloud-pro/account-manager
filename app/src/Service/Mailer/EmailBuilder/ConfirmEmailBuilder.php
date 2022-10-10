<?php

declare(strict_types=1);

namespace App\Service\Mailer\EmailBuilder;

use App\Service\RandomNumberGenerator\RandomNumber;
use App\User\Infrastructure\Doctrine\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

final class ConfirmEmailBuilder extends AbstractEmailBuilder
{
    public static function buildEmail(User $user, RandomNumber $number): TemplatedEmail
    {
        $email = new TemplatedEmail();

        $email
            ->to(self::getAddressFromUser($user))
            ->subject('Confirm an email on your fresh-new account!')
            ->htmlTemplate('emails/confirm_email.html.twig')
            ->context(['name' => $user->getName(), 'code' => $number->toString()])
        ;

        return $email;
    }
}
