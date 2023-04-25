<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\ChangeServiceOwner;

use Symfony\Component\Uid\Uuid;

final readonly class ChangeServiceOwnerCommand
{
    public Uuid $serviceId;
    public Uuid $currentOwnerId;
    public Uuid $newOwnerId;

    public function __construct(Uuid $serviceId, Uuid $currentOwnerId, Uuid $newOwnerId)
    {
        $this->serviceId = $serviceId;
        $this->currentOwnerId = $currentOwnerId;
        $this->newOwnerId = $newOwnerId;
    }
}
