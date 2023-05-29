<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Exception;

use Symfony\Component\Uid\Uuid;

final class ServiceBoardEntityException extends \RuntimeException
{
    public static function notExists(Uuid $id): self
    {
        return new self(sprintf('Service board with given ID does not exist. (id: %s)', $id));
    }
}
