<?php

declare(strict_types=1);

namespace App\HealthCheck\UI\Controller\Api;

use App\HealthCheck\Infrastructure\Service\HealthCheckService;
use App\HealthCheck\UI\Controller\Api\Response\HealthCheckResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class GetHealthCheckReportAction extends AbstractController
{
    private readonly HealthCheckService $healthCheckService;

    public function __construct(HealthCheckService $healthCheckService)
    {
        $this->healthCheckService = $healthCheckService;
    }

    #[Route('/api/health', name: 'api_health_result', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $report = $this->healthCheckService->getSummarizedResult();

        $response = HealthCheckResponse::fromSummarizedResult($report);

        return $this->json($response);
    }
}
