<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\AccessManagement;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\AddRole\AddRoleCommand;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use App\User\UI\Controller\Gui\Request\RequestRoleMapper;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class AddRoleAction extends AbstractCommandBusAwareController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/account/{userId}/add-role/{roleName}', name: 'app.account.add-role')]
    public function __invoke(Uuid $userId, string $roleName): Response
    {
        $mappedRole = RequestRoleMapper::toEnum($roleName);

        if (!$this->userRepository->exists($userId)) {
            return $this->redirectToRoute('app.account.view_my_account');
        }

        $addRoleCommand = new AddRoleCommand($userId, $mappedRole);
        $this->do($addRoleCommand);

        return $this->redirectToRoute('app.account.view_foreign_account', ['userId' => $userId]);
    }
}
