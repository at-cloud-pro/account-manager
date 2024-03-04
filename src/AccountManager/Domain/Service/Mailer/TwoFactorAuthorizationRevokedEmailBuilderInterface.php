<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\Mailer;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

interface TwoFactorAuthorizationRevokedEmailBuilderInterface
{
    public function build(User $user, \DateTimeImmutable $changedAt): TemplatedEmail;
}
