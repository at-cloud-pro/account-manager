<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Settings\Privileges;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\RemoveRole\RemoveRoleCommand;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\UI\Request\RequestRoleMapper;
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
