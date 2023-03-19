<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\EnableExternalService;

use Symfony\Component\Uid\Uuid;

final readonly class EnableExternalServiceCommand
{
    public Uuid $externalServiceId;

    public function __construct(Uuid $externalServiceId)
    {
        $this->externalServiceId = $externalServiceId;
    }
}
