<?php

declare(strict_types=1);

namespace App\Service;

use DateTimeImmutable;

interface DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable;
}
