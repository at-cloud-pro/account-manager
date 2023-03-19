<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui;

use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\UI\Controller\Gui\Callback\AfterExternalServiceLoginAction
 */
final class AfterExternalServiceLoginActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testRedirectingBackToIdentifierChoice(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $data = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
            'sign_in_form[shouldUserBeRemembered]' => true,
        ];

        $crawler = $client->submit($form, $data);

        // here we're checking only if we are redirected correctly
        self::assertSame('http://localhost/gather_identifier_type', $crawler->getUri());
    }

    public function testUserWhoAlreadyHasProfileCreated(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $user = $this->getPreparedBaseUser();
        $service = $this->getPreparedService();

        $container = $this->getContainer();

        /** @var \App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository $profileRepository */
        $profileRepository = $container->get(ProfileRepository::class);
        $profile = new Profile($user, $service, 'id', Uuid::v4()->toRfc4122());
        $profileRepository->add($profile, true);

        $crawler = $client->request('GET', '/authorize?service=mock_service_1&show_sign_in_form=1');

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $data = [
            'sign_in_form[email]' => 'alice.doe@example.com',
            'sign_in_form[password]' => 'awesomealice',
            'sign_in_form[shouldUserBeRemembered]' => true,
        ];

        $crawler = $client->submit($form, $data);
        $uri = $crawler->getUri();

        self::assertIsString($uri);

        [$url, $token] = explode('?token=', $uri);

        self::assertSame('https://mock-domain-1.com/mock-url-2', $url);
        self::assertMatchesRegularExpression('(^[\w-]*\.[\w-]*\.[\w-]*$)', $token);
    }

    public function testEntranceByUnloggedUser(): void
    {
        $client = self::createClient();
        $client->request('GET', '/redirect_to_external_service');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
