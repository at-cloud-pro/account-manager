<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceRoleRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceRoleRepository::class)]
#[ORM\Table(name: 'service_role')]
class ServiceRole
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid')]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $friendlyName;

    #[ORM\Column(length: 255)]
    private string $apiValue;

    #[ORM\Column(type: 'text', nullable: true)]
    private null|string $description = null;

    #[ORM\ManyToOne(inversedBy: 'roles')]
    #[ORM\JoinColumn(name: 'service_id', nullable: false)]
    private Service $service;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(Uuid $id, string $friendlyName, string $apiValue, string $description, Service $service)
    {
        $this->id = $id;
        $this->friendlyName = $friendlyName;
        $this->apiValue = $apiValue;
        $this->description = $description;
        $this->service = $service;

        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getFriendlyName(): string
    {
        return $this->friendlyName;
    }

    public function getApiValue(): string
    {
        return $this->apiValue;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getService(): Service
    {
        return $this->service;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
