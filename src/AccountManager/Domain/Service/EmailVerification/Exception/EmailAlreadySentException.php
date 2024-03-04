<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailVerification\Exception;

final class EmailAlreadySentException extends \RuntimeException
{
    public static function waitForReturn(): self
    {
        return new self('Email was sent less than 15 minutes ago, wait before sending next one.');
    }
}
