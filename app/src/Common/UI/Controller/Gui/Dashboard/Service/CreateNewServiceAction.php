<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Service;

use App\Common\Infrastructure\Doctrine\Entity\ExternalService;
use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\Common\UI\Form\CreateNewService\CreateNewServiceData;
use App\Common\UI\Form\CreateNewService\CreateNewServiceType;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class CreateNewServiceAction extends AbstractController
{
    private ExternalServiceRepository $serviceRepository;

    public function __construct(ExternalServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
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

        $service = new ExternalService($formData->friendlyName, $formData->canonicalName);
        $this->serviceRepository->add($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_services_list');
    }
}
