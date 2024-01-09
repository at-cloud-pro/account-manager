<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Email;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Email\AbstractEmailBuilder;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;


final readonly class PasswordChangedEmailBuilder extends AbstractEmailBuilder
{
    private const string SUBJECT_TRANSLATION_KEY = 'password_changed.subject';
    private const string EMAIL_HTML_TEMPLATE_PATH = 'emails/user_password_changed.html.twig';
    private const string EMAIL_RAW_TEMPLATE_PATH = 'emails/user_password_changed.txt.twig';

    public function build(User $user, \DateTimeImmutable $changedAt): TemplatedEmail
    {
        $email = new TemplatedEmail();

        $address = self::getAddressFromUser($user);
        $translatedSubject = $this->translateFromEmailDomain(
            self::SUBJECT_TRANSLATION_KEY,
            $user->getAppLanguage()->value
        );

        $email
            ->to($address)
            ->subject( $translatedSubject)
            ->textTemplate(self::EMAIL_RAW_TEMPLATE_PATH)
            ->htmlTemplate(self::EMAIL_HTML_TEMPLATE_PATH)
            ->locale($user->getAppLanguage()->value)
            ->context(['name' => $user->getName(), 'changedAt' => $changedAt])
        ;

        return $email;
    }
}
