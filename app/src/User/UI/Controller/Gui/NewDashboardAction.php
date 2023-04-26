<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class NewDashboardAction extends AbstractCommandBusAwareController
{
    #[Route('/new_dashboard')]
    public function __invoke(): Response
    {
        return $this->render('new_dashboard.html.twig');
    }
}
