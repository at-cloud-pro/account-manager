<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\AccountManager\Domain\UserRole;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\DisableService\DisableServiceCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DisableServiceAction extends AbstractCommandBusAwareController
{
    #[Route(
        '/{_locale}/service/{service}/disable',
        name: 'app.service.disable',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(Service $service): RedirectResponse
    {
        $this->denyAccessUnlessGranted('view', $service);

        $command = new DisableServiceCommand($service->getId());
        $this->do($command);

        return $this->redirectToRoute(
            'app.service.settings',
            ['service' => $service->getId()]
        );
    }
}
