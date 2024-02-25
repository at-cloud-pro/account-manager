<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

final class UpdateBillingDataCommand
{
    public Uuid $userId;
    public null|string $address = null;
    public null|string $companyName = null;
    public null|string $taxIdentifier = null;
    public null|string $courtRegistryIdentifier = null;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }

    public static function fromUser(User $user): UpdateBillingDataCommand
    {
        $self = new self($user->getId());
        $self->address = $user->getBillingData()->address;
        $self->companyName = $user->getBillingData()->companyName;
        $self->taxIdentifier = $user->getBillingData()->taxIdentifier;
        $self->courtRegistryIdentifier = $user->getBillingData()->courtRegistryIdentifier;

        return $self;
    }
}
