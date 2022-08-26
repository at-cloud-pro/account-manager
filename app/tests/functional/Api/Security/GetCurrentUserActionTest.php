<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\Controller\Api\Security\GetCurrentUserAction
 *
 * @internal
 */
final class GetCurrentUserActionTest extends WebTestCase
{
    public function testGettingCurrentUser(): void
    {
        $client = static::createClient();

        /** @var UserRepository $userRepository */
        $userRepository = $this->getContainer()->get(UserRepository::class);

        /** @var UserInterface $testUser */
        $testUser = $userRepository->findOneByEmail('john.doe@example.com');
        $client->loginUser($testUser);

        $client->request('GET', '/api/security/me');
        $response = $client->getResponse();

        self::assertSame(200, $response->getStatusCode());

        $json = $response->getContent();
        self::assertIsString($json);

        $content = json_decode($json, true);

        self::assertArrayHasKey('id', $content);
        self::assertTrue(Uuid::isValid($content['id']));

        self::assertArrayHasKey('name', $content);
        self::assertSame('John Doe', $content['name']);

        self::assertArrayHasKey('email', $content);
        self::assertSame('john.doe@example.com', $content['email']);
    }
}
