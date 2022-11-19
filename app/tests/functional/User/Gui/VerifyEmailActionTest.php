<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui;

use App\Common\Infrastructure\Doctrine\Entity\VerifyEmailCode;
use App\Common\Infrastructure\Doctrine\Repository\VerifyEmailCodeRepository;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\EmailVerification\VerifyEmailAction
 */
final class VerifyEmailActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testSuccessfulEmailVerification(): void
    {
        $client = self::createClient();

        /**
         * @see TestActorsFixture alice has not verified her email
         *
         * @var \App\User\Infrastructure\Doctrine\Entity\User\User $user
         */
        $user = $this->getAuthUserByEmail('alice.doe@example.com');

        // we artificially check if we can
        /** @var VerifyEmailCodeRepository $repository */
        $repository = $this->getContainer()->get(VerifyEmailCodeRepository::class);
        $code = new VerifyEmailCode('123456', $user, new \DateTimeImmutable());
        $repository->add($code);

        $client->loginUser($user, Firewall::NAME_GUI);

        // we're loading verify email page
        $crawler = $client->request('GET', '/dashboard/accounts/verify_email');
        self::assertResponseIsSuccessful();

        $submitButtonNode = $crawler->selectButton('verify_user_email[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = ['verify_user_email[code]' => '123456'];

        $client->submit($form, $data);

        // we want to be redirected to dashboard
        self::assertResponseRedirects('/dashboard');

        // we want code to be marked as used
        $code = $repository->findOneBy(['code' => '123456']);
        self::assertNotNull($code);
        self::assertNotNull($code->getUsedAt());

        // we want user to gain new role (ROLE_EMAIL_VERIFIED)
        $user = $this->getAuthUserByEmail('alice.doe@example.com');
        self::assertNotNull($user);
        self::assertSame(['ROLE_USER', 'ROLE_EMAIL_VERIFIED'], $user->getRoles());
    }

    public function testIfUserCanPostponeEmailVerification(): void
    {
        $client = self::createClient();

        /**
         * @see TestActorsFixture alice has not verified her email
         *
         * @var User $user
         */
        $user = $this->getAuthUserByEmail('alice.doe@example.com');
        $client->loginUser($user, Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/accounts/verify_email');
        self::assertResponseIsSuccessful();

        $client->clickLink('Pomiń weryfikację adresu email');
        self::assertSame('/dashboard', $client->getRequest()->getRequestUri());
    }

    public function testIfUnloggedUserCannotSeeTheEmailVerificationPage(): void
    {
        $client = self::createClient();
        $client->request('GET', '/dashboard/accounts/verify_email');
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }
}
