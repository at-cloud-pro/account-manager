<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\CriteriaBased\Wizard;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\ChooseServiceAuthorizationTypeType;
use App\ServiceManager\UI\Form\Data\ChooseServiceAuthorizationTypeData;
use App\ServiceManager\UI\State\AuthorizationWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChooseServiceAuthorizationTypeAction extends AbstractCommandBusAwareAction
{
    private AuthorizationWizardState $authorizationWizardState;

    public function __construct(AuthorizationWizardState $authorizationWizardState)
    {
        $this->authorizationWizardState = $authorizationWizardState;
    }

    #[Route(
        '/{_locale}/service/{service}/authorization-wizard/choose-authorization-type',
        name: 'app.service.start-authorization-wizard',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);
        $this->authorizationWizardState->init();

        $form = $this->createForm(ChooseServiceAuthorizationTypeType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/authorization/wizard/choose_authorization_type.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
            ]);
        }

        /** @var ChooseServiceAuthorizationTypeData $submittedFormData */
        $submittedFormData = $form->getData();
        $this->authorizationWizardState->saveAuthorizationType($submittedFormData->type);

        return $this->redirectToRoute('app.service.authorization-wizard-fill-context', [
            'service' => $service->getId(),
        ]);
    }
}
