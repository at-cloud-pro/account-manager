<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\MarkAccountForRemoval\MarkAccountForRemovalCommand;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class MarkAccountForRemovalAction extends AbstractCommandBusAwareController
{
    #[Route('dashboard/account/mark-for-removal', name: 'app.account.mark_for_removal')]
    #[IsGranted('ROLE_USER')]
    public function __invoke(): Response
    {
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $currentUser */
        $currentUser = $this->getUser();

        $command = MarkAccountForRemovalCommand::fromUser($currentUser);
        $this->do($command);

        return $this->redirectToRoute('app.dashboard.show_my_account');
    }
}
