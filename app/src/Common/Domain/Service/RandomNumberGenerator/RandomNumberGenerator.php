<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\RandomNumberGenerator;

use Random\RandomException;

final class RandomNumberGenerator implements RandomNumberGeneratorInterface
{
    /** @throws RandomException */
    public function generateAsString(int $length): RandomNumber
    {
        $min = pow(10, $length - 1);
        $max = pow(10, $length) - 1;

        $random = random_int($min, $max);

        return new RandomNumber((string) $random);
    }
}
