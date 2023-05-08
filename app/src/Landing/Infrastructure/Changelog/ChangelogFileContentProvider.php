<?php

declare(strict_types=1);

namespace App\Landing\Infrastructure\Changelog;

class ChangelogFileContentProvider
{
    private string $changelogFilePath;

    public function __construct(string $changelogFilePath)
    {
        $this->changelogFilePath = $changelogFilePath;
    }

    public function getChangelogFileContents(): ChangelogFileContent
    {
        $fileContent = file_get_contents($this->changelogFilePath);

        return new ChangelogFileContent($fileContent);
    }
}
