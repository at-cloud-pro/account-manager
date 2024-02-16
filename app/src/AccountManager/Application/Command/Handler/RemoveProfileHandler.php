<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\RemoveProfileCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RemoveProfileHandler
{
    public function __construct(private ProfileStoreInterface $profileStore) {}

    public function __invoke(RemoveProfileCommand $command): void
    {
        $profile = $this->profileStore->get($command->profileId);
        $this->profileStore->remove($profile, true);
    }
}
