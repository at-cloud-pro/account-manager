<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Jwt;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

interface ProfileAwareJwtManagerInterface extends JWTTokenManagerInterface
{
    public function createFromProfile(Profile $profile): string;
}
