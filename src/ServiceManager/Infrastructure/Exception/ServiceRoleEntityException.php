<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Exception;

use Symfony\Component\Uid\Uuid;

final class ServiceRoleEntityException extends \RuntimeException
{
    public static function notExists(Uuid $id): self
    {
        $message = sprintf('Service role with given UUID does not exist. (id: %s)', $id);

        return new self($message);
    }
}
