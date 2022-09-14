<?php

declare(strict_types=1);

namespace App\Form\CreateNewService;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateNewServiceData
{
    #[Assert\NotBlank]
    public string $friendlyName;

    #[Assert\NotBlank]
    #[Assert\Length(min: 5, max: 64)]
    public string $canonicalName;
}
