<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceEnvironmentRepository;
use App\ServiceManager\UI\Form\EditEnvironment\EditEnvironmentData;
use App\ServiceManager\UI\Form\EditEnvironment\EditEnvironmentType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class EditEnvironmentAction extends AbstractController
{
    private ServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[Route(
        '{_locale}/service/{service}/environment/{environment}/edit',
        name: 'app.service.edit-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service, ServiceEnvironment $environment): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $initialData = new EditEnvironmentData($environment, $service);
        $form = $this->createForm(EditEnvironmentType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/edit_environment.html.twig', [
                'service' => $service,
                'environment' => $environment,
                'form' => $form->createView(),
            ]);
        }

        /** @var EditEnvironmentData $formData */
        $formData = $form->getData();

        $environment->setName($formData->name);
        $environment->setHost($formData->host);
        $environment->setUrl($formData->url);
        $environment->updateType($formData->type);

        $this->serviceEnvironmentRepository->add($environment, true);

        return $this->redirectToRoute('app.service.show-environment', [
            'service' => $service->getId(),
            'environment' => $environment->getId(),
        ]);
    }
}
