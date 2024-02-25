<?php

declare(strict_types=1);

namespace App\HealthCheck\UI\Command;

use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Result\AbstractResult;
use App\HealthCheck\Infrastructure\Service\HealthCheckService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:health',
    description: 'Check the application and all corresponding services are working properly'
)]
final class HealthCheckCommand extends Command
{
    private readonly HealthCheckService $healthCheckService;

    public function __construct(HealthCheckService $healthCheckService)
    {
        parent::__construct();
        $this->healthCheckService = $healthCheckService;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $result = $this->healthCheckService->getSummarizedResult();
        if (!$result->isAppHealthy) {
            $io->error('At least one of app components is DOWN. Check list below for details:');
            $this->printServicesTable($io, $result);

            return Command::FAILURE;
        }

        $io->success('All app components are live! Check list below for details:');
        $this->printServicesTable($io, $result);

        return Command::SUCCESS;
    }

    private function printServicesTable(SymfonyStyle $io, HealthCheckResult $result): void
    {
        $rows = $result->checkerResults->map(fn (AbstractResult $result) => [
            $result->checkerClassName,
            $result->isServiceHealthy ? 'UP' : 'DOWN',
        ]);

        $io->table(['Service name', 'status'], $rows->getValues());
    }
}
