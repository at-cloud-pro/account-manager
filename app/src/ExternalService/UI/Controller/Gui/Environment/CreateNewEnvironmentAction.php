<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Environment;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\ExternalService\UI\Form\CreateNewEnvironment\CreateNewEnvironmentData;
use App\ExternalService\UI\Form\CreateNewEnvironment\CreateNewEnvironmentType;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class CreateNewEnvironmentAction extends AbstractController
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}/create_environment', name: 'app.dashboard.service.create_new_environment')]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        // in case request is outdated and for example someone removed service right before
        if (!$service instanceof ExternalService) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        $initialData = new CreateNewEnvironmentData($service);

        $form = $this->createForm(CreateNewEnvironmentType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/services/create_new_environment.html.twig', [
                'service' => $service,
                'form' => $form,
            ]);
        }

        /** @var CreateNewEnvironmentData $formData */
        $formData = $form->getData();

        $environment = new ExternalServiceEnvironment(
            Uuid::v4(),
            $formData->host,
            $formData->url,
            $formData->name
        );

        $service->addEnvironment($environment);
        $this->externalServiceStore->save($service, true);

        return $this->redirectToRoute('app.service.details', ['serviceId' => $serviceId]);
    }
}
