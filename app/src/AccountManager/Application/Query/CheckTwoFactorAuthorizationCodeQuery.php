<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Query;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticator;

final readonly class CheckTwoFactorAuthorizationCodeQuery implements CheckTwoFactorAuthorizationCodeQueryInterface
{
    public function __construct(private TotpAuthenticator $totpAuthenticator) {}

    public function __invoke(User $user, string $code): bool
    {
        return $this->totpAuthenticator->checkCode($user, $code);
    }
}
