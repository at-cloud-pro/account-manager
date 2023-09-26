<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Authorization\Wizard;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\State\AuthorizationWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class SubmitWizardAction extends AbstractCommandBusAwareAction
{
    private AuthorizationWizardState $authorizationWizardState;

    public function __construct(AuthorizationWizardState $authorizationWizardState)
    {
        $this->authorizationWizardState = $authorizationWizardState;
    }

    #[Route(
        '/{_locale}/service/{service}/authorization-wizard/submit',
        name: 'app.service.authorization-wizard-submit',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        dump($this->authorizationWizardState->getType(), $this->authorizationWizardState->getContext());

        return $this->redirectToRoute('app.service.authorization-wizard-fill-context', [
            'service' => $service->getId(),
            'type' => $this->authorizationWizardState->getType(),
            'context' => $this->authorizationWizardState->getContext(),
        ]);
    }
}
