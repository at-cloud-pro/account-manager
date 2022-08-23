<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 * @covers \App\Controller\Gui\SecuredScreenAction
 */
final class SecuredScreenActionTest extends WebTestCase
{
    public function testPageLoadsCorrectly(): void
    {
        $client = static::createClient();

        $client->request('GET', '/secured');
        $this->assertResponseIsSuccessful();
    }
}
