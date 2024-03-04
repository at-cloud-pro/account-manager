<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\UseProfileCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class UseProfileHandler
{
    public function __construct(private ProfileStoreInterface $profileStore) {}

    public function __invoke(UseProfileCommand $command): void
    {
        $profile = $this->profileStore->get($command->profileId);
        $profile->use($command->usedAt);

        $this->profileStore->add($profile);
    }
}
