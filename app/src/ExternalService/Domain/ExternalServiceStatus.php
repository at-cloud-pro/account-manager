<?php

declare(strict_types=1);

namespace App\ExternalService\Domain;

final readonly class ExternalServiceStatus
{
    private bool $active;

    public function __construct(bool $active)
    {
        $this->active = $active;
    }

    public static function active(): self
    {
        return new self(true);
    }

    public static function inactive(): self
    {
        return new self(false);
    }

    public function isActive(): bool
    {
        return $this->active;
    }
}
