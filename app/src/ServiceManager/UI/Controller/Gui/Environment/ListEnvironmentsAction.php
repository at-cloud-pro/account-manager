<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ListEnvironmentsAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/environment',
        name: 'app.service.list-environments',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/environment/list.html.twig', ['service' => $service]);
    }
}
