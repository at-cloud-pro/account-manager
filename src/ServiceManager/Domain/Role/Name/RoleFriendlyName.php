<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Role\Name;

final readonly class RoleFriendlyName
{
    public function __construct(public string $value) {}
}
