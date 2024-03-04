<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField;
use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateServiceData
{
    #[Assert\NotBlank]
    #[UniqueEntityField(Service::class, 'friendlyName')]
    public string $friendlyName;

    #[Assert\NotBlank]
    #[Assert\Length(min: 5, max: 64)]
    #[UniqueEntityField(Service::class, 'canonicalName')]
    public string $canonicalName;

    public AbstractServiceDescription $description;

    public ServiceTagList $tags;

    public AbstractServiceUrl $url;
}
