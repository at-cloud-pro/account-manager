<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\DateTime;

use DateTimeImmutable;

interface DateTimeFactoryInterface
{
    public function now(): DateTimeImmutable;
}
