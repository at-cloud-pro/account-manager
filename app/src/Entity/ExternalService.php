<?php

declare(strict_types=1);

namespace App\Entity;

use App\Doctrine\Type\EnvironmentCollectionType;
use App\Doctrine\Type\NormalizableInterface;
use App\Repository\ExternalServiceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ExternalServiceRepository::class)]
class ExternalService
{
    #[ORM\Id]
    #[ORM\Column()]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $friendlyName;

    #[ORM\Column(length: 255)]
    private string $canonicalName;
    
    #[ORM\Column(type: EnvironmentCollectionType::NAME)]
    private array $environments = [];

    public function __construct(string $friendlyName, string $canonicalName)
    {
        $this->id = Uuid::v4();
        $this->friendlyName = $friendlyName;
        $this->canonicalName = $canonicalName;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getFriendlyName(): string
    {
        return $this->friendlyName;
    }

    public function setFriendlyName(string $friendlyName): void
    {
        $this->friendlyName = $friendlyName;
    }

    public function getCanonicalName(): string
    {
        return $this->canonicalName;
    }

    public function setCanonicalName(string $canonicalName): void
    {
        $this->canonicalName = $canonicalName;
    }

    public function addEnvironment(ExternalServiceEnvironment $environment): void
    {
        $this->environments[] = $environment;
    }

    /** @return ExternalServiceEnvironment[] */
    public function getEnvironments(): array
    {
        return $this->environments;
    }
}
