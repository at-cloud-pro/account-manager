<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator\Constraints;

use App\Common\Infrastructure\Symfony\Validator\EmailVerificationCodeIsCorrectValidator;
use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class EmailVerificationCodeIsCorrect extends Constraint
{
    public string $message = 'This value is not valid.';

    public function validatedBy(): string
    {
        return EmailVerificationCodeIsCorrectValidator::class;
    }
}
