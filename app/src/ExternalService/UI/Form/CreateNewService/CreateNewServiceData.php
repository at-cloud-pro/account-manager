<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\CreateNewService;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateNewServiceData
{
    #[Assert\NotBlank]
    #[\App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField(ExternalService::class, 'friendlyName')]
    public string $friendlyName;

    #[Assert\NotBlank]
    #[Assert\Length(min: 5, max: 64)]
    #[\App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField(ExternalService::class, 'canonicalName')]
    public string $canonicalName;
}
