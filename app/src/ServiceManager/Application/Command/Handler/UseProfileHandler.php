<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\UseProfileCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class UseProfileHandler
{
    public function __construct(private ProfileRepository $profileRepository) {}

    public function __invoke(UseProfileCommand $command): void
    {
        /** @var Profile $profile */
        $profile = $this->profileRepository->find($command->profileId);
        $profile->use($command->usedAt);

        $this->profileRepository->add($profile);
    }
}
