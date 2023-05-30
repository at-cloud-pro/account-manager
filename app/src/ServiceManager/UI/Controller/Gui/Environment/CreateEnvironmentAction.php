<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentData;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentType;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class CreateEnvironmentAction extends AbstractController
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route(
        '{_locale}/service/{serviceId}/environment/create',
        name: 'app.service.create-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);
        $this->denyAccessUnlessGranted('view', $service);

        // in case request is outdated and for example someone removed service right before
        if (!$service instanceof Service) {
            return $this->redirectToRoute('app.service.list');
        }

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
            $formData->name
        );

        $service->addEnvironment($environment);
        $this->externalServiceStore->save($service, true);

        return $this->redirectToRoute('app.service.view', ['serviceId' => $serviceId]);
    }
}
