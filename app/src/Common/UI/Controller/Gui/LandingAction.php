<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class LandingAction extends AbstractController
{
    #[Route('/', name: 'app.landing')]
    public function __invoke(): Response
    {
        return $this->render('domain/landing/landing.html.twig');
    }
}
