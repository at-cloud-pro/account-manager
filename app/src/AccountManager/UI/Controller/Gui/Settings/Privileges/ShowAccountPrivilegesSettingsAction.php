<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Settings\Privileges;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ShowAccountPrivilegesSettingsAction extends AbstractController
{
    #[Route(
        '{_locale}/account/{account}/settings/privileges',
        name: 'app.account.privileges-settings',
        requirements: ['_locale' => '%app.supported_locale%'],
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        return $this->render('pages/account/settings/privileges.html.twig', [
            'account' => $account,
        ]);
    }
}
