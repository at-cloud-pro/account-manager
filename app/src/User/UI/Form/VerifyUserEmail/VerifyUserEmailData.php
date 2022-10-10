<?php

declare(strict_types=1);

namespace App\User\UI\Form\VerifyUserEmail;

use Symfony\Component\Validator\Constraints as Assert;

final class VerifyUserEmailData
{
    #[Assert\NotBlank]
    #[Assert\Length(exactly: 6)]
    #[\App\Common\Infrastructure\Symfony\Validator\Constraints\EmailVerificationCodeIsCorrect]
    public string $code;
}
