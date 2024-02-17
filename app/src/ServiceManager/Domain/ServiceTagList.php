<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain;

final class ServiceTagList
{
    /** @var ServiceTag[] */
    private array $tags = [];

    public function add(ServiceTag $tag): void
    {
        $this->tags[] = $tag;
    }

    /** @return ServiceTag[] */
    public function toArray(): array
    {
        return $this->tags;
    }

    public function isEmpty(): bool
    {
        return 0 === count($this->tags);
    }

    public function has(ServiceTag $tag): bool
    {
        foreach ($this->tags as $existingTag) {
            if ($existingTag->equals($tag)) {
                return true;
            }
        }

        return false;
    }
}
