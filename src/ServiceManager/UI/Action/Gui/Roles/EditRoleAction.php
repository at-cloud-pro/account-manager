<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use App\ServiceManager\Application\Command\AssignRoleCommand;
use App\ServiceManager\Application\Command\EditRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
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

        $form = $this->createForm(EditRoleType::class, new EditRoleData($role));
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/roles/edit_role_form.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var EditRoleData $formData */
        $formData = $form->getData();

        $command = new EditRoleCommand(
            $role->getId(),
            $formData->friendlyName,
            $formData->apiValue,
            $formData->description,
            $formData->isDefault
        );

        $this->do($command);
        $flashMessage = FlashMessages::SERVICE_ROLE_EDITED;

        if ($formData->assignRoleToExistingProfiles) {
            foreach ($service->getProfiles() as $profile) {
                $command = new AssignRoleCommand($role->getId(), $profile->getId());
                $this->do($command);
            }

            $flashMessage = FlashMessages::SERVICE_ROLE_EDITED_AND_ADDED_TO_PROFILES;
        }

        $this->addFlash(FlashTypes::SUCCESS, $flashMessage);

        return $this->redirectToRoute('app.service.roles-settings', ['service' => $service->getId()]);
    }
}
