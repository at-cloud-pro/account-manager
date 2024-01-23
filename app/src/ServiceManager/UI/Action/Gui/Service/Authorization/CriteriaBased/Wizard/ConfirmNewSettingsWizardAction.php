<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\CriteriaBased\Wizard;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\ChangeServiceAuthorizationStrategyCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\State\AuthorizationWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConfirmNewSettingsWizardAction extends AbstractCommandBusAwareAction
{
    private AuthorizationWizardState $authorizationWizardState;

    public function __construct(AuthorizationWizardState $authorizationWizardState)
    {
        $this->authorizationWizardState = $authorizationWizardState;
    }

    #[Route(
        '/{_locale}/service/{service}/authorization-wizard/confirm-new-settings',
        name: 'app.service.authorization-wizard-confirm-new-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $type = $this->authorizationWizardState->getType();
        $context = $this->authorizationWizardState->getContext();

        if (!$type || !$context) {
            return $this->redirectToRoute('app.service.start-authorization-wizard', [
                'service' => $service->getId(),
            ]);
        }

        $command = new ChangeServiceAuthorizationStrategyCommand(
            $service->getId(),
            $type,
            $context
        );

        $this->do($command);
        $this->authorizationWizardState->clear();

        return $this->redirectToRoute('app.service.authorization', [
            'service' => $service->getId(),
        ]);
    }
}
