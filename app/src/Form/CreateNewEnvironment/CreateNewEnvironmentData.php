<?php

declare(strict_types=1);

namespace App\Form\CreateNewEnvironment;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateNewEnvironmentData
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 32)]
    public string $name;

    #[Assert\NotBlank]
    public string $host;

    #[Assert\NotBlank]
    public string $url;
}
