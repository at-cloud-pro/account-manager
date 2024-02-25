<?php

declare(strict_types=1);

namespace App\Tests\PhpUnit\Fake;

use Scheb\TwoFactorBundle\Model\Totp\TwoFactorInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;

final readonly class FakeTotpAuthenticator implements TotpAuthenticatorInterface
{
    public function checkCode(TwoFactorInterface $user, string $code): bool
    {
        return '123456' === $code;
    }

    public function getQRContent(TwoFactorInterface $user): string
    {
        return 'otpauth://totp/alice.joe@example.com?secret=FDFF3DET2XMVDDBPWCRNBKE22KZUAL4R2RREMPWU2CLJ3B4DLVMQ&issuer=ATCloudTestKey';
    }

    public function generateSecret(): string
    {
        return 'FDFF3DET2XMVDDBPWCRNBKE22KZUAL4R2RREMPWU2CLJ3B4DLVMQ';
    }
}
