<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command;

use App\AccountManager\Application\Command\ConfirmTwoFactorAuthorizationSetupCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ConfirmTwoFactorAuthorizationSetupCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new ConfirmTwoFactorAuthorizationSetupCommand(
            Uuid::fromString('3c842a5b-9779-4418-8f28-c2d2eab14d4b')
        );

        $this->assertEquals(
            Uuid::fromString('3c842a5b-9779-4418-8f28-c2d2eab14d4b'),
            $sut->userId
        );
    }
}
