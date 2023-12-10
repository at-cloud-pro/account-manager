<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Url;

abstract class AbstractServiceUrl
{
    abstract public function getText(): null|string;
}
