<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\AssignRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\AssignRoleType;
use App\ServiceManager\UI\Form\Data\AssignRoleData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AssignRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/service/{service}/profile/{profile}/assign-role',
        name: 'app.service.assign-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_USER')]
    public function __invoke(Request $request, Service $service, Profile $profile): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $form = $this->createForm(AssignRoleType::class, null, [
            'service' => $service,
            'profile' => $profile,
        ]);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/roles/assign_role_form.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
                'profile' => $profile,
            ]);
        }

        /** @var AssignRoleData $data */
        $data = $form->getData();

        $command = new AssignRoleCommand($data->role->getId(), $profile->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.profiles', [
            'service' => $service->getId(),
            'profile' => $profile->getId(),
        ]);
    }
}
