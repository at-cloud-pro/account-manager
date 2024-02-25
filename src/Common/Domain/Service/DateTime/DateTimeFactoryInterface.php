<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\DateTime;

interface DateTimeFactoryInterface
{
    public function now(): \DateTimeImmutable;
}
