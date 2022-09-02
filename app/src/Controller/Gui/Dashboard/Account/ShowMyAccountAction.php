<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Account;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowMyAccountAction extends AbstractController
{
    #[Route('/dashboard', name: 'app.dashboard.show_my_account')]
    public function __invoke(): Response
    {
        return $this->render('domain/dashboard/account/show_my_account.html.twig');
    }
}
