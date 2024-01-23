<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service\Authorization\CriteriaBased\Wizard;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Domain\Authorization\Factory\AuthorizationContextBuilder;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\AuthorizationContextType;
use App\ServiceManager\UI\Form\Data\AuthorizationContextData;
use App\ServiceManager\UI\State\AuthorizationWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FillAuthorizationContextAction extends AbstractCommandBusAwareAction
{
    private AuthorizationWizardState $authorizationWizardState;
    private AuthorizationContextBuilder $authorizationContextBuilder;

    public function __construct(AuthorizationWizardState $authorizationWizardState, AuthorizationContextBuilder $authorizationContextBuilder)
    {
        $this->authorizationWizardState = $authorizationWizardState;
        $this->authorizationContextBuilder = $authorizationContextBuilder;
    }

    #[Route(
        '/{_locale}/service/{service}/authorization-wizard/fill-context',
        name: 'app.service.authorization-wizard-fill-context',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        if (!$this->authorizationWizardState->isTypeSet()) {
            return $this->redirectToRoute('app.service.start-authorization-wizard', [
                'service' => $service->getId(),
            ]);
        }

        $form = $this->createForm(AuthorizationContextType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/authorization/wizard/fill_authorization_context.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
                'type' => $this->authorizationWizardState->getType(),
            ]);
        }

        /** @var AuthorizationContextData $submittedFormData */
        $submittedFormData = $form->getData();

        $context = $this->authorizationContextBuilder
            ->addEmails($submittedFormData->emails)
            ->addEmailDomains($submittedFormData->emailDomains)
            ->getInstance()
        ;

        $this->authorizationWizardState->saveAuthorizationContext($context);

        return $this->redirectToRoute('app.service.authorization-wizard-submit', [
            'service' => $service->getId(),
        ]);
    }
}
