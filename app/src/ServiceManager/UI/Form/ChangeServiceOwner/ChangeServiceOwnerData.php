<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\ChangeServiceOwner;

use Symfony\Component\Validator\Constraints as Assert;

final class ChangeServiceOwnerData
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $newUserEmailAddress;
}
