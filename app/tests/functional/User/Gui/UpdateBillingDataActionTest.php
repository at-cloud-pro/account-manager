<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\UpdateBillingDataAction
 */
final class UpdateBillingDataActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testPasswordReset(): void
    {
        $client = self::createClient();

        $alice = $this->getPreparedBaseUser();
        $client->loginUser($alice, Firewall::NAME_GUI);

        $crawler = $client->request('GET', '/dashboard/account/update-billing-data');
        self::assertResponseIsSuccessful();

        $submitButtonNode = $crawler->selectButton('update_billing_data_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'update_billing_data_form[address]' => "My test Street \rMy test City",
            'update_billing_data_form[companyName]' => 'My test company',
            'update_billing_data_form[taxIdentifier]' => '12345678901',
            'update_billing_data_form[courtRegistryIdentifier]' => '1234567890',
        ];

        $client->submit($form, $data);

        self::assertResponseRedirects('/dashboard');

        $alice = $this->getPreparedBaseUser();

        self::assertSame("My test Street \rMy test City", $alice->getBillingData()->address);
        self::assertSame('My test company', $alice->getBillingData()->companyName);
        self::assertSame('12345678901', $alice->getBillingData()->taxIdentifier);
        self::assertSame('1234567890', $alice->getBillingData()->courtRegistryIdentifier);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard/account/update-billing-data');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
