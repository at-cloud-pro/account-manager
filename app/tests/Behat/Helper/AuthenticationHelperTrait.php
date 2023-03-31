<?php

declare(strict_types=1);

namespace App\Tests\Behat\Helper;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Contracts\Service\Attribute\Required;

trait AuthenticationHelperTrait
{
    private readonly UserRepository $userRepository;

    #[Required]
    public function setUserRepository(UserRepository $userRepository): void
    {
        $this->userRepository = $userRepository;
    }

    public function getUserByEmail(string $email): User|null
    {
        return $this->userRepository->findOneBy(['email' => $email]);
    }
}
