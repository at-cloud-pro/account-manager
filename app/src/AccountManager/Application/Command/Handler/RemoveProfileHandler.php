<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\RemoveProfileCommand;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Webmozart\Assert\Assert;

#[AsMessageHandler]
final class RemoveProfileHandler
{
    private ProfileRepository $profileRepository;

    public function __construct(ProfileRepository $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function __invoke(RemoveProfileCommand $command): void
    {
        $profile = $this->profileRepository->find($command->profileId);
        Assert::notNull($profile);

        $this->profileRepository->remove($profile, true);
    }
}
