<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\CreateServiceCommand;
use App\ServiceManager\Application\Command\UpdateServiceMetadataCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateServiceType;
use App\ServiceManager\UI\Form\Data\CreateServiceData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateServiceAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/create',
        name: 'app.service.create',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        $this->denyAccessUnlessGranted('create', Service::class);

        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $form = $this->createForm(CreateServiceType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/create_service.html.twig', ['form' => $form->createView()]);
        }

        /** @var CreateServiceData $formData */
        $formData = $form->getData();

        $newServiceId = Uuid::v4();
        $createServiceCommand = new CreateServiceCommand(
            $newServiceId,
            $formData->canonicalName,
            $formData->friendlyName,
            $currentUser->getId()
        );
        $this->do($createServiceCommand);

        $updateServiceMetadataCommand = new UpdateServiceMetadataCommand(
            $newServiceId,
            $formData->description,
            $formData->tags,
            $formData->url
        );
        $this->do($updateServiceMetadataCommand);

        return $this->redirectToRoute('app.service.list');
    }
}
