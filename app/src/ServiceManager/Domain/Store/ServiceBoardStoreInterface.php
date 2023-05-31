<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Store;

use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use Symfony\Component\Uid\Uuid;

interface ServiceBoardStoreInterface
{
    public function get(Uuid $id): ServiceBoard;

    public function remove(ServiceBoard $serviceBoard, bool $flush = false): void;
}
