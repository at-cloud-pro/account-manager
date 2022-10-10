<?php

declare(strict_types=1);

namespace App\User\Application\Command\UpdateBillingData;

use App\User\Infrastructure\Doctrine\Entity\User;
use Symfony\Component\Uid\Uuid;

final class UpdateBillingDataCommand
{
    public Uuid $userId;
    public string|null $address;
    public string|null $companyName;
    public string|null $taxIdentifier;
    public string|null $courtRegistryIdentifier;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }

    public static function fromUser(User $user): UpdateBillingDataCommand
    {
        $self = new self($user->getId());
        $self->address = $user->getBillingAddress();
        $self->companyName = $user->getBillingCompanyName();
        $self->taxIdentifier = $user->getBillingTaxIdentifier();
        $self->courtRegistryIdentifier = $user->getBillingCourtRegistryIdentifier();

        return $self;
    }
}
