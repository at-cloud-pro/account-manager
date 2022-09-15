<?php

declare(strict_types=1);

namespace App\Form\CreateNewService;

use App\Entity\ExternalService;
use App\Validator\Constraints as AppAssert;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateNewServiceData
{
    #[Assert\NotBlank]
    #[AppAssert\UniqueValueInEntity(ExternalService::class, 'friendlyName')]
    public string $friendlyName;

    #[Assert\NotBlank]
    #[Assert\Length(min: 5, max: 64)]
    #[AppAssert\UniqueValueInEntity(ExternalService::class, 'canonicalName')]
    public string $canonicalName;
}
