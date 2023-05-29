<?php

declare(strict_types=1);

namespace App\Landing\Infrastructure\Changelog;

use App\Landing\Domain\Changelog\Changelog;
use App\Landing\Domain\Changelog\ChangelogChange;
use App\Landing\Domain\Changelog\ChangelogSection;
use App\Landing\Domain\Changelog\ChangelogVersion;
use App\Landing\Domain\Service\ChangelogProviderInterface;

final readonly class ChangelogProvider implements ChangelogProviderInterface
{
    private ChangelogFileContentProvider $changelogFileContentProvider;

    public function __construct(ChangelogFileContentProvider $changelogFileContentProvider)
    {
        $this->changelogFileContentProvider = $changelogFileContentProvider;
    }

    public function getChangelog(): Changelog
    {
        $content = $this->changelogFileContentProvider->getChangelogFileContents();
        $initialStructure = $this->parseWholeFile($content);

        return $this->hydrate($initialStructure);
    }

    /**
     * @param ChangelogFileContent $changelogFileContent
     * @return mixed[]
     */
    public function parseWholeFile(ChangelogFileContent $changelogFileContent): array
    {
        $fileLines = explode("\n", $changelogFileContent->content);

        $initialStructure = [];
        $currentVersion = null;
        $currentSection = null;
        foreach ($fileLines as $line) {
            $isVersion = str_starts_with($line, '## ');
            $isSection = str_starts_with($line, '### ');
            $isChange = str_starts_with($line, '- ');

            if ($isVersion) {
                $initialStructure[$line] = [];
                $currentVersion = $line;

                continue;
            }

            if ($isSection) {
                $initialStructure[$currentVersion][$line] = [];
                $currentSection = $line;

                continue;
            }

            if ($isChange) {
                $initialStructure[$currentVersion][$currentSection][] = $line;
            }
        }

        return $initialStructure;
    }

    /**
     * @param mixed[] $initialStructure
     * @return Changelog
     */
    public function hydrate(array $initialStructure): Changelog
    {
        $changelog = new Changelog();

        foreach ($initialStructure as $versionName => $sections) {
            $version = ChangelogVersion::fromLine($versionName);

            foreach ($sections as $sectionName => $changes) {
                $section = ChangelogSection::fromLine($sectionName);

                foreach ($changes as $change) {
                    $change = ChangelogChange::fromLine($change);
                    $section->addChange($change);
                }
                $version->addSection($section);
            }
            $changelog->addVersion($version);
        }

        return $changelog;
    }
}
