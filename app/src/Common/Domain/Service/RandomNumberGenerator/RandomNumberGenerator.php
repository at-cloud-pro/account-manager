<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\RandomNumberGenerator;

final class RandomNumberGenerator implements RandomNumberGeneratorInterface
{
    public function generateAsString(int $length): RandomNumber
    {
        $min = pow(10, $length - 1);
        $max = pow(10, $length) - 1;

        $random = random_int($min, $max);

        return new RandomNumber((string) $random);
    }
}
