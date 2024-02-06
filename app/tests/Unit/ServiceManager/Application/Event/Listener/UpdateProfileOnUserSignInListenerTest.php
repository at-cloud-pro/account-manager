<?php

declare(strict_types=1);

namespace App\Tests\Unit\ServiceManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserSignedInToServiceEvent;
use App\ServiceManager\Application\Command\UseProfileCommand;
use App\ServiceManager\Application\Event\Listener\UpdateProfileOnUserSignInListener;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

final class UpdateProfileOnUserSignInListenerTest extends TestCase
{
    public function testInvoke(): void
    {
        $messageBusMock = $this->createMock(MessageBusInterface::class);
        $messageBusMock
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(
                fn (UseProfileCommand $command) => $command->profileId->equals(Uuid::fromString('ffcef464-e736-4b3f-9f6e-6afc42b1684b'))
            ))
            ->willReturn(new Envelope(new \stdClass()))
        ;

        $sut = new UpdateProfileOnUserSignInListener($messageBusMock);

        $event = new UserSignedInToServiceEvent(
            Uuid::fromString('ffcef464-e736-4b3f-9f6e-6afc42b1684b'),
        );

        $sut($event);
    }
}
