<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Settings\Privileges;

use App\AccountManager\Application\Command\RemoveRole\RemoveRoleCommand;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Request\RequestRoleMapper;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RemoveRoleAction extends AbstractCommandBusAwareController
{
    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        '/{_locale}/account/{account}/remove-role/{roleName}',
        name: 'app.account.remove-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(User $account, string $roleName): Response
    {
        $mappedRole = RequestRoleMapper::toEnum($roleName);

        $removeRoleCommand = new RemoveRoleCommand($account->getId(), $mappedRole);
        $this->do($removeRoleCommand);

        return $this->redirectToRoute('app.account.privileges-settings', ['account' => $account->getId()]);
    }
}
