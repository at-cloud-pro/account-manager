<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Result;
use Doctrine\ORM\EntityManagerInterface;

final class DbalChecker extends AbstractChecker
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getCheckResult(): Result\AbstractResult
    {
        try {
            $connection = $this->entityManager->getConnection();
            $connection->executeQuery('SELECT DATABASE()')->fetchOne();

            return $this->success();
        } catch (\Throwable) {
            return $this->fail();
        }
    }
}
