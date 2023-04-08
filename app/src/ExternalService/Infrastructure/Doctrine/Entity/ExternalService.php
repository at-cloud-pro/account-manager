<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Entity;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ExternalServiceRepository::class)]
class ExternalService
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255, unique: true)]
    private string $friendlyName;

    #[ORM\Column(length: 255, unique: true)]
    private string $canonicalName;

    #[ORM\Column(type: 'boolean')]
    private bool $status;

    #[ORM\OneToMany(
        mappedBy: 'externalService',
        targetEntity: ExternalServiceEnvironment::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $environments;

    public function __construct(Uuid $id, string $friendlyName, string $canonicalName)
    {
        $this->id = $id;
        $this->friendlyName = $friendlyName;
        $this->canonicalName = $canonicalName;

        $status = ExternalServiceStatus::active();
        $this->status = $status->isActive();

        $this->environments = new ArrayCollection();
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

    /**
     * @return Collection<int, ExternalServiceEnvironment>
     */
    public function getEnvironments(): Collection
    {
        return $this->environments;
    }

    public function addEnvironment(ExternalServiceEnvironment $environment): self
    {
        if (!$this->environments->contains($environment)) {
            $this->environments->add($environment);
            $environment->setExternalService($this);
        }

        return $this;
    }

    public function removeEnvironment(ExternalServiceEnvironment $environment): self
    {
        if ($this->environments->removeElement($environment)) {
            // set the owning side to null (unless already changed)
            if ($environment->getExternalService() === $this) {
                $environment->setExternalService(null);
            }
        }

        return $this;
    }

    public function updateStatus(ExternalServiceStatus $status): void
    {
        $this->status = $status->isActive();
    }

    public function getStatus(): ExternalServiceStatus
    {
        return new ExternalServiceStatus($this->status);
    }
}
