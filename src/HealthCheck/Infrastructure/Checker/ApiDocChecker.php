<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Result;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ApiDocChecker extends AbstractChecker
{
    private readonly HttpClientInterface $httpClient;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function getCheckResult(): Result\AbstractResult
    {
        try {
            $this->httpClient->request('GET', 'http://localhost/api/doc');

            return $this->success();
        } catch (TransportExceptionInterface) {
            return $this->fail();
        }
    }
}
