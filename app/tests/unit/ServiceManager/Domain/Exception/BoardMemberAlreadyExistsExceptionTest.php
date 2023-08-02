<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Domain\Exception;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Exception\BoardMemberAlreadyExistsException;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Domain\Exception\BoardMemberAlreadyExistsException
 */
final class BoardMemberAlreadyExistsExceptionTest extends TestCase
{
    public function testProperMessageCreation(): void
    {
        $service = $this->createStub(Service::class);
        $service
            ->method('getId')
            ->willReturn(Uuid::fromString('c9d6d48a-3873-4c25-8f78-d3b1ada9068a'))
        ;
        $user = $this->createStub(User::class);
        $user
            ->method('getEmail')
            ->willReturn('test@example.com')
        ;

        $exception = new BoardMemberAlreadyExistsException($service, $user);
        $this->assertSame('Board member already exists for this service. (userEmail: test@example.com, serviceId: c9d6d48a-3873-4c25-8f78-d3b1ada9068a)', $exception->getMessage());
    }
}
