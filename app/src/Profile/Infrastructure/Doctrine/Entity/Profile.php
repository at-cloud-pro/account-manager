<?php

declare(strict_types=1);

namespace App\Profile\Infrastructure\Doctrine\Entity;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ProfileRepository::class)]
#[ORM\Index(columns: ['user_id', 'external_service_id'])]
class Profile
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid')]
    private Uuid $id;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne(cascade: ['remove'], inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private ExternalService $externalService;

    #[ORM\Column(length: 255)]
    private string $identifierType;

    #[ORM\Column(length: 255)]
    private string $identifierValue;

    #[ORM\Column]
    private readonly \DateTimeImmutable $createdAt;

    public function __construct(Uuid $id, User $user, ExternalService $service, string $identifierType, string $identifierValue, \DateTimeImmutable $createdAt)
    {
        $this->id = $id;
        $this->user = $user;
        $this->externalService = $service;
        $this->identifierType = $identifierType;
        $this->identifierValue = $identifierValue;
        $this->createdAt = $createdAt;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getExternalService(): ExternalService
    {
        return $this->externalService;
    }

    public function getIdentifierType(): string
    {
        return $this->identifierType;
    }

    public function getIdentifierValue(): string
    {
        return $this->identifierValue;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
