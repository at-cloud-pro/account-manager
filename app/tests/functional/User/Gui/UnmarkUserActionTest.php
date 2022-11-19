<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\TestDatabaseWalkerTrait;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\UnmarkUserAction
 */
final class UnmarkUserActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use TestDatabaseWalkerTrait;

    public function testHappyPath(): void
    {
        $client = self::createClient();

        /** @var User $john */
        $john = $this->getDatabaseEntity(User::class, ['email' => 'john.doe@example.com']);

        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $alice */
        $alice = $this->getDatabaseEntity(User::class, ['email' => 'alice.doe@example.com']);

        $john->markAccountForRemoval($alice);
        $this->storeUser($john);

        $client->loginUser($john, Firewall::NAME_GUI);

        $client->request('GET', "account/unmark/{$john->getId()}");
        self::assertResponseRedirects('/dashboard/accounts');

        $john = $this->getPreparedAdminUser();
        self::assertSame(['ROLE_USER', 'ROLE_ADMIN'], $john->getRoles());
    }

    public function testBaseUserAccessShouldBePermitted(): void
    {
        $client = self::createClient();
        $alice = $this->getPreparedBaseUser();

        $client->loginUser($alice, Firewall::NAME_GUI);
        $client->request('GET', "account/unmark/{$alice->getId()}");

        self::assertResponseStatusCodeSame(403);
    }

    public function testUnauthorizedAccessShouldBePermitted(): void
    {
        $client = self::createClient();
        $client->request('GET', 'account/unmark/00000000-0000-0000-0000-000000000000');

        self::assertResponseRedirects('http://localhost/authorize');
    }
}
