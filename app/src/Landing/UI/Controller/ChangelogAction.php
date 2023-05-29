<?php

declare(strict_types=1);

namespace App\Landing\UI\Controller;

use App\Landing\Domain\Service\ChangelogProviderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ChangelogAction extends AbstractController
{
    #[Route('/changelog', name: 'app.changelog')]
    public function __invoke(ChangelogProviderInterface $changelogProvider): Response
    {
        return $this->render('pages/landing/changelog.html.twig', [
            'changelog' => $changelogProvider->getChangelog(),
        ]);
    }
}
