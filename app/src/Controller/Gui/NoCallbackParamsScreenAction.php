<?php

declare(strict_types=1);

namespace App\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class NoCallbackParamsScreenAction extends AbstractController
{
    #[Route('/error/no-callback-params', name: 'app_error_no-callback-params', methods: ['GET', 'POST'])]
    public function __invoke(): Response
    {
        return $this->render('/login/no_callback_params.html.twig');
    }
}
