<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\RoleBased;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\EnableRoleAuthorizationCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

final class EnableRolesAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/service/{service}/enable-roles',
        name: 'app.service.enable-roles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): RedirectResponse
    {
        $this->denyAccessUnlessGranted('change_owner', $service);

        $command = new EnableRoleAuthorizationCommand($service->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.authorization', ['service' => $service->getId()]);
    }
}
