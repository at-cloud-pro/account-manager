<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Profile;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\User\Application\Command\RemoveProfile\RemoveProfileCommand;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RemoveProfileAction extends AbstractCommandBusAwareController
{
    #[Route(
        '{_locale}/account/{account}/profile/{profile}/remove',
        name: 'app.account.remove-profile',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account, Profile $profile): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        $command = new RemoveProfileCommand($profile->getId());
        $this->do($command);

        return $this->redirectToRoute('app.account.profiles', ['account' => $account->getId()]);
    }
}
