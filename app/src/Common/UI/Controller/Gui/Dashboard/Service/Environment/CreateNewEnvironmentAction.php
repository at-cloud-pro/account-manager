<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Service\Environment;

use App\Common\Infrastructure\Doctrine\Entity\ExternalService;
use App\Common\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\Common\UI\Form\CreateNewEnvironment\CreateNewEnvironmentData;
use App\Common\UI\Form\CreateNewEnvironment\CreateNewEnvironmentType;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateNewEnvironmentAction extends AbstractController
{
    private ExternalServiceRepository $serviceRepository;

    public function __construct(ExternalServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}/create_environment', name: 'app.dashboard.service.create_new_environment')]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->serviceRepository->find($serviceId);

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
            $formData->host,
            $formData->url,
            $formData->name
        );

        $service->addEnvironment($environment);
        $this->serviceRepository->add($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_service_details', ['serviceId' => $serviceId]);
    }
}
