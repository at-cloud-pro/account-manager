<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Role\Description;

final class RoleDescription extends AbstractRoleDescription
{
    public function __construct(private readonly string $text) {}

    #[\Override]
    public function getText(): string
    {
        return $this->text;
    }
}
