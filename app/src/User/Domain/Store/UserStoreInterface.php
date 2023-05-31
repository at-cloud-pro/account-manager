<?php

declare(strict_types=1);

namespace App\User\Domain\Store;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

interface UserStoreInterface
{
    public function get(Uuid $id): User;

    public function getByEmail(string $email): User;

    public function store(User $user): void;

    public function remove(User $user): void;
}
