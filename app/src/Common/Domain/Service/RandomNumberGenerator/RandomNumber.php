<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\RandomNumberGenerator;

final class RandomNumber
{
    private string $number;

    public function __construct(string $numberAsString)
    {
        $this->number = $numberAsString;
    }

    public function toString(): string
    {
        return $this->number;
    }

    public function toInt(): int
    {
        return (int) $this->number;
    }
}
