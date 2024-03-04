<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Exception;

final class CannotGenerateQrCodeException extends \RuntimeException
{
    public static function notSetUp(): self
    {
        return new self('Secret key is unavailable. Use the UI to create a new one.');
    }
}
