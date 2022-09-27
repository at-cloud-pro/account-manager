<?php

declare(strict_types=1);

namespace App\Service\RandomNumberGenerator;

interface RandomNumberGeneratorInterface
{
    public function generateAsString(int $length): RandomNumber;
}
