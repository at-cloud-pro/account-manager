<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Profile;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowServiceProfileListAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/profiles',
        name: 'app.service.profiles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/profile/profiles.html.twig', ['service' => $service]);
    }
}
