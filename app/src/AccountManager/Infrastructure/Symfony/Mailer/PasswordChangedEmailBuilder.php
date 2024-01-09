<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Domain\Service\Mailer\PasswordChangedEmailBuilderInterface;

final readonly class PasswordChangedEmailBuilder extends AbstractTransactionalEmailBuilder implements PasswordChangedEmailBuilderInterface
{
    protected const string SUBJECT_TRANSLATION_KEY = 'password_changed.subject';
    protected const string EMAIL_HTML_TEMPLATE_PATH = 'emails/user_password_changed.html.twig';
    protected const string EMAIL_RAW_TEMPLATE_PATH = 'emails/user_password_changed.txt.twig';
}
