<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\SignIn;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

final class SignOutAction extends AbstractController
{
    #[Route(
        '/{_locale}/sign-out',
        name: 'app.sign_out',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(): never
    {
        throw new \RuntimeException('This method never runs.');
    }
}
