<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Store;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use Symfony\Component\Uid\Uuid;

interface ProfileStoreInterface
{
    public function get(Uuid $id): Profile;

    public function add(Profile $entity, bool $flush = false): void;

    public function remove(Profile $entity, bool $flush = false): void;
}
