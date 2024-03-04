<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\DisableRoleAuthorizationCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DisableRoleAuthorizationHandler
{
    public function __construct(private ServiceStoreInterface $serviceStore) {}

    public function __invoke(DisableRoleAuthorizationCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);

        $service->disableRoleAuthorization();
        $this->serviceStore->save($service);
    }
}
