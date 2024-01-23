<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\RoleBased;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\DisableRoleAuthorizationCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

final class DisableRolesAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/service/{service}/disable-roles',
        name: 'app.service.disable-roles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): RedirectResponse
    {
        $this->denyAccessUnlessGranted('change_owner', $service);

        $command = new DisableRoleAuthorizationCommand($service->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.authorization', ['service' => $service->getId()]);
    }
}
