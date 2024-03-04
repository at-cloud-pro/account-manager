<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Strategy;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;

final class AllowAllAuthorizationStrategy extends AbstractAuthorizationStrategy
{
    public function getType(): AuthorizationType
    {
        return AuthorizationType::ALLOW_ALL;
    }
}
