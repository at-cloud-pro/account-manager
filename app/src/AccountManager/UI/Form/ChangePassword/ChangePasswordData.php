<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\ChangePassword;

use Symfony\Component\Security\Core\Validator\Constraints as SecurityAssert;
use Symfony\Component\Validator\Constraints as Assert;

final class ChangePasswordData
{
    #[Assert\NotBlank]
    #[SecurityAssert\UserPassword]
    public string $currentPassword;

    #[Assert\NotBlank]
    public string $newPassword;
}
