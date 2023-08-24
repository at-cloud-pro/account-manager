<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Context;

final class AuthorizationContext
{
    public function __construct()
    {
    }

    /** @return mixed[] */
    public function toArray(): array
    {
        return [];
    }

    /** @param mixed[] $array */
    public static function fromArray(array $array): self
    {
        return new self();
    }
}
