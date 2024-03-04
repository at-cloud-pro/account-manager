<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceEnvironmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceEnvironmentRepository::class)]
#[ORM\Table(name: 'service_environment')]
class ServiceEnvironment
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $host;

    #[ORM\Column(length: 255)]
    private string $url;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\ManyToOne(inversedBy: 'environments')]
    #[ORM\JoinColumn(name: 'service_id', nullable: false)]
    private ?Service $service = null;

    #[ORM\Column(length: 255)]
    private string $type;

    public function __construct(Uuid $id, string $host, string $url, string $name, ServiceEnvironmentType $type)
    {
        $this->id = $id;
        $this->host = $host;
        $this->url = $url;
        $this->name = $name;

        $this->type = $type->value;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function setHost(string $host): void
    {
        $this->host = $host;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): void
    {
        $this->service = $service;
    }

    public function updateType(ServiceEnvironmentType $type): void
    {
        $this->type = $type->value;
    }

    public function getType(): ServiceEnvironmentType
    {
        return ServiceEnvironmentType::from($this->type);
    }
}
