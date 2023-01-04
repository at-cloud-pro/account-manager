<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ShowMyAccountAction extends AbstractController
{
    #[IsGranted(UserRole::ROLE_USER)]
    #[Route('/dashboard', name: 'app.dashboard.show_my_account')]
    public function __invoke(): Response
    {
        return $this->render('pages/account/show_my_account.html.twig');
    }
}
