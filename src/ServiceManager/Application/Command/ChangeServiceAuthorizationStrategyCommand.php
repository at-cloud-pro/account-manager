<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use Symfony\Component\Uid\Uuid;

final readonly class ChangeServiceAuthorizationStrategyCommand
{
    public Uuid $serviceId;
    public AuthorizationType $type;
    public AuthorizationContext $context;

    public function __construct(Uuid $serviceId, AuthorizationType $type, AuthorizationContext $context)
    {
        $this->serviceId = $serviceId;
        $this->type = $type;
        $this->context = $context;
    }
}
