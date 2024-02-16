<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Exception;

use Symfony\Component\Uid\Uuid;

final class ProfileEntityException extends \RuntimeException
{
    public static function notExists(Uuid $id): self
    {
        return new self(sprintf('Profile with given ID does not exist. (id: %s)', $id));
    }
}
