<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Entity\User;

use App\AccountManager\Domain\Event\UserConfirmedEmailEvent;
use App\AccountManager\Domain\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Event\UserWasMarkedToBeRemovedEvent;
use App\AccountManager\Domain\Exception\CannotGenerateQrCodeException;
use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Domain\UserCountry;
use App\AccountManager\Domain\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use App\AccountManager\Infrastructure\Google\GoogleTwoFactorTokenConfiguration;
use App\Common\Domain\Email;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Scheb\TwoFactorBundle\Model\Totp\TotpConfiguration;
use Scheb\TwoFactorBundle\Model\Totp\TotpConfigurationInterface;
use Scheb\TwoFactorBundle\Model\Totp\TwoFactorInterface;
use Scheb\TwoFactorBundle\Model\TrustedDeviceInterface;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity('email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, TwoFactorInterface, TrustedDeviceInterface
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(length: 255)]
    private string $name;

    /** @var string[] */
    #[ORM\Column(type: 'json')]
    private array $roles;

    #[ORM\Column]
    private string $password;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(length: 255)]
    private string $registrationSource;

    #[ORM\Column]
    private ?\DateTimeImmutable $passwordLastChange = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $billingAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $billingCompanyName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $billingTaxIdentifier = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $billingCourtRegistryIdentifier = null;

    #[ORM\Column(length: 5)]
    private string $appLanguage;

    #[ORM\Column(length: 2)]
    private string $country;

    #[ORM\OneToMany(
        targetEntity: UserEvent::class,
        mappedBy: 'user',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    private Collection $events;

    /** @var Collection<ServiceBoard> */
    #[ORM\OneToMany(
        targetEntity: ServiceBoard::class,
        mappedBy: 'user'
    )]
    private Collection $boards;

    #[ORM\OneToMany(
        targetEntity: Profile::class,
        mappedBy: 'user',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    private Collection $profiles;

    #[ORM\Column(type: 'boolean')]
    private bool $emailConfirmed = false;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $totpSecret = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $totpSecretSetAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $totpSuccessfullyConfiguredAt = null;

    #[ORM\Column(type: 'integer')]
    private int $trustedVersion = 0;

    /** @param UserRole[] $roles */
    public function __construct(Uuid $id, string $name, string $email, array $roles, UserRegistrationSource $registrationSource)
    {
        $now = new \DateTimeImmutable();

        $this->events = new ArrayCollection();
        $this->profiles = new ArrayCollection();
        $this->boards = new ArrayCollection();
        $this->roles = [];

        // each user has initial role
        $this->addRole(UserRole::User);

        // launch creation event
        $event = new UserWasCreatedEvent($this, $email, $registrationSource, $now);
        $this->record($event);

        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->registrationSource = $registrationSource->value;

        foreach ($roles as $role) {
            $this->addRole($role);
        }

        $this->createdAt = $now;

        $this->setAppLanguage(UserAppLanguage::default());
        $this->setCountry(UserCountry::default());
    }

    public function eraseCredentials(): void {}

    public function changePassword(string $newHashedPassword): void
    {
        $now = new \DateTimeImmutable();

        $event = new UserPasswordWasChangedEvent($this, $now);
        $this->record($event);

        $this->password = $newHashedPassword;
        $this->passwordLastChange = $now;

        $this->removeRole(UserRole::UserMustChangePassword);
    }

    public function forcePasswordChange(): void
    {
        $this->addRole(UserRole::UserMustChangePassword);
    }

    public function markAccountForRemoval(User $initiator): void
    {
        $event = new UserWasMarkedToBeRemovedEvent($this, $initiator, new \DateTimeImmutable());
        $this->record($event);

        $this->addRole(UserRole::UserToBeRemoved);
    }

    public function unmark(User $initiator): void
    {
        $event = new UserWasMarkedToBeRemovedEvent($this, $initiator, new \DateTimeImmutable());
        $this->record($event);

        $this->removeRole(UserRole::UserToBeRemoved);
    }

    public function confirmEmailAddress(\DateTimeImmutable $occurredOn): void
    {
        $event = new UserConfirmedEmailEvent($this, $occurredOn);
        $this->record($event);

        $this->emailConfirmed = true;
    }

    public function updateBillingData(UserBillingData $billingData): void
    {
        $this->billingAddress = $billingData->address;
        $this->billingCompanyName = $billingData->companyName;
        $this->billingTaxIdentifier = $billingData->taxIdentifier;
        $this->billingCourtRegistryIdentifier = $billingData->courtRegistryIdentifier;
    }

    public function getBillingData(): UserBillingData
    {
        return new UserBillingData(
            $this->billingAddress,
            $this->billingCompanyName,
            $this->billingTaxIdentifier,
            $this->billingCourtRegistryIdentifier
        );
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setEvents(Collection $events): void
    {
        $this->events = $events;
    }

    /** @return Collection<UserEvent> */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getEmail(): Email
    {
        return new Email($this->email);
    }

    /** @return string[] */
    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRegistrationSource(): string
    {
        return $this->registrationSource;
    }

    public function getPasswordLastChange(): ?\DateTimeImmutable
    {
        return $this->passwordLastChange;
    }

    private function record(UserEvent $event): void
    {
        $this->events->add($event);
    }

    public function addRole(UserRole $role): void
    {
        $this->roles = array_unique([...$this->getRoles(), $role->value]);
    }

    public function removeRole(UserRole $role): void
    {
        $this->roles = array_diff($this->roles, [$role->value]);
    }

    public function hasRole(UserRole $role): bool
    {
        return $this->listRoles()->contains($role);
    }

    /** @return Collection<UserRole> */
    public function listRoles(): Collection
    {
        $roles = array_map(fn (string $roleAsString) => UserRole::from($roleAsString), $this->roles);

        return new ArrayCollection($roles);
    }

    public function isEmailConfirmed(): bool
    {
        return $this->emailConfirmed;
    }

    public function setAppLanguage(UserAppLanguage $appLanguage): void
    {
        $this->appLanguage = $appLanguage->value;
    }

    public function getAppLanguage(): UserAppLanguage
    {
        return UserAppLanguage::from($this->appLanguage);
    }

    public function setCountry(UserCountry $country): void
    {
        $this->country = $country->value;
    }

    public function getCountry(): UserCountry
    {
        return UserCountry::from($this->country);
    }

    public function getProfiles(): Collection
    {
        return $this->profiles;
    }

    /** @return Collection<ServiceBoard> */
    public function getServicesUserIsInBoard(): Collection
    {
        return $this->boards;
    }

    public function isTotpAuthenticationEnabled(): bool
    {
        return null !== $this->totpSecret && null !== $this->totpSuccessfullyConfiguredAt;
    }

    public function configureTwoFactorAuthentication(string $secret): void
    {
        $this->totpSecret = $secret;
        $this->totpSecretSetAt = new \DateTimeImmutable();
    }

    public function revokeTwoFactorAuthorization(): void
    {
        $this->totpSecret = null;
        $this->totpSuccessfullyConfiguredAt = null;
        $this->totpSecretSetAt = null;
    }

    /** @throws CannotGenerateQrCodeException */
    public function getTotpQrCodeValidity(): \DateTimeImmutable
    {
        if (null === $this->totpSecretSetAt) {
            throw CannotGenerateQrCodeException::notSetUp();
        }

        return $this->totpSecretSetAt->modify('+5 minutes');
    }

    public function confirmTwoFactorAuthenticationSetupSuccess(): void
    {
        $this->totpSuccessfullyConfiguredAt = new \DateTimeImmutable();
    }

    public function getTotpAuthenticationUsername(): string
    {
        return $this->email;
    }

    public function getTotpAuthenticationConfiguration(): ?TotpConfigurationInterface
    {
        if (null === $this->totpSecret) {
            return null;
        }

        /** @var string $secret */
        $secret = $this->totpSecret;

        return new TotpConfiguration(
            $secret,
            GoogleTwoFactorTokenConfiguration::ALGORITHM,
            GoogleTwoFactorTokenConfiguration::PERIOD,
            GoogleTwoFactorTokenConfiguration::DIGITS
        );
    }

    public function getTrustedTokenVersion(): int
    {
        return $this->trustedVersion;
    }

    public function invalidateAllTrustedDevices(): void
    {
        ++$this->trustedVersion;
    }
}
