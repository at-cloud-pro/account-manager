<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Description;

abstract class AbstractServiceDescription
{
    abstract public function getText(): null|string;
}
