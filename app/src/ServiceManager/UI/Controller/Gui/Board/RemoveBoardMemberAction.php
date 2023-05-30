<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Board;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class RemoveBoardMemberAction extends AbstractCommandBusAwareController
{
    #[Route(
        '/{_locale}/service/{service}/board/{boardMember}/remove',
        name: 'app.service.remove-board-member',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, ServiceBoard $boardMember): Response
    {
        $service = $boardMember->getService();
        $this->denyAccessUnlessGranted('change_owner', $service);

        $command = new RemoveBoardMemberCommand($boardMember->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.manager-settings', ['serviceId' => $service->getId()]);
    }
}
