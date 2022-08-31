<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @covers \App\Controller\Api\Security\CheckJwtTokenAction
 *
 * @internal
 */
final class CheckJwtTokenActionTest extends WebTestCase
{
    public function testCheckingJwtTokenAsNonLoggedUser(): void
    {
        $client = static::createClient();

        $client->request('GET', 'api/security/check-token');

        self::assertResponseStatusCodeSame(401);

        $response = $client->getResponse();
        $json = $response->getContent();

        self::assertIsString($json);
        $content = json_decode($json, true);

        self::assertSame('JWT Token not found', $content['message']);
    }

    public function testCheckingJwtTokenAsLoggedInUser(): void
    {
        $client = static::createClient();

        /** @var UserRepository $userRepository */
        $userRepository = $this->getContainer()->get(UserRepository::class);

        /** @var UserInterface $testUser */
        $testUser = $userRepository->findOneByEmail('john.doe@example.com');
        $client->loginUser($testUser);

        $client->request('GET', 'api/security/check-token');

        self::assertResponseStatusCodeSame(204);

        $response = $client->getResponse();
        self::assertSame('', $response->getContent());
    }
}
