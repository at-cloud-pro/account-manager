<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Event\Listener;

use App\AccountManager\Application\Event\UserSignedInToServiceEvent;
use App\ServiceManager\Application\Command\UseProfileCommand;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsEventListener(event: UserSignedInToServiceEvent::class)]
final readonly class UpdateProfileOnUserSignInListener
{
    public function __construct(private MessageBusInterface $messageBus) {}

    public function __invoke(UserSignedInToServiceEvent $event): void
    {
        $command = new UseProfileCommand($event->profileId, $event->occurredOn);
        $this->messageBus->dispatch($command);
    }
}
