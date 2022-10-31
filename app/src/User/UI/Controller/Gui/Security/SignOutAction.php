<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Security;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

final class SignOutAction extends AbstractController
{
    #[Route('/sign-out', name: 'app.sign_out')]
    public function __invoke(): never
    {
        throw new \RuntimeException('This method never runs.');
    }
}
