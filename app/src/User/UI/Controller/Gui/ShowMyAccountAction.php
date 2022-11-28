<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowMyAccountAction extends AbstractController
{
    #[IsGranted(UserRole::ROLE_USER)]
    #[Route('/dashboard', name: 'app.dashboard.show_my_account')]
    public function __invoke(): Response
    {
        return $this->render('pages/account/show_my_account.html.twig');
    }
}
