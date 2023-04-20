<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ExternalService\Application\Command\CreateService\CreateServiceCommand;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\UI\Form\CreateNewService\CreateNewServiceData;
use App\ExternalService\UI\Form\CreateNewService\CreateNewServiceType;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class CreateServiceAction extends AbstractCommandBusAwareController
{
    #[Route('/service/create', name: 'app.service.create')]
    public function __invoke(Request $request): Response
    {
        $this->denyAccessUnlessGranted('create', ExternalService::class);

        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $form = $this->createForm(CreateNewServiceType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('domain/dashboard/services/create_new_service.html.twig', ['form' => $form->createView()]);
        }

        /** @var CreateNewServiceData $formData */
        $formData = $form->getData();

        $createServiceCommand = new CreateServiceCommand(
            Uuid::v4(),
            $formData->friendlyName,
            $formData->canonicalName,
            $currentUser->getId()
        );
        $this->do($createServiceCommand);

        return $this->redirectToRoute('app.service.list');
    }
}
