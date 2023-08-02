<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Application\Query\ListServicesQuery;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ListServicesAction extends AbstractController
{
    #[Route(
        '/{_locale}/service',
        name: 'app.service.list',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(ListServicesQuery $query): Response
    {
        $this->denyAccessUnlessGranted('list', Service::class);

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $services = $query($currentUser);

        return $this->render('pages/service/list.html.twig', ['services' => $services]);
    }
}
