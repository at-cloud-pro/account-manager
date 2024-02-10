<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Entity\Event;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserEventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UserEventRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: Types::STRING)]
#[ORM\DiscriminatorMap(UserEventMap::USER_EVENT_MAP)]
class UserEvent
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne(inversedBy: 'events')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    /** @var mixed[] $payload */
    #[ORM\Column(type: 'json')]
    protected array $payload;

    #[ORM\Column(type: 'datetime_immutable')]
    private readonly \DateTimeImmutable $occurredOn;

    /** @param mixed[] $payload */
    public function __construct(User $userToBeMarked, array $payload, \DateTimeImmutable $occurredOn)
    {
        $this->id = Uuid::v4();
        $this->user = $userToBeMarked;
        $this->payload = $payload;
        $this->occurredOn = $occurredOn;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return $this->occurredOn;
    }

    /** @return mixed[] */
    public function getPayload(): array
    {
        return $this->payload;
    }

    public function getType(): string
    {
        $registeredEvents = UserEventMap::USER_EVENT_MAP;
        $className = static::class;

        /** @var string $type must be string because registered events list is always containing a children */
        $type = array_search($className, $registeredEvents, true);

        return $type;
    }
}
