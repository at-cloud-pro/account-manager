<?php

declare(strict_types=1);

namespace App\Landing\Infrastructure\Changelog;

final readonly class ChangelogFileContent
{
    public string $content;

    public function __construct(string $content)
    {
        $this->content = $content;
    }
}
