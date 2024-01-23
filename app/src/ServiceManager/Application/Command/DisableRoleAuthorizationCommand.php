<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use Symfony\Component\Uid\Uuid;

final readonly class DisableRoleAuthorizationCommand
{
    public function __construct(public Uuid $serviceId) {}
}
