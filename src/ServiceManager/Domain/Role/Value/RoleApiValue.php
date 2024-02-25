<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Role\Value;

final readonly class RoleApiValue
{
    public function __construct(public string $value) {}
}
