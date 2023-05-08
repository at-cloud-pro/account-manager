<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\EnableService;

use Symfony\Component\Uid\Uuid;

final readonly class EnableServiceCommand
{
    public Uuid $externalServiceId;

    public function __construct(Uuid $externalServiceId)
    {
        $this->externalServiceId = $externalServiceId;
    }
}
