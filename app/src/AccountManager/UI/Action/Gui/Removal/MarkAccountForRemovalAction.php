<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Removal;

use App\AccountManager\Application\Command\MarkAccountForRemovalCommand;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MarkAccountForRemovalAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '{_locale}/account/me/mark-for-removal',
        name: 'app.account.mark_for_removal',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_USER')]
    public function __invoke(): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $command = MarkAccountForRemovalCommand::fromUser($currentUser);
        $this->do($command);

        return $this->redirectToRoute('app.account.view');
    }
}
