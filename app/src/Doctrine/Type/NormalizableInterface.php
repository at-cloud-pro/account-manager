<?php

declare(strict_types=1);

namespace App\Doctrine\Type;

interface NormalizableInterface
{
    public function toArray(): array;
    public static function fromArray(array $serialized): static;
}