<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\DisableService;

use Symfony\Component\Uid\Uuid;

final readonly class DisableServiceCommand
{
    public Uuid $externalServiceId;

    public function __construct(Uuid $externalServiceId)
    {
        $this->externalServiceId = $externalServiceId;
    }
}
