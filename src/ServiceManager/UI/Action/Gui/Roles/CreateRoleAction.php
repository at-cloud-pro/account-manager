<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\Common\UI\Session\FlashTypes;
use App\ServiceManager\Application\Command\AssignRoleCommand;
use App\ServiceManager\Application\Command\CreateRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateRoleType;
use App\ServiceManager\UI\Form\Data\CreateRoleData;
use App\ServiceManager\UI\Session\FlashMessages;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

final class CreateRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/service/{service}/settings/roles/new',
        name: 'app.service.assign-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $emptyFormData = new CreateRoleData($service);

        $form = $this->createForm(CreateRoleType::class, $emptyFormData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/roles/create_role_form.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var CreateRoleData $formData */
        $formData = $form->getData();

        $newRoleId = Uuid::v4();
        $command = new CreateRoleCommand(
            $newRoleId,
            $service->getId(),
            $formData->friendlyName,
            $formData->apiValue,
            $formData->description,
            $formData->isDefault
        );

        $this->do($command);
        $flashMessage = FlashMessages::SERVICE_ROLE_CREATED;

        if ($formData->assignRoleToExistingProfiles) {
            foreach ($service->getProfiles() as $profile) {
                $command = new AssignRoleCommand($newRoleId, $profile->getId());
                $this->do($command);
            }

            $flashMessage = FlashMessages::SERVICE_ROLE_CREATED_AND_ADDED_TO_PROFILES;
        }

        $this->addFlash(FlashTypes::SUCCESS, $flashMessage);

        return $this->redirectToRoute('app.service.roles-settings', ['service' => $service->getId()]);
    }
}
