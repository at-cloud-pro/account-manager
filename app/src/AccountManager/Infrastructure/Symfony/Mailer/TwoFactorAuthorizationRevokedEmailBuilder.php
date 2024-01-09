<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Domain\Service\Mailer\TwoFactorAuthorizationRevokedEmailBuilderInterface;

final readonly class TwoFactorAuthorizationRevokedEmailBuilder extends AbstractTransactionalEmailBuilder implements TwoFactorAuthorizationRevokedEmailBuilderInterface
{
    protected const string SUBJECT_TRANSLATION_KEY = 'user_revoked_2fa.subject';
    protected const string EMAIL_HTML_TEMPLATE_PATH = 'emails/user_revoked_2fa.html.twig';
    protected const string EMAIL_RAW_TEMPLATE_PATH = 'emails/user_revoked_2fa.txt.twig';
}
