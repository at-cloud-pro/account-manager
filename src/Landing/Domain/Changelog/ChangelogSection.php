<?php

declare(strict_types=1);

namespace App\Landing\Domain\Changelog;

final class ChangelogSection
{
    public readonly string $name;
    public bool $containsOnlyInternalChanges = true;

    /** @var ChangelogChange[] */
    public array $changes = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public static function fromLine(string $line): self
    {
        return new self(substr($line, 4));
    }

    public function addChange(ChangelogChange $change): void
    {
        $this->changes[] = $change;

        if ($this->containsOnlyInternalChanges) {
            $this->containsOnlyInternalChanges = $change->internal;
        }
    }
}
