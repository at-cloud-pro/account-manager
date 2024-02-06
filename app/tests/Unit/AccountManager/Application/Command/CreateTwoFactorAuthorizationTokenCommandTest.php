<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command;

use App\AccountManager\Application\Command\CreateTwoFactorAuthorizationTokenCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CreateTwoFactorAuthorizationTokenCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new CreateTwoFactorAuthorizationTokenCommand(
            Uuid::fromString('5e8906f7-bcfb-4b76-88c9-28677f898f89')
        );

        $this->assertEquals(
            Uuid::fromString('5e8906f7-bcfb-4b76-88c9-28677f898f89'),
            $sut->userId
        );
    }
}
