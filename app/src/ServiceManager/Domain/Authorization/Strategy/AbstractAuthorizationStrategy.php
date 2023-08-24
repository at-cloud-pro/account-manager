<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Strategy;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;

abstract class AbstractAuthorizationStrategy implements ServiceAuthorizationStrategyInterface
{
    private AuthorizationContext $context;

    public function __construct(AuthorizationContext $context)
    {
        $this->context = $context;
    }

    public function getContext(): AuthorizationContext
    {
        return $this->context;
    }
}
