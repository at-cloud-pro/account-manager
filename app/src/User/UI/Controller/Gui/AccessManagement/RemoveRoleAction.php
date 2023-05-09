<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\AccessManagement;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\RemoveRole\RemoveRoleCommand;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use App\User\UI\Request\RequestRoleMapper;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveRoleAction extends AbstractCommandBusAwareController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        '/{_locale}/account/{userId}/remove-role/{roleName}',
        name: 'app.account.remove-role',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Uuid $userId, string $roleName): Response
    {
        $mappedRole = RequestRoleMapper::toEnum($roleName);

        if (!$this->userRepository->exists($userId)) {
            return $this->redirectToRoute('app.account.view');
        }

        $removeRoleCommand = new RemoveRoleCommand($userId, $mappedRole);
        $this->do($removeRoleCommand);

        return $this->redirectToRoute('app.account.view_foreign_account', ['userId' => $userId]);
    }
}
