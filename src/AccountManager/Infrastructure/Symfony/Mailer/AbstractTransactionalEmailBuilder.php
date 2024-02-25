<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Email\AbstractEmailBuilder;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

abstract readonly class AbstractTransactionalEmailBuilder extends AbstractEmailBuilder
{
    protected const string SUBJECT_TRANSLATION_KEY = '';
    protected const string EMAIL_HTML_TEMPLATE_PATH = '';
    protected const string EMAIL_RAW_TEMPLATE_PATH = '';

    final public function build(User $user, \DateTimeImmutable $changedAt): TemplatedEmail
    {
        $email = new TemplatedEmail();

        $address = self::getAddressFromUser($user);
        $translatedSubject = $this->translateFromEmailDomain(
            static::SUBJECT_TRANSLATION_KEY,
            $user->getAppLanguage()->value
        );

        $email
            ->to($address)
            ->subject($translatedSubject)
            ->textTemplate(static::EMAIL_RAW_TEMPLATE_PATH)
            ->htmlTemplate(static::EMAIL_HTML_TEMPLATE_PATH)
            ->locale($user->getAppLanguage()->value)
            ->context(['name' => $user->getName(), 'changedAt' => $changedAt])
        ;

        return $email;
    }
}
