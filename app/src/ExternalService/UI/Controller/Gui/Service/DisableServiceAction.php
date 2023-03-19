<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ExternalService\Application\Command\DisableExternalService\DisableExternalServiceCommand;
use App\User\Domain\UserRole;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class DisableServiceAction extends AbstractCommandBusAwareController
{
    #[Route('/dashboard/services/{externalServiceId}/disable', name: 'app.service.disable')]
    #[IsGranted(UserRole::ROLE_ADMIN)]
    public function __invoke(Uuid $externalServiceId): RedirectResponse
    {
        $command = new DisableExternalServiceCommand($externalServiceId);
        $this->do($command);

        return $this->redirectToRoute(
            'app.service.details',
            ['serviceId' => $externalServiceId]
        );
    }
}
