<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command;

use App\AccountManager\Application\Command\RevokeTwoFactorAuthorizationTokenCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RevokeTwoFactorAuthorizationTokenCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new RevokeTwoFactorAuthorizationTokenCommand(
            Uuid::fromString('6ba52211-dddc-4921-907e-36bfe9158e84')
        );

        $this->assertEquals(
            Uuid::fromString('6ba52211-dddc-4921-907e-36bfe9158e84'),
            $sut->userId
        );
    }
}
