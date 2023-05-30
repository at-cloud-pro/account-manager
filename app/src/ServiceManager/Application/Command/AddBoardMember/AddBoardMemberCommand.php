<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\AddBoardMember;

use Symfony\Component\Uid\Uuid;

final readonly class AddBoardMemberCommand
{
    public string $userEmail;
    public Uuid $serviceId;

    public function __construct(string $userEmail, Uuid $serviceId)
    {
        $this->userEmail = $userEmail;
        $this->serviceId = $serviceId;
    }
}
