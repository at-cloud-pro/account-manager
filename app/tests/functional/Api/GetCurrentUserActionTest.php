<?php

declare(strict_types=1);

namespace App\Tests\functional\Api;

use App\Tests\functional\helper\HttpClientAwareTestCase;

/**
 * @covers \App\Controller\Api\GetCurrentUserAction
 *
 * @internal
 */
final class GetCurrentUserActionTest extends HttpClientAwareTestCase
{
    public function testHelloWorldResponse(): void
    {
        $response = $this->httpClient->request('GET', '/api/account/me');
        $data = $response->toArray();

        self::assertSame(200, $response->getStatusCode());

        self::assertArrayHasKey('id', $data);
        self::assertSame('00000000-0000-0000-0000-000000000000', $data['id']);

        self::assertArrayHasKey('name', $data);
        self::assertSame('John Doe', $data['name']);
    }
}
