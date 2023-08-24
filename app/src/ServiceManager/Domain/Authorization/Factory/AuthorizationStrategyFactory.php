<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Factory;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\DenyAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\FollowParentAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\ServiceAuthorizationStrategyInterface;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;

final class AuthorizationStrategyFactory
{
    public static function createFromTypeAndContext(AuthorizationType $type, AuthorizationContext $context): ServiceAuthorizationStrategyInterface
    {
        return match ($type) {
            AuthorizationType::ALLOW_ALL => new AllowAllAuthorizationStrategy($context),
            AuthorizationType::DENY_ALL => new DenyAllAuthorizationStrategy($context),
            AuthorizationType::FOLLOW_PARENT_RULES => new FollowParentAuthorizationStrategy($context)
        };
    }
}
