<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator\Constraints;

use App\Common\Infrastructure\Symfony\Validator\ValidTwoFactorAuthorizationCodeValidator;
use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class ValidTwoFactorAuthorizationCode extends Constraint
{
    public string $message = 'This value is not valid.';

    public function validatedBy(): string
    {
        return ValidTwoFactorAuthorizationCodeValidator::class;
    }
}
