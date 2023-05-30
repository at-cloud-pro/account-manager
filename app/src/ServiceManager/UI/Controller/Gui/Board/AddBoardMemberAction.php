<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Board;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\AddBoardMember\AddBoardMemberData;
use App\ServiceManager\UI\Form\AddBoardMember\AddBoardMemberType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AddBoardMemberAction extends AbstractCommandBusAwareController
{
    #[Route(
        '/{_locale}/service/{service}/board/add-member',
        name: 'app.service.add-board-member',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('change_owner', $service);

        $form = $this->createForm(AddBoardMemberType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/add_board_member.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
            ]);
        }

        /** @var AddBoardMemberData $formData */
        $formData = $form->getData();

        $command = new AddBoardMemberCommand($formData->email, $service->getId());
        $this->do($command);

        return $this->redirectToRoute('app.service.manager-settings', ['serviceId' => $service->getId()]);
    }
}
