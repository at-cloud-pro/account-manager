<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\Data;

use Symfony\Component\Validator\Constraints as Assert;

final class ForcedPasswordChangeData
{
    #[Assert\NotBlank]
    public string $newPassword;
}
