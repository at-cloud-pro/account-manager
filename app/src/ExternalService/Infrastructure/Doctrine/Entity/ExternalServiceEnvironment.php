<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Entity;

use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceEnvironmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ExternalServiceEnvironmentRepository::class)]
class ExternalServiceEnvironment
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $host;

    #[ORM\Column(length: 255)]
    private string $url;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\ManyToOne(inversedBy: 'environments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ExternalService $externalService = null;

    public function __construct(Uuid $id, string $host, string $url, string $name)
    {
        $this->id = $id;
        $this->host = $host;
        $this->url = $url;
        $this->name = $name;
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

    public function getExternalService(): ?ExternalService
    {
        return $this->externalService;
    }

    public function setExternalService(?ExternalService $externalService): void
    {
        $this->externalService = $externalService;
    }
}
