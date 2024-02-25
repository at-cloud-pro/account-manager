<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\Data;

use App\Common\Infrastructure\Symfony\Validator\Constraints\ValidTwoFactorAuthorizationCode;
use Symfony\Component\Validator\Constraints as Assert;

final class ConfirmTwoFactorAuthenticationCodeData
{
    #[Assert\Length(exactly: 6)]
    #[ValidTwoFactorAuthorizationCode]
    public string $code;
}
