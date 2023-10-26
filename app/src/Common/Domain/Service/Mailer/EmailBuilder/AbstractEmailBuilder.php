<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\Mailer\EmailBuilder;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Mime\Address;

abstract class AbstractEmailBuilder
{
    protected static function getAddressFromUser(User $user): Address
    {
        return new Address($user->getEmail()->toString(), $user->getName());
    }
}
