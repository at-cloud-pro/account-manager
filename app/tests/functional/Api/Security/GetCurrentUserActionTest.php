<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Common\Infrastructure\Doctrine\Entity\Profile;
use App\Common\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\User\UI\Controller\Api\GetCurrentUserAction
 *
 * @internal
 */
final class GetCurrentUserActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testGettingCurrentUser(): void
    {
        $client = self::createClient();

        $user = $this->getPreparedBaseUser();
        $service = $this->getPreparedService();
        $id = Uuid::v4()->toRfc4122();

        $container = $this->getContainer();

        /** @var \App\Common\Infrastructure\Doctrine\Repository\ProfileRepository $profileRepository */
        $profileRepository = $container->get(ProfileRepository::class);

        $profile = new Profile($user, $service, 'id', $id);
        $profileRepository->add($profile, true);

        $client->loginUser($user, \App\Common\Infrastructure\Symfony\Security\Firewall::NAME_API);

        $client->request('GET', '/api/security/me', server: ['HTTP_X-Sso-External-Service-Id' => $service->getId()]);
        self::assertResponseStatusCodeSame(200);

        $response = $client->getResponse();
        $json = $response->getContent();
        self::assertIsString($json);

        $content = json_decode($json, true);

        self::assertArrayHasKey('name', $content);
        self::assertSame('Alice Doe', $content['name']);

        self::assertArrayHasKey('identifier', $content);
        self::assertIsArray($content['identifier']);

        self::assertArrayHasKey('type', $content['identifier']);
        self::assertSame('id', $content['identifier']['type']);

        self::assertArrayHasKey('value', $content['identifier']);
        self::assertSame($id, $content['identifier']['value']);
    }

    public function testIfNotSettingHeaderShows403(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedBaseUser(), \App\Common\Infrastructure\Symfony\Security\Firewall::NAME_API);
        $client->request('GET', '/api/security/me');

        self::assertResponseStatusCodeSame(403);

        $json = $client->getResponse()->getContent();
        self::assertNotFalse($json);

        $content = json_decode($json, true);

        self::assertArrayHasKey('code', $content);
        self::assertSame(403, $content['code']);

        self::assertArrayHasKey('message', $content);
        self::assertSame('Forbidden', $content['message']);

        self::assertArrayHasKey('details', $content);
        self::assertSame('No service ID provided in header.', $content['details']);
    }
}
