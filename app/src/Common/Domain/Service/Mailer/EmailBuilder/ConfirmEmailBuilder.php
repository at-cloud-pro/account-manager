<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\Mailer\EmailBuilder;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumber;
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
