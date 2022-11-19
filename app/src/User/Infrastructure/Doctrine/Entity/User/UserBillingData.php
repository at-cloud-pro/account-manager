<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Doctrine\Entity\User;

final class UserBillingData
{
    public readonly string|null $address;
    public readonly string|null $companyName;
    public readonly string|null $taxIdentifier;
    public readonly string|null $courtRegistryIdentifier;

    public function __construct(string|null $address, string|null $companyName, string|null $taxId, string|null $courtRegistryId)
    {
        $this->address = $address;
        $this->companyName = $companyName;
        $this->taxIdentifier = $taxId;
        $this->courtRegistryIdentifier = $courtRegistryId;
    }
}
