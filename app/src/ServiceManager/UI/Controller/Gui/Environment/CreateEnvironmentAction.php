<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentData;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateEnvironmentAction extends AbstractController
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route(
        '{_locale}/service/{service}/environment/create',
        name: 'app.service.create-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $initialData = new CreateEnvironmentData($service);

        $form = $this->createForm(CreateEnvironmentType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/create_environment.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var CreateEnvironmentData $formData */
        $formData = $form->getData();

        $environment = new ServiceEnvironment(
            Uuid::v4(),
            $formData->host,
            $formData->url,
            $formData->name,
            $formData->type
        );

        $service->addEnvironment($environment);
        $this->externalServiceStore->save($service, true);

        return $this->redirectToRoute('app.service.view', ['service' => $service->getId()]);
    }
}
