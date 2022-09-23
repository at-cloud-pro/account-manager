<?php

declare(strict_types=1);

namespace App\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

class PreviewEmailAction extends AbstractController
{
    #[Route('/email')]
    public function __invoke(MailerInterface $mailer): Response
    {
        return $this->render('emails/confirm_email.html.twig', ['name' => 'Oskar Barcz', 'code' => '123444']);
    }
}
