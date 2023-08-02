<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Removal;

use App\AccountManager\Application\Command\UnmarkUser\UnmarkUserCommand;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class UnmarkUserAction extends AbstractCommandBusAwareController
{
    #[Route(
        '{_locale}/account/unmark/{userId}',
        name: 'app.account.unmark',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Uuid $userId): Response
    {
        $command = new UnmarkUserCommand($userId);
        $this->do($command);

        return $this->redirectToRoute('app.account.list');
    }
}
