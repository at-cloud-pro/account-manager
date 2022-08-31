<?php

declare(strict_types=1);

namespace App\Service\UserFactory;

use App\Entity\User;
use Symfony\Component\Uid\Uuid;

interface UserFactoryInterface
{
    public function createNew(Uuid $id, string $name, string $email, string $plainPassword): User;
}
