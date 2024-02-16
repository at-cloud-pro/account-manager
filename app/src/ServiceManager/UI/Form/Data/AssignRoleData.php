<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;

final class AssignRoleData
{
    public ServiceRole $role;
}
