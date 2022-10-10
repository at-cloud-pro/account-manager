<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Account;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Account\ChangeAccountPasswordAction
 */
final class ChangeAccountPasswordActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testPasswordReset(): void
    {
        $client = self::createClient();
        $client->enableProfiler();

        $alice = $this->getPreparedBaseUser();
        $aliceOldPasswordHash = $alice->getPassword();

        $client->loginUser($alice, Firewall::NAME_GUI);

        $crawler = $client->request('GET', '/dashboard/account/change-password');
        self::assertResponseIsSuccessful();

        $submitButtonNode = $crawler->selectButton('change_account_password[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'change_account_password[currentPassword]' => 'awesomealice',
            'change_account_password[newPassword][first]' => 'awesomealice2',
            'change_account_password[newPassword][second]' => 'awesomealice2',
        ];

        $client->submit($form, $data);

        self::assertResponseRedirects('/dashboard');
        self::assertEmailCount(1);

        $user = $this->getAuthUserByEmail('alice.doe@example.com');

        self::assertNotNull($user);
        self::assertNotSame($aliceOldPasswordHash, $user->getPassword());
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard/account/change-password');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
