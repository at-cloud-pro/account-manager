<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Strategy;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;

interface EnvironmentAuthorizationStrategyInterface
{
    public function getType(): AuthorizationType;

    public function getContext(): AuthorizationContext;
}
