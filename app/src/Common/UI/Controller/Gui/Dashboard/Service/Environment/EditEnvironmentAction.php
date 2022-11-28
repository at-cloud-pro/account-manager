<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Service\Environment;

use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceEnvironmentRepository;
use App\Common\UI\Form\EditEnvironment\EditEnvironmentData;
use App\Common\UI\Form\EditEnvironment\EditEnvironmentType;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class EditEnvironmentAction extends AbstractController
{
    private ExternalServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ExternalServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        path: '/dashboard/services/{serviceId}/environment/{environmentId}/edit',
        name: 'app.dashboard.services.edit_environment'
    )]
    public function __invoke(Request $request, Uuid $serviceId, Uuid $environmentId): Response
    {
        $environment = $this->serviceEnvironmentRepository->find($environmentId);
        $service = $environment?->getExternalService();

        if (null === $environment || null === $service) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        $initialData = new EditEnvironmentData($environment, $service);
        $form = $this->createForm(EditEnvironmentType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/services/edit_environment.html.twig', [
                'service' => $service,
                'form' => $form,
            ]);
        }

        /** @var EditEnvironmentData $formData */
        $formData = $form->getData();

        $environment->setName($formData->name);
        $environment->setHost($formData->host);
        $environment->setUrl($formData->url);

        $this->serviceEnvironmentRepository->add($environment, true);

        return $this->redirectToRoute('app.dashboard.service.show_service_details', ['serviceId' => $serviceId]);
    }
}
