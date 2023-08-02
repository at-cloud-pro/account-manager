<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Removal;

use App\AccountManager\Application\Command\RemoveMarkedUser\RemoveMarkedUserCommand;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveMarkedUserAction extends AbstractCommandBusAwareController
{
    #[Route(
        '{_locale}/account/remove-marked/{userId}',
        name: 'app.account.remove-marked',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Uuid $userId): Response
    {
        $command = new RemoveMarkedUserCommand($userId);
        $this->do($command);

        return $this->redirectToRoute('app.account.list');
    }
}
