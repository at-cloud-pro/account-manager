<?php

declare(strict_types=1);

namespace App\Service\Mailer\EmailBuilder;

use App\User\Infrastructure\Doctrine\Entity\User;
use Symfony\Component\Mime\Address;

abstract class AbstractEmailBuilder
{
    protected static function getAddressFromUser(User $user): Address
    {
        return new Address($user->getEmail(), $user->getName());
    }
}
