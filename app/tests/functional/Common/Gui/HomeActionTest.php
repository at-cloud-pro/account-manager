<?php

declare(strict_types=1);

namespace App\Tests\functional\Common\Gui;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\HomeAction
 */
final class HomeActionTest extends WebTestCase
{
    public function testHomePage(): void
    {
        $client = self::createClient();

        $client->request('GET', '/');
        self::assertResponseIsSuccessful();
    }
}
