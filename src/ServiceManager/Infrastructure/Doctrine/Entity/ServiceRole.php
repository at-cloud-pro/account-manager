<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceRoleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceRoleRepository::class)]
#[ORM\Table(name: 'service_role')]
class ServiceRole
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $friendlyName;

    #[ORM\Column(length: 255)]
    private string $apiValue;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'roles')]
    #[ORM\JoinColumn(name: 'service_id', nullable: false)]
    private Service $service;

    /** @var Collection<int, Profile> */
    #[ORM\ManyToMany(targetEntity: Profile::class, mappedBy: 'roles')]
    private Collection $profiles;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'boolean')]
    private bool $isDefault;

    public function __construct(
        Uuid $id,
        RoleFriendlyName $friendlyName,
        RoleApiValue $apiValue,
        AbstractRoleDescription $description,
        Service $service,
        bool $isDefault = false
    ) {
        $this->id = $id;
        $this->friendlyName = $friendlyName->value;
        $this->apiValue = $apiValue->value;
        $this->description = $description->getText();
        $this->service = $service;
        $this->isDefault = $isDefault;

        $this->profiles = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getFriendlyName(): RoleFriendlyName
    {
        return new RoleFriendlyName($this->friendlyName);
    }

    public function getApiValue(): RoleApiValue
    {
        return new RoleApiValue($this->apiValue);
    }

    public function getDescription(): AbstractRoleDescription
    {
        return null === $this->description ? new EmptyRoleDescription() : new RoleDescription($this->description);
    }

    public function getService(): Service
    {
        return $this->service;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updateApiValue(RoleApiValue $apiValue): void
    {
        $this->apiValue = $apiValue->value;
    }

    public function updateFriendlyName(RoleFriendlyName $friendlyName): void
    {
        $this->friendlyName = $friendlyName->value;
    }

    public function updateDescription(AbstractRoleDescription $description): void
    {
        $this->description = $description->getText();
    }

    public function isDefault(): bool
    {
        return $this->isDefault;
    }

    public function setIsDefault(bool $isDefault): void
    {
        $this->isDefault = $isDefault;
    }

    /** @return Collection<int, Profile> */
    public function getProfiles(): Collection
    {
        return $this->profiles;
    }
}
