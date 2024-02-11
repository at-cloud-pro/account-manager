<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Profile;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShowProfileAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/profile/{profile?}',
        name: 'app.service.profiles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service, null|Profile $profile): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/profile/profiles.html.twig', [
            'service' => $service,
            'profile' => $profile,
        ]);
    }
}
