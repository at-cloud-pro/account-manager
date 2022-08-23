<?php

declare(strict_types=1);

namespace App\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class LoginScreenAction extends AbstractController
{
    #[Route('/auth', name: 'app_login', methods: ['GET', 'POST'])]
    public function __invoke(): Response
    {
        return $this->render('/login/sign_in_form.html.twig');
    }
}
