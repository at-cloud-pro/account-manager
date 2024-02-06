<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ChangePasswordCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new ChangePasswordCommand(
            Uuid::fromString('86670e12-e00b-4a4c-b744-c08a394bb974'),
            'my-brand-new-password'
        );

        self::assertEquals(Uuid::fromString('86670e12-e00b-4a4c-b744-c08a394bb974'), $sut->userId);
        self::assertSame('my-brand-new-password', $sut->newPassword);
    }
}
