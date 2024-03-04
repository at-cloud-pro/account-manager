<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\Mailer;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumber;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

interface ConfirmEmailAddressEmailBuilderInterface
{
    public function build(User $user, RandomNumber $number): TemplatedEmail;
}
