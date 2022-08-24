<?php

declare(strict_types=1);

namespace App\Exception;

final class CallbackHostNotRecognizedException extends \RuntimeException
{
    public static function withHost(string $host): self
    {
        return new self('Callback host is not registered.');
    }
}
