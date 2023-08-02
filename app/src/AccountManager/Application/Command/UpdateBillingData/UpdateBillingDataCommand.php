<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\UpdateBillingData;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

final class UpdateBillingDataCommand
{
    public Uuid $userId;
    public string|null $address = null;
    public string|null $companyName = null;
    public string|null $taxIdentifier = null;
    public string|null $courtRegistryIdentifier = null;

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
