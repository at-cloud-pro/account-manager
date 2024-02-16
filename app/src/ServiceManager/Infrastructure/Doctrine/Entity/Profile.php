<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinTable;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ProfileRepository::class)]
#[ORM\Index(columns: ['user_id', 'service_id'])]
class Profile
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    #[ORM\ManyToOne(inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne(inversedBy: 'profiles')]
    #[ORM\JoinColumn(name: 'service_id', nullable: false)]
    private Service $service;

    #[ORM\Column(length: 255)]
    private string $identifierType;

    #[ORM\Column(length: 255)]
    private string $identifierValue;

    /** @var Collection<int, ServiceRole> */
    #[ORM\ManyToMany(targetEntity: ServiceRole::class, inversedBy: 'profiles')]
    #[JoinTable(name: 'profiles_service_roles')]
    private Collection $roles;

    #[ORM\Column]
    private readonly \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $lastUsedAt;

    public function __construct(Uuid $id, User $user, Service $service, string $identifierType, string $identifierValue, \DateTimeImmutable $createdAt)
    {
        $this->id = $id;
        $this->user = $user;
        $this->service = $service;
        $this->identifierType = $identifierType;
        $this->identifierValue = $identifierValue;
        $this->createdAt = $createdAt;
        $this->lastUsedAt = $createdAt;

        $this->roles = new ArrayCollection();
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

    public function use(\DateTimeImmutable $usedAt): void
    {
        $this->lastUsedAt = $usedAt;
    }

    public function getLastUsedAt(): \DateTimeImmutable
    {
        return $this->lastUsedAt;
    }

    /** @return Collection<int, ServiceRole> */
    public function getRoles(): Collection
    {
        return $this->roles;
    }

    public function assignRole(ServiceRole $role): void
    {
        if ($this->roles->contains($role)) {
            return;
        }

        $this->roles->add($role);
    }

    public function unassignRole(ServiceRole $role): void
    {
        if (!$this->roles->contains($role)) {
            return;
        }

        $this->roles->removeElement($role);
    }
}
