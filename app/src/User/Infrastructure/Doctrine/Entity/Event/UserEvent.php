<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Doctrine\Entity\Event;

use App\User\Domain\Event\UserConfirmedEmailEvent;
use App\User\Domain\Event\UserPasswordWasChangedEvent;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserEventRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UserEventRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: Types::STRING)]
#[ORM\DiscriminatorMap(self::USER_EVENT_MAP)]
class UserEvent
{
    public const USER_EVENT_MAP = [
        'user_confirmed_email' => UserConfirmedEmailEvent::class,
        'user_password_changed' => UserPasswordWasChangedEvent::class,
    ];

    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne(inversedBy: 'events')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    /** @var mixed[] $payload */
    #[ORM\Column(type: 'json')]
    protected array $payload;

    #[ORM\Column(type: 'datetime_immutable')]
    private readonly DateTimeImmutable $occurredOn;

    /** @param mixed[] $payload */
    public function __construct(User $userToBeMarked, array $payload, DateTimeImmutable $occurredOn)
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

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
}
