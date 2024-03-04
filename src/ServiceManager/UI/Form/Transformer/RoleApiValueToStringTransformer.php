<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use Symfony\Component\Form\DataTransformerInterface;

final class RoleApiValueToStringTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): null|string
    {
        if (null !== $value && !$value instanceof RoleApiValue) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? null : $value->value;
    }

    public function reverseTransform(mixed $value): null|RoleApiValue
    {
        if (null !== $value && !is_string($value)) {
            throw new \InvalidArgumentException('Invalid value');
        }

        return null === $value ? null : new RoleApiValue($value);
    }
}
