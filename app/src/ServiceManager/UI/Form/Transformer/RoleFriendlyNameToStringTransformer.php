<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use Symfony\Component\Form\DataTransformerInterface;

final class RoleFriendlyNameToStringTransformer implements DataTransformerInterface
{
    /** @param null|RoleApiValue $value */
    public function transform(mixed $value): null|string
    {
        return null === $value ? null : $value->value;
    }

    /** @param null|string $value */
    public function reverseTransform(mixed $value): null|RoleFriendlyName
    {
        return null === $value ? null : new RoleFriendlyName($value);
    }
}
