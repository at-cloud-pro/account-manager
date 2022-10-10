<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Security;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

final class LogoutAction extends AbstractController
{
    #[Route('/logout', name: 'app_logout')]
    public function __invoke(): never
    {
        throw new \RuntimeException('This method never runs.');
    }
}
