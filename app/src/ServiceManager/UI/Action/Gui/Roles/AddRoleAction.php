<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\AddRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateRoleType;
use App\ServiceManager\UI\Form\Data\CreateRoleData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AddRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/{service}/settings/roles/new',
        name: 'app.service.add-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $emptyFormData = new CreateRoleData($service);

        $form = $this->createForm(CreateRoleType::class, $emptyFormData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/roles/add_role_form.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var CreateRoleData $formData */
        $formData = $form->getData();

        $command = new AddRoleCommand(
            $service->getId(),
            $formData->friendlyName,
            $formData->apiValue,
            $formData->description
        );
        $this->do($command);

        return $this->redirectToRoute('app.service.roles-settings', ['service' => $service->getId()]);
    }
}
