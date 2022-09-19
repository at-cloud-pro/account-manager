<?php

declare(strict_types=1);

namespace App\Service\DateTime;

use DateTimeImmutable;

final class DateTimeFactory implements DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }

    public function oldest(): DateTimeImmutable
    {
        return new DateTimeImmutable('1970-01-01 00:00');
    }
}
