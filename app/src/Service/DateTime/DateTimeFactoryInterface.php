<?php

declare(strict_types=1);

namespace App\Service\DateTime;

use DateTimeImmutable;

interface DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable;

    public function oldest(): DateTimeImmutable;
}
