<?php

declare(strict_types=1);

namespace App\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class SecuredScreenAction extends AbstractController
{
    #[Route('/secured', name: 'app_secured', methods: ['GET'])]
    public function __invoke(): Response
    {
        return new Response('Secured.');
    }
}
