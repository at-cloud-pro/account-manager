<?php

declare(strict_types=1);

namespace App\Landing\Domain\Changelog;

final readonly class ChangelogChange
{
    public string $change;
    public bool $internal;

    public function __construct(string $change, bool $isInternal)
    {
        $this->change = $change;
        $this->internal = $isInternal;
    }

    public static function fromLine(string $line): self
    {
        $change = substr($line, 2);
        $internal = str_contains($line, '[internal]');

        return new self($change, $internal);
    }
}
