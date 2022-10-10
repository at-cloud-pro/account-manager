<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\RandomNumberGenerator;

interface RandomNumberGeneratorInterface
{
    public function generateAsString(int $length): RandomNumber;
}
