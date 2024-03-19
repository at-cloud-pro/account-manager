<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use Symfony\Component\Uid\Uuid;

final readonly class CreateProfileCommand
{
    public function __construct(
        public Uuid $profileId,
        public Uuid $serviceId,
        public Uuid $userId,
        public string $identifierType
    ) {}
}
