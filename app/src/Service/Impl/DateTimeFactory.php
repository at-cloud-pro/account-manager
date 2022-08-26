<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Service\Definition\DateTimeFactoryInterface;
use DateTimeImmutable;

final class DateTimeFactory implements DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
