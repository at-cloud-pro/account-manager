<?php

declare(strict_types=1);

namespace App\Landing\Domain\Changelog;

final class ChangelogVersion
{
    public readonly string $name;
    public readonly \DateTimeImmutable $date;

    /** @var ChangelogSection[] */
    public array $sections = [];

    public function __construct(string $name, \DateTimeImmutable $date)
    {
        $this->name = $name;
        $this->date = $date;
    }

    public static function fromLine(string $line): self
    {
        $stripMarkdown = substr($line, 3);
        [$name, $dateAsString] = explode(' ', $stripMarkdown);

        $dateWithoutParentheses = str_replace(['(', ')'], ['', ''], $dateAsString);

        return new self($name, new \DateTimeImmutable($dateWithoutParentheses));
    }

    public function addSection(ChangelogSection $section): void
    {
        $this->sections[] = $section;
    }
}
