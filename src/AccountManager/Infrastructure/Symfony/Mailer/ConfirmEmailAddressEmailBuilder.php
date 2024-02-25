<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Domain\Service\Mailer\ConfirmEmailAddressEmailBuilderInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Email\AbstractEmailBuilder;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumber;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

final readonly class ConfirmEmailAddressEmailBuilder extends AbstractEmailBuilder implements ConfirmEmailAddressEmailBuilderInterface
{
    private const string SUBJECT_TRANSLATION_KEY = 'confirm_email.subject';
    private const string EMAIL_HTML_TEMPLATE_PATH = 'emails/confirm_email.html.twig';
    private const string EMAIL_RAW_TEMPLATE_PATH = 'emails/confirm_email.txt.twig';

    public function build(User $user, RandomNumber $number): TemplatedEmail
    {
        $email = new TemplatedEmail();

        $address = self::getAddressFromUser($user);
        $translatedSubject = $this->translateFromEmailDomain(
            self::SUBJECT_TRANSLATION_KEY,
            $user->getAppLanguage()->value
        );

        $email
            ->to($address)
            ->subject($translatedSubject)
            ->textTemplate(self::EMAIL_RAW_TEMPLATE_PATH)
            ->htmlTemplate(self::EMAIL_HTML_TEMPLATE_PATH)
            ->locale($user->getAppLanguage()->value)
            ->context(['name' => $user->getName(), 'code' => $number->toString()])
        ;

        return $email;
    }
}
