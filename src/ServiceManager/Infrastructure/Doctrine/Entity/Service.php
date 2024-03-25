<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Factory\AuthorizationStrategyFactory;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\ServiceAuthorizationStrategyInterface;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Domain\ServiceTag;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use App\ServiceManager\Domain\Url\EmptyServiceUrl;
use App\ServiceManager\Domain\Url\ServiceUrl;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
#[ORM\Table(name: 'service')]
class Service
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255, unique: true)]
    private string $friendlyName;

    #[ORM\Column(length: 255, unique: true)]
    private string $canonicalName;

    #[ORM\Column(type: 'boolean')]
    private bool $status;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /** @var string[] */
    #[ORM\Column(type: 'json')]
    private array $tags = [];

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

    /** @var Collection<ServiceRole> */
    #[ORM\OneToMany(
        mappedBy: 'service',
        cascade: ['persist', 'remove'],
        targetEntity: ServiceRole::class
    )]
    private Collection $roles;

    #[ORM\Column(length: 255)]
    private string $authorizationType;

    /** @var mixed[] */
    #[ORM\Column(type: 'json')]
    private array $authorizationContext;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column]
    private bool $isRoleAuthorizationEnabled = false;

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
        $this->roles = new ArrayCollection();

        $owner = new ServiceBoard(
            Uuid::v4(),
            $creator,
            $this,
            ServiceBoardMemberType::Owner
        );
        $this->board->add($owner);

        $authorizationContext = new AuthorizationContext();
        $defaultAuthorizationStrategy = new AllowAllAuthorizationStrategy($authorizationContext);

        $this->setAuthorizationStrategy($defaultAuthorizationStrategy);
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
        return $this->board->exists(fn ($i, ServiceBoard $board) => $board->getUser()->getEmail()->toString() === $user->getEmail()->toString());
    }

    public function getOwner(): ?User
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

    public function setAuthorizationStrategy(ServiceAuthorizationStrategyInterface $context): void
    {
        $this->authorizationType = $context->getType()->value;
        $this->authorizationContext = $context->getContext()->toArray();
    }

    public function getAuthorizationStrategy(): ServiceAuthorizationStrategyInterface
    {
        $authorizationType = AuthorizationType::from($this->authorizationType);
        $authorizationContext = AuthorizationContext::fromArray($this->authorizationContext);

        return AuthorizationStrategyFactory::createFromTypeAndContext(
            $authorizationType,
            $authorizationContext
        );
    }

    public function setTags(ServiceTagList $tags): void
    {
        $flatList = [];

        foreach ($tags->toArray() as $tag) {
            $flatList[] = $tag->toString();
        }

        $this->tags = $flatList;
    }

    public function getTags(): ServiceTagList
    {
        $list = new ServiceTagList();
        foreach ($this->tags as $tag) {
            $list->add(new ServiceTag($tag));
        }

        return $list;
    }

    public function setDescription(AbstractServiceDescription $description): void
    {
        if ($description instanceof EmptyServiceDescription) {
            $this->description = null;

            return;
        }

        $this->description = $description->getText();
    }

    public function getDescription(): AbstractServiceDescription
    {
        if (null === $this->description) {
            return new EmptyServiceDescription();
        }

        return new ServiceDescription($this->description);
    }

    public function setUrl(AbstractServiceUrl $url): void
    {
        if ($url instanceof EmptyServiceUrl) {
            $this->url = null;

            return;
        }

        $this->url = $url->getText();
    }

    public function getUrl(): AbstractServiceUrl
    {
        if (null === $this->url) {
            return new EmptyServiceUrl();
        }

        return new ServiceUrl($this->url);
    }

    public function isRoleAuthorizationEnabled(): bool
    {
        return $this->isRoleAuthorizationEnabled;
    }

    public function enableRoleAuthorization(): void
    {
        $this->isRoleAuthorizationEnabled = true;
    }

    public function disableRoleAuthorization(): void
    {
        $this->isRoleAuthorizationEnabled = false;
    }

    /** @return Collection<int, ServiceRole> */
    public function getRoles(): Collection
    {
        return $this->roles;
    }

    public function assignRole(
        Uuid $id,
        RoleFriendlyName $friendlyName,
        RoleApiValue $apiValue,
        AbstractRoleDescription $description,
        bool $isDefault
    ): void {
        $role = new ServiceRole(
            $id,
            $friendlyName,
            $apiValue,
            $description,
            $this,
            $isDefault
        );
        $this->roles->add($role);
    }

    /** @return Collection<ServiceRole> */
    public function getDefaultRoles(): Collection
    {
        return $this->roles->filter(fn (ServiceRole $role) => $role->isDefault());
    }
}
