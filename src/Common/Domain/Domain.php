<?php

declare(strict_types=1);

namespace App\Common\Domain;

final class Domain
{
    private string $domain;

    public function __construct(string $domain)
    {
        if (!(bool) filter_var($domain, FILTER_VALIDATE_DOMAIN)) {
            throw new \InvalidArgumentException('Invalid domain');
        }

        $this->domain = $domain;
    }

    public function toString(): string
    {
        return $this->domain;
    }

    public function equals(self $domain): bool
    {
        return $this->domain === $domain->toString();
    }
}
