<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Removal;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\RemoveMarkedUser\RemoveMarkedUserCommand;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveMarkedUserAction extends AbstractCommandBusAwareController
{
    #[Route('account/remove-marked/{userId}', name: 'app.account.remove-marked')]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Uuid $userId): Response
    {
        $command = new RemoveMarkedUserCommand($userId);
        $this->do($command);

        return $this->redirectToRoute('app.account.list');
    }
}
