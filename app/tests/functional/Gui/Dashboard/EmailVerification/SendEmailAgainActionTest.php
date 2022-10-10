<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\EmailVerification;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class SendEmailAgainActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testIfEmailIsSentOnLinkVisit(): void
    {
        $client = self::createClient();
        $client->enableProfiler();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/accounts/resend_verification_email');
        self::assertResponseRedirects('/dashboard/accounts/verify_email');

        self::assertEmailCount(1);
    }

    public function testIfEmailCannotBeSentTwice(): void
    {
        $client = self::createClient();
        $client->enableProfiler();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/accounts/resend_verification_email');
        self::assertEmailCount(1);

        $client->followRedirect();
        self::assertResponseIsSuccessful();

        $client->request('GET', '/dashboard/accounts/resend_verification_email');
        self::assertEmailCount(0);
        self::assertResponseRedirects('/dashboard/accounts/verify_email?error=wait_15_minutes');
    }
}
