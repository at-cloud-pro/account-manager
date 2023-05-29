<?php

declare(strict_types=1);

namespace App\Landing\Infrastructure\Changelog;

use App\Landing\Domain\Exception\ChangelogFileException;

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

        if (!is_string($fileContent)) {
            throw ChangelogFileException::changelogFileInvalid();
        }

        return new ChangelogFileContent($fileContent);
    }
}
