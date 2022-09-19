<?php

declare(strict_types=1);

namespace App\Form\VerifyUserEmail;

use App\Validator\Constraints as AppAssert;
use Symfony\Component\Validator\Constraints as Assert;

final class VerifyUserEmailData
{
    #[Assert\NotBlank]
    #[Assert\Length(exactly: 6)]
    #[AppAssert\EmailVerificationCodeIsCorrect]
    public string $code;
}
