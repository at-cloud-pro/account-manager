<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\EnableService\EnableServiceCommand;
use App\User\Domain\UserRole;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class EnableServiceAction extends AbstractCommandBusAwareController
{
    #[Route('/service/{externalServiceId}/enable', name: 'app.service.enable')]
    #[IsGranted(UserRole::ROLE_ADMIN)]
    public function __invoke(Uuid $externalServiceId): RedirectResponse
    {
        $command = new EnableServiceCommand($externalServiceId);
        $this->do($command);

        return $this->redirectToRoute(
            'app.service.settings',
            ['serviceId' => $externalServiceId]
        );
    }
}
