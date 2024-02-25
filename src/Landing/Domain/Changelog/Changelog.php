<?php

declare(strict_types=1);

namespace App\Landing\Domain\Changelog;

final class Changelog
{
    /** @var ChangelogVersion[] */
    public array $versions = [];

    public function addVersion(ChangelogVersion $version): void
    {
        $this->versions[] = $version;
    }
}
