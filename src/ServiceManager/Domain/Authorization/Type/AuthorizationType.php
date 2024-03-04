<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Type;

enum AuthorizationType: string
{
    case ALLOW_ALL = 'allow_all';

    case DENY_ALL = 'deny_all';

    case FOLLOW_PARENT_RULES = 'follow_parent_rules';
}
