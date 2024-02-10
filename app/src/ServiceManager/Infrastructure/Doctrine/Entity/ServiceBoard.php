<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceBoardRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ServiceBoardRepository::class)]
#[ORM\Table(name: 'service_board')]
class ServiceBoard
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne(inversedBy: 'boards')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne(inversedBy: 'board')]
    #[ORM\JoinColumn(name: 'service_id', nullable: false)]
    private Service $service;

    #[ORM\Column(type: 'string', length: 255)]
    private string $boardMemberType;

    public function __construct(Uuid $id, User $user, Service $service, ServiceBoardMemberType $boardMemberType)
    {
        $this->id = $id;
        $this->user = $user;
        $this->service = $service;
        $this->boardMemberType = $boardMemberType->value;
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

    public function getBoardMemberType(): ServiceBoardMemberType
    {
        return ServiceBoardMemberType::from($this->boardMemberType);
    }

    public function makeManager(): void
    {
        $this->boardMemberType = ServiceBoardMemberType::Manager->value;
    }

    public function makeOwner(): void
    {
        $this->boardMemberType = ServiceBoardMemberType::Owner->value;
    }

    public function isOwner(): bool
    {
        return ServiceBoardMemberType::Owner == $this->getBoardMemberType();
    }
}
