<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\EnableRoleAuthorizationCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnableRoleAuthorizationHandler
{
    public function __construct(private ServiceStoreInterface $serviceStore) {}

    public function __invoke(EnableRoleAuthorizationCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);

        $service->enableRoleAuthorization();
        $this->serviceStore->save($service);
    }
}
