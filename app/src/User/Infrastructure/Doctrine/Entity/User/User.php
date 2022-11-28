<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Doctrine\Entity\User;

use App\User\Domain\Event\UserConfirmedEmailEvent;
use App\User\Domain\Event\UserPasswordWasChangedEvent;
use App\User\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity('email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_ADMIN = 'ROLE_ADMIN';
    public const ROLE_EMAIL_VERIFIED = 'ROLE_EMAIL_VERIFIED';
    public const ROLE_ACCOUNT_FOR_REMOVAL = 'ROLE_ACCOUNT_FOR_REMOVAL';
    public const ROLES_AVAILABLE_DURING_CREATION = [self::ROLE_USER, self::ROLE_ADMIN];

    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(length: 255)]
    private string $name;

    /** @var string[] */
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column]
    private string $password;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    #[ORM\Column(length: 255)]
    private string $registrationSource;

    #[ORM\Column]
    private ?\DateTimeImmutable $passwordLastChange = null;

    #[ORM\Column(length: 255, nullable: true)]
    private string|null $billingAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    private string|null $billingCompanyName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private string|null $billingTaxIdentifier = null;

    #[ORM\Column(length: 255, nullable: true)]
    private string|null $billingCourtRegistryIdentifier = null;

    #[ORM\OneToMany(
        mappedBy: 'user',
        targetEntity: UserEvent::class,
        cascade: ['persist'],
        orphanRemoval: true
    )]
    private Collection $events;

    public function __construct()
    {
        $this->events = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function setId(Uuid $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /** @return string[] */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /** @param string[] $roles */
    public function setRoles(array $roles): void
    {
        $this->roles = $roles;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function eraseCredentials(): void
    {
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getRegistrationSource(): string
    {
        return $this->registrationSource;
    }

    public function setRegistrationSource(string $registrationSource): void
    {
        $this->registrationSource = $registrationSource;
    }

    public function getPasswordLastChange(): ?DateTimeImmutable
    {
        return $this->passwordLastChange;
    }

    public function changePassword(string $newHashedPassword): void
    {
        $now = new DateTimeImmutable();

        $event = new UserPasswordWasChangedEvent($this, $now);
        $this->record($event);

        $this->password = $newHashedPassword;
        $this->passwordLastChange = $now;
    }

    public function getBillingAddress(): string|null
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(string|null $billingAddress): void
    {
        $this->billingAddress = $billingAddress;
    }

    public function getBillingCompanyName(): string|null
    {
        return $this->billingCompanyName;
    }

    public function setBillingCompanyName(string|null $billingCompanyName): void
    {
        $this->billingCompanyName = $billingCompanyName;
    }

    public function getBillingTaxIdentifier(): string|null
    {
        return $this->billingTaxIdentifier;
    }

    public function setBillingTaxIdentifier(string|null $billingTaxIdentifier): void
    {
        $this->billingTaxIdentifier = $billingTaxIdentifier;
    }

    public function getBillingCourtRegistryIdentifier(): string|null
    {
        return $this->billingCourtRegistryIdentifier;
    }

    public function setBillingCourtRegistryIdentifier(string|null $billingCourtRegistryIdentifier): void
    {
        $this->billingCourtRegistryIdentifier = $billingCourtRegistryIdentifier;
    }

    public function markAccountForRemoval(User $initiator): void
    {
        $this->roles = array_merge($this->roles, [self::ROLE_ACCOUNT_FOR_REMOVAL]);
    }

    public function unmark(): void
    {
        $this->roles = array_diff($this->roles, [self::ROLE_ACCOUNT_FOR_REMOVAL]);
    }

    public function verifyEmail(DateTimeImmutable $occurredOn): void
    {
        $event = new UserConfirmedEmailEvent($this, $occurredOn);
        $this->record($event);

        $this->roles = array_merge($this->roles, [self::ROLE_EMAIL_VERIFIED]);
    }

    /** @return Collection<\App\User\Infrastructure\Doctrine\Entity\Event\UserEvent> */
    public function getUserEvents(): Collection
    {
        return $this->events;
    }

    private function record(UserEvent $event): void
    {
        $this->events->add($event);
    }
}
