<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\ChangeServiceAuthorizationStrategyCommand;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Factory\AuthorizationStrategyFactory;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ChangeServiceAuthorizationStrategyHandler
{
    private ServiceStoreInterface $serviceStore;

    public function __construct(ServiceStoreInterface $serviceStore)
    {
        $this->serviceStore = $serviceStore;
    }

    public function __invoke(ChangeServiceAuthorizationStrategyCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);

        $context = new AuthorizationContext();
        $strategy = AuthorizationStrategyFactory::createFromTypeAndContext($command->type, $context);

        $service->setAuthorizationStrategy($strategy);
        $this->serviceStore->save($service);
    }
}
