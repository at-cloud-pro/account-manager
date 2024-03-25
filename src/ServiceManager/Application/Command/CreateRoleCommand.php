<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use Symfony\Component\Uid\Uuid;

final readonly class CreateRoleCommand
{
    public function __construct(
        public Uuid $roleId,
        public Uuid $serviceId,
        public RoleFriendlyName $friendlyName,
        public RoleApiValue $apiValue,
        public AbstractRoleDescription $description,
        public bool $isDefault
    ) {}
}
