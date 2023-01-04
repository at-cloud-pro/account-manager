<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Result;
use Doctrine\DBAL\Exception;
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
        $connection = $this->entityManager->getConnection();

        try {
            $connection->connect();

            return $this->success();
        } catch (Exception) {
            return $this->fail();
        }
    }
}
