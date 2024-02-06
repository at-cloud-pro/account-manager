<?php

declare(strict_types=1);

namespace App\Tests\Unit\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\Handler\UseProfileHandler;
use App\ServiceManager\Application\Command\UseProfileCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UseProfileHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $profileMock = $this->createMock(Profile::class);
        $profileMock
            ->expects($this->once())
            ->method('use')
            ->with($this->equalTo(new \DateTimeImmutable('2021-01-01 00:00:00')))
        ;

        $profileRepositoryMock = $this->createMock(ProfileRepository::class);
        $profileRepositoryMock
            ->expects($this->once())
            ->method('find')
            ->willReturn($profileMock)
        ;
        $profileRepositoryMock
            ->expects($this->once())
            ->method('add')
            ->with($profileMock)
        ;

        $sut = new UseProfileHandler($profileRepositoryMock);

        $command = new UseProfileCommand(
            Uuid::fromString('15bf7927-5807-4ae5-b9fb-81a0fcf73d26'),
            new \DateTimeImmutable('2021-01-01 00:00:00')
        );

        $sut($command);
    }
}
