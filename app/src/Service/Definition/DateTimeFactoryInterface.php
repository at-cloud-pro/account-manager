<?php

declare(strict_types=1);

namespace App\Service\Definition;

use DateTimeImmutable;

interface DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable;
}
