<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Entity;

use App\ExternalService\Domain\ExternalServiceBoardMemberType;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceBoardRepository;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ExternalServiceBoardRepository::class)]
class ExternalServiceBoard
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne(cascade: ['remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ExternalService $externalService;

    #[ORM\Column(type: 'string', length: 255)]
    private string $boardMemberType;

    public function __construct(Uuid $id, User $user, ExternalService $externalService, ExternalServiceBoardMemberType $boardMemberType)
    {
        $this->id = $id;
        $this->user = $user;
        $this->externalService = $externalService;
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

    public function getExternalService(): ExternalService
    {
        return $this->externalService;
    }

    public function getBoardMemberType(): ExternalServiceBoardMemberType
    {
        return ExternalServiceBoardMemberType::from($this->boardMemberType);
    }
}
