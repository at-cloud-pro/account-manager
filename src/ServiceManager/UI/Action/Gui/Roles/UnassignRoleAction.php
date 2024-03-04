<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\UnassignRoleCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class UnassignRoleAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/service/{service}/profile/{profile}/unassign-role/{role}',
        name: 'app.service.unassign-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_USER')]
    public function __invoke(Service $service, ServiceRole $role, Profile $profile): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $command = new UnassignRoleCommand($profile->getId(), $role->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.profiles', [
            'service' => $service->getId(),
            'profile' => $profile->getId(),
        ]);
    }
}
