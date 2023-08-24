<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Strategy;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;

final class FollowParentAuthorizationStrategy extends AbstractAuthorizationStrategy implements EnvironmentAuthorizationStrategyInterface
{
    public function getType(): AuthorizationType
    {
        return AuthorizationType::FOLLOW_PARENT_RULES;
    }
}
