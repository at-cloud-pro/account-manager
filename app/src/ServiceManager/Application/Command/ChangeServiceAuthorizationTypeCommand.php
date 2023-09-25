<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use Symfony\Component\Uid\Uuid;

final readonly class ChangeServiceAuthorizationTypeCommand
{
    public Uuid $serviceId;
    public AuthorizationType $type;

    public function __construct(Uuid $serviceId, AuthorizationType $type)
    {
        $this->serviceId = $serviceId;
        $this->type = $type;
    }
}
