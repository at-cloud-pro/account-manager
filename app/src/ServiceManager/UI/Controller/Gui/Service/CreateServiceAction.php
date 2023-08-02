<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\CreateService\CreateServiceCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateService\CreateServiceData;
use App\ServiceManager\UI\Form\CreateService\CreateServiceType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateServiceAction extends AbstractCommandBusAwareController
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
