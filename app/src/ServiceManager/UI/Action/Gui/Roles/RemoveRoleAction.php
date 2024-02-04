<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use App\ServiceManager\Application\Command\RemoveRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use App\ServiceManager\UI\Session\FlashMessages;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RemoveRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/{service}/settings/roles/{role}/remove',
        name: 'app.service.remove-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service, ServiceRole $role): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $command = new RemoveRoleCommand($role->getId());

        $this->do($command);
        $this->addFlash(FlashTypes::SUCCESS, FlashMessages::SERVICE_ROLE_REMOVED);

        return $this->redirectToRoute('app.service.roles-settings', ['service' => $service->getId()]);
    }
}
