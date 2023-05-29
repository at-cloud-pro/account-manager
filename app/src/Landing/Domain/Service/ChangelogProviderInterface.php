<?php

declare(strict_types=1);

namespace App\Landing\Domain\Service;

use App\Landing\Domain\Changelog\Changelog;

interface ChangelogProviderInterface
{
    public function getChangelog(): Changelog;
}
