<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Exception;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;

final class BoardMemberAlreadyExistsException extends \RuntimeException
{
    public function __construct(Service $service, User $user)
    {
        $message = 'Board member already exists for this service. (userEmail: %s, serviceId: %s)';

        parent::__construct(sprintf($message, $user->getEmail()->toString(), $service->getId()));
    }
}
