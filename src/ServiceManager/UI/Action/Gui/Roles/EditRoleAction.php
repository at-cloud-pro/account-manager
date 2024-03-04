<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use App\ServiceManager\Application\Command\EditRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use App\ServiceManager\UI\Form\Data\CreateRoleData;
use App\ServiceManager\UI\Form\Data\EditRoleData;
use App\ServiceManager\UI\Form\EditRoleType;
use App\ServiceManager\UI\Session\FlashMessages;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EditRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/{service}/settings/roles/{role}/edit',
        name: 'app.service.edit-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service, ServiceRole $role): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $emptyFormData = new EditRoleData($role);

        $form = $this->createForm(EditRoleType::class, $emptyFormData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/roles/edit_role_form.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var CreateRoleData $formData */
        $formData = $form->getData();

        $command = new EditRoleCommand(
            $role->getId(),
            $formData->friendlyName,
            $formData->apiValue,
            $formData->description
        );

        $this->do($command);
        $this->addFlash(FlashTypes::SUCCESS, FlashMessages::SERVICE_ROLE_EDITED);

        return $this->redirectToRoute('app.service.roles-settings', ['service' => $service->getId()]);
    }
}
