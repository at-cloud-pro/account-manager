<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\ServiceManager\Application\Command\CreateProfileCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class CreateProfileHandler
{
    public function __construct(
        private ProfileStoreInterface $profileStore,
        private ServiceStoreInterface $serviceStore,
        private UserStoreInterface $userStore
    ) {}

    public function __invoke(CreateProfileCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);
        $user = $this->userStore->get($command->userId);

        $identifierValue = 'id' === $command->identifierType ? Uuid::v4()->toRfc4122() : $user->getEmail()->toString();

        $profile = new Profile(
            $command->profileId,
            $user,
            $service,
            $command->identifierType,
            $identifierValue,
            new \DateTimeImmutable()
        );

        $defaultRoles = $service->getDefaultRoles();

        foreach ($defaultRoles as $role) {
            $profile->assignRole($role);
        }

        $this->profileStore->add($profile);
    }
}
