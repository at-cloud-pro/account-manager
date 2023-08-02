<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\ConfirmUserEmail;

use App\AccountManager\Infrastructure\Symfony\Validator\Constraint\EmailVerificationCodeIsCorrect;
use Symfony\Component\Validator\Constraints as Assert;

final class ConfirmEmailData
{
    #[Assert\NotBlank]
    #[Assert\Length(exactly: 6)]
    #[EmailVerificationCodeIsCorrect]
    public string $code;
}
