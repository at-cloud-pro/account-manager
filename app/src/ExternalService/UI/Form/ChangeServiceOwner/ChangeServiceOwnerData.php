<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\ChangeServiceOwner;

use Symfony\Component\Validator\Constraints as Assert;

final class ChangeServiceOwnerData
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $newUserEmailAddress;
}
