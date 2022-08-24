<?php

declare(strict_types=1);

namespace App\Exception;

final class ServiceRecognizedException extends \RuntimeException
{
    public static function withCannonicalName(string $host): self
    {
        return new self('Callback host is not registered.');
    }
}
