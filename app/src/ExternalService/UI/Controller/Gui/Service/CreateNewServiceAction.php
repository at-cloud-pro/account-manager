<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\UI\Form\CreateNewService\CreateNewServiceData;
use App\ExternalService\UI\Form\CreateNewService\CreateNewServiceType;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class CreateNewServiceAction extends AbstractController
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/create_new_service', name: 'app.dashboard.service.create_new_service')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateNewServiceType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/services/create_new_service.html.twig', ['form' => $form]);
        }

        /** @var CreateNewServiceData $formData */
        $formData = $form->getData();

        $service = new ExternalService(
            Uuid::v4(),
            $formData->friendlyName,
            $formData->canonicalName
        );
        $this->externalServiceStore->save($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_services_list');
    }
}
