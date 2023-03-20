<?php

declare(strict_types=1);

namespace App\Tests\functional\Profile\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\Profile\UI\Controller\Gui\GatherUserIdentifierTypeAction
 */
final class GatherUserIdentifierTypeActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testCorrectProfileCreationWithEmail(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $container = $this->getContainer();

        /** @var ProfileRepository $profileRepository */
        $profileRepository = $container->get(ProfileRepository::class);

        $user = $this->getPreparedBaseUser();
        $service = $this->getPreparedService();

        $client->loginUser($user, Firewall::NAME_GUI);

        $crawler = $client->request('GET', '/authorize?service=mock_service_1&show_sign_in_form=1');

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $data = [
            'sign_in_form[email]' => 'alice.doe@example.com',
            'sign_in_form[password]' => 'awesomealice',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $crawler = $client->submit($form, $data);

        // test start
        $submitButtonNode = $crawler->selectButton('create_profile[save]');
        $form = $submitButtonNode->form();

        $data = ['create_profile[type]' => 'email'];

        $client->followRedirects(false);
        $client->submit($form, $data);

        self::assertResponseRedirects('/redirect_to_external_service');

        $profile = $profileRepository->findOneBy([
            'user' => $user,
            'externalService' => $service,
        ]);

        self::assertNotNull($profile);

        self::assertSame('email', $profile->getIdentifierType());
        self::assertSame('alice.doe@example.com', $profile->getIdentifierValue());
    }

    public function testCorrectProfileCreationWithId(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $container = $this->getContainer();

        /** @var ProfileRepository $profileRepository */
        $profileRepository = $container->get(ProfileRepository::class);

        $user = $this->getPreparedBaseUser();
        $service = $this->getPreparedService();

        $client->loginUser($user, Firewall::NAME_GUI);

        $crawler = $client->request('GET', '/authorize?service=mock_service_1&show_sign_in_form=1');

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $data = [
            'sign_in_form[email]' => 'alice.doe@example.com',
            'sign_in_form[password]' => 'awesomealice',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $crawler = $client->submit($form, $data);

        // test start
        $submitButtonNode = $crawler->selectButton('create_profile[save]');
        $form = $submitButtonNode->form();

        $data = ['create_profile[type]' => 'id'];

        $client->followRedirects(false);
        $client->submit($form, $data);

        self::assertResponseRedirects('/redirect_to_external_service');

        $profile = $profileRepository->findOneBy([
            'user' => $user,
            'externalService' => $service,
        ]);

        self::assertNotNull($profile);

        self::assertSame('id', $profile->getIdentifierType());
        self::assertTrue(Uuid::isValid($profile->getIdentifierValue()));
    }

    public function testPageVisitByUnlogged(): void
    {
        $client = self::createClient();
        $client->request('GET', '/redirect_to_external_service');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
