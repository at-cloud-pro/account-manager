<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\CreateEnvironment\CreateEnvironmentCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentData;
use App\ServiceManager\UI\Form\CreateEnvironment\CreateEnvironmentType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateEnvironmentAction extends AbstractCommandBusAwareController
{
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
        $newEnvironmentId = Uuid::v4();

        $command = new CreateEnvironmentCommand(
            $service->getId(),
            $newEnvironmentId,
            $formData->host,
            $formData->url,
            $formData->name,
            $formData->type
        );
        $this->do($command);

        return $this->redirectToRoute('app.service.show-environment', [
            'service' => $service->getId(),
            'environment' => $newEnvironmentId,
        ]);
    }
}
