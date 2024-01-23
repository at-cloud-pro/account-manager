<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\CriteriaBased\Wizard;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\State\AuthorizationWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AbandonWizardAction extends AbstractCommandBusAwareAction
{
    private AuthorizationWizardState $authorizationWizardState;

    public function __construct(AuthorizationWizardState $authorizationWizardState)
    {
        $this->authorizationWizardState = $authorizationWizardState;
    }

    #[Route(
        '/{_locale}/service/{service}/authorization-wizard/abandon',
        name: 'app.service.abandon-authorization-wizard',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);
        $this->authorizationWizardState->clear();

        return $this->redirectToRoute('app.service.authorization', [
            'service' => $service->getId(),
        ]);
    }
}
