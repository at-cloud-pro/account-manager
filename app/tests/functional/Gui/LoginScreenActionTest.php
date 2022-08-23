<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 * @covers \App\Controller\Gui\LoginScreenAction
 */
final class LoginScreenActionTest extends WebTestCase
{
    public function testPageLoadsCorrectly(): void
    {
        $client = self::createClient();

        $client->request('GET', '/authorize');
        $this->assertResponseIsSuccessful();
    }
}
