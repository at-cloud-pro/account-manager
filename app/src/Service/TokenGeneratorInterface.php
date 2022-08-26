<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\User;

interface TokenGeneratorInterface
{
    public function generateTokenForUser(User $user): string;
}
