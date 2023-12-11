<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\UpdateServiceMetadataCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\Data\UpdateServiceMetadataData;
use App\ServiceManager\UI\Form\UpdateServiceMetadataType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class UpdateServiceMetadataAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/{service}/update-metadata',
        name: 'app.service.update-service-metadata',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service, Request $request): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $initialFormData = UpdateServiceMetadataData::fromService($service);

        $form = $this->createForm(UpdateServiceMetadataType::class, $initialFormData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/update_service_metadata.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
            ]);
        }

        /** @var UpdateServiceMetadataData $formData */
        $formData = $form->getData();

        $updateServiceMetadataCommand = new UpdateServiceMetadataCommand(
            $service->getId(),
            $formData->description,
            $formData->tags,
            $formData->url
        );
        $this->do($updateServiceMetadataCommand);

        return $this->redirectToRoute('app.service.view', ['service' => $service->getId()]);
    }
}
