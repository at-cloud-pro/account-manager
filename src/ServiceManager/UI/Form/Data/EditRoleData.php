<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class EditRoleData
{
    private readonly ServiceRole $roleBeforeEdit;

    public RoleFriendlyName $friendlyName;
    public RoleApiValue $apiValue;
    public AbstractRoleDescription $description;
    public bool $isDefault;
    public bool $assignRoleToExistingProfiles = false;

    public function __construct(ServiceRole $role)
    {
        $this->roleBeforeEdit = $role;

        $this->friendlyName = $role->getFriendlyName();
        $this->apiValue = $role->getApiValue();
        $this->description = $role->getDescription();
        $this->isDefault = $role->isDefault();
    }

    #[Assert\Callback]
    public function validateFriendlyNameIsUniqueInService(ExecutionContextInterface $context): void
    {
        $roles = $this->roleBeforeEdit->getService()->getRoles();
        $rolesWithoutCurrentRole = $roles->filter(fn (ServiceRole $role) => $role->getId() !== $this->roleBeforeEdit->getId());

        $rolesFriendlyNamesAsString = $rolesWithoutCurrentRole->map(fn (ServiceRole $role) => $role->getFriendlyName()->value);

        if (!$rolesFriendlyNamesAsString->contains($this->friendlyName->value)) {
            return;
        }

        $context->buildViolation('create_role.form_errors.non_unique_friendly_name')
            ->atPath('friendlyName')
            ->setTranslationDomain('service')
            ->addViolation();
    }

    #[Assert\Callback]
    public function validateApiValueIsUniqueInService(ExecutionContextInterface $context): void
    {
        $roles = $this->roleBeforeEdit->getService()->getRoles();
        $rolesWithoutCurrentRole = $roles->filter(fn (ServiceRole $role) => $role->getId() !== $this->roleBeforeEdit->getId());

        $rolesApiValuesAsString = $rolesWithoutCurrentRole->map(fn (ServiceRole $role) => $role->getApiValue()->value);

        if (!$rolesApiValuesAsString->contains($this->apiValue->value)) {
            return;
        }

        $context->buildViolation('create_role.form_errors.non_unique_api_value')
            ->atPath('apiValue')
            ->setTranslationDomain('service')
            ->addViolation();
    }
}
