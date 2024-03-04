<?php

declare(strict_types=1);

namespace App\Common\Domain;

final class DomainList
{
    /** @var Domain[] */
    private array $domains = [];

    public function add(Domain $domain): void
    {
        $this->domains[] = $domain;
    }

    /** @return Domain[] */
    public function toArray(): array
    {
        return $this->domains;
    }

    public function isEmpty(): bool
    {
        return 0 === count($this->domains);
    }

    public function has(Domain $domain): bool
    {
        foreach ($this->domains as $existingDomain) {
            if ($existingDomain->equals($domain)) {
                return true;
            }
        }

        return false;
    }
}
