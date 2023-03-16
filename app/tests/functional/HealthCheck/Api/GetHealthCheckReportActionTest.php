<?php

declare(strict_types=1);

namespace App\Tests\functional\HealthCheck\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\HealthCheck\UI\Controller\Api\GetHealthCheckReportAction
 */
final class GetHealthCheckReportActionTest extends WebTestCase
{
    public function testBaseReportGeneration(): void
    {
        $client = self::createClient();
        $client->request('GET', 'api/health');

        self::assertResponseStatusCodeSame(200);

        $response = $client->getResponse();
        $json = $response->getContent();

        self::assertIsString($json);
        $content = json_decode($json, true);

        self::assertTrue($content['isAppHealthy']);

        self::assertIsArray($content['services']);
        self::assertCount(3, $content['services']);

        self::assertSame('AppChecker', $content['services'][0]['name']);
        self::assertSame('UP', $content['services'][0]['status']);
        self::assertIsString($content['services'][0]['lastCheckedAt']);

        self::assertSame('DbalChecker', $content['services'][1]['name']);
        self::assertSame('UP', $content['services'][0]['status']);
        self::assertIsString($content['services'][0]['lastCheckedAt']);

        self::assertSame('ApiDocChecker', $content['services'][2]['name']);
        self::assertSame('UP', $content['services'][0]['status']);
        self::assertIsString($content['services'][0]['lastCheckedAt']);
    }
}
