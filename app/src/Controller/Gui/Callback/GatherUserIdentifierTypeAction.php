<?php

declare(strict_types=1);

namespace App\Controller\Gui\Callback;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class GatherUserIdentifierTypeAction extends AbstractController
{
    
    #[Route('/gather_identifier_type', name: 'app.callback.gather_identifier_type')]
    public function __invoke(): Response
    {
        return new Response('Hello there, let me ask you about your identifier');
    }
}