<?php

declare(strict_types=1);

namespace App\Profile\Infrastructure\Doctrine\Entity;

use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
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

    #[ORM\ManyToOne(inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne(cascade: ['remove'], inversedBy: 'profiles')]
    #[ORM\JoinColumn(name: 'external_service_id', nullable: false)]
    private Service $service;

    #[ORM\Column(length: 255)]
    private string $identifierType;

    #[ORM\Column(length: 255)]
    private string $identifierValue;

    #[ORM\Column]
    private readonly \DateTimeImmutable $createdAt;

    public function __construct(Uuid $id, User $user, Service $service, string $identifierType, string $identifierValue, \DateTimeImmutable $createdAt)
    {
        $this->id = $id;
        $this->user = $user;
        $this->service = $service;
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

    public function getService(): Service
    {
        return $this->service;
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
