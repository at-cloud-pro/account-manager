<?php

declare(strict_types=1);

namespace App\Landing\UI\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ApiDocsAction extends AbstractController
{
    #[Route('/api/doc', name: 'app.docs')]
    public function __invoke(): Response
    {
        return $this->render('pages/landing/docs.html.twig');
    }
}
