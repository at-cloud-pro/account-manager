<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
#[ORM\Table(name: 'external_service')]
class Service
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
        mappedBy: 'service',
        targetEntity: ServiceEnvironment::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $environments;

    /** @var Collection<Profile> */
    #[ORM\OneToMany(
        mappedBy: 'service',
        targetEntity: Profile::class
    )]
    private Collection $profiles;

    /** @var Collection<ServiceBoard> */
    #[ORM\OneToMany(
        mappedBy: 'service',
        targetEntity: ServiceBoard::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $board;

    public function __construct(Uuid $id, string $friendlyName, string $canonicalName, User $creator)
    {
        $this->id = $id;
        $this->friendlyName = $friendlyName;
        $this->canonicalName = $canonicalName;

        $status = ServiceStatus::active();
        $this->status = $status->isActive();

        $this->environments = new ArrayCollection();
        $this->profiles = new ArrayCollection();
        $this->board = new ArrayCollection();

        $owner = new ServiceBoard(
            Uuid::v4(),
            $creator,
            $this,
            ServiceBoardMemberType::Owner
        );
        $this->board->add($owner);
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
     * @return Collection<int, ServiceEnvironment>
     */
    public function getEnvironments(): Collection
    {
        return $this->environments;
    }

    public function addEnvironment(ServiceEnvironment $environment): self
    {
        if (!$this->environments->contains($environment)) {
            $this->environments->add($environment);
            $environment->setService($this);
        }

        return $this;
    }

    public function removeEnvironment(ServiceEnvironment $environment): self
    {
        if ($this->environments->removeElement($environment)) {
            // set the owning side to null (unless already changed)
            if ($environment->getService() === $this) {
                $environment->setService(null);
            }
        }

        return $this;
    }

    public function updateStatus(ServiceStatus $status): void
    {
        $this->status = $status->isActive();
    }

    public function getStatus(): ServiceStatus
    {
        return new ServiceStatus($this->status);
    }

    /** @return Collection<Profile> */
    public function getProfiles(): Collection
    {
        return $this->profiles;
    }

    /** @return Collection<ServiceBoard> */
    public function getBoard(): Collection
    {
        return $this->board;
    }

    public function addBoardMember(User $user, ServiceBoardMemberType $type): void
    {
        $boardMember = new ServiceBoard(Uuid::v4(), $user, $this, $type);
        $this->board->add($boardMember);
    }

    public function hasBoardMember(User $user): bool
    {
        return $this->board->exists(fn ($i, ServiceBoard $board) => $board->getUser()->getEmail() === $user->getEmail());
    }

    public function getOwner(): User|null
    {
        /** @var Collection<Service> $owners */
        $owners = $this->board->filter(
            fn (ServiceBoard $board) => ServiceBoardMemberType::Owner === $board->getBoardMemberType()
        );

        if (1 === $owners->count()) {
            return $owners->first()->getUser();
        }

        return null;
    }

    public function changeOwner(ServiceBoard $newOwner): void
    {
        /** @var Collection<ServiceBoard> $owners */
        $owners = $this->board->filter(
            fn (ServiceBoard $board) => ServiceBoardMemberType::Owner === $board->getBoardMemberType()
        );

        /** @var ServiceBoard $currentOwner */
        $currentOwner = $owners->first();
        $currentOwner->makeManager();

        $newOwner->makeOwner();
        $this->board->add($newOwner);
    }
}
