<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain;

final class ServiceTag
{
    private string $tag;

    public function __construct(string $tag)
    {
        $this->tag = $tag;
    }

    public function toString(): string
    {
        return $this->tag;
    }

    public function equals(self $tag): bool
    {
        return $this->tag === $tag->toString();
    }
}
