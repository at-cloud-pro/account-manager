<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use Symfony\Component\Form\DataTransformerInterface;

final class RoleDescriptionToStringTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): null|string
    {
        if (null !== $value && !$value instanceof AbstractRoleDescription) {
            throw new \InvalidArgumentException();
        }

        if (null === $value) {
            return null;
        }

        return $value->getText();
    }

    public function reverseTransform(mixed $value): AbstractRoleDescription
    {
        if (null !== $value && !is_string($value)) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? new EmptyRoleDescription() : new RoleDescription($value);
    }
}
