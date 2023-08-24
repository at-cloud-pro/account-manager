<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Strategy;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;

final class DenyAllAuthorizationStrategy extends AbstractAuthorizationStrategy
{
    public function getType(): AuthorizationType
    {
        return AuthorizationType::DENY_ALL;
    }
}
