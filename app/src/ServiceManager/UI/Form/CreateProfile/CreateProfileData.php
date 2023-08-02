<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\CreateProfile;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateProfileData
{
    #[Assert\NotBlank]
    #[Assert\Choice(['id', 'email'])]
    public string $type;
}
