<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ExternalService\Application\Command\CreateService\CreateServiceCommand;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\UI\Form\CreateNewService\CreateServiceData;
use App\ExternalService\UI\Form\CreateNewService\CreateServiceType;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateServiceAction extends AbstractCommandBusAwareController
{
    #[Route('/service/create', name: 'app.service.create')]
    public function __invoke(Request $request): Response
    {
        $this->denyAccessUnlessGranted('create', ExternalService::class);

        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $form = $this->createForm(CreateServiceType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('domain/service/forms/create_service.html.twig', ['form' => $form->createView()]);
        }

        /** @var CreateServiceData $formData */
        $formData = $form->getData();

        $createServiceCommand = new CreateServiceCommand(
            Uuid::v4(),
            $formData->canonicalName,
            $formData->friendlyName,
            $currentUser->getId()
        );
        $this->do($createServiceCommand);

        return $this->redirectToRoute('app.service.list');
    }
}
