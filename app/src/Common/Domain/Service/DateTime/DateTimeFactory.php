<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\DateTime;

final class DateTimeFactory implements DateTimeFactoryInterface
{
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }
}
