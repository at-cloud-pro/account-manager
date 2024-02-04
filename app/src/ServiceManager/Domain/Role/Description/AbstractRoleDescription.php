<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Role\Description;

abstract class AbstractRoleDescription
{
    abstract public function getText(): null|string;
}
