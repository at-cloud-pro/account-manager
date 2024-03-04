<?php

declare(strict_types=1);

namespace App\Landing\Domain\Exception;

final class ChangelogFileException extends \RuntimeException
{
    public static function changelogFileInvalid(): self
    {
        return new self('Changelog file is invalid or missing.');
    }
}
