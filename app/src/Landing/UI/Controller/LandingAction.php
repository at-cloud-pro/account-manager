<?php

declare(strict_types=1);

namespace App\Landing\UI\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class LandingAction extends AbstractController
{
    #[Route(
        '/{_locale}',
        name: 'app.landing',
        requirements: ['_locale' => '%app.supported_locale%'],
        defaults: ['_locale' => 'en']
    )]
    public function __invoke(): Response
    {
        return $this->render('pages/landing/landing.html.twig');
    }
}
