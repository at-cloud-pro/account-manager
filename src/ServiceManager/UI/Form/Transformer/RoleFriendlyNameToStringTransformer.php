<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use Symfony\Component\Form\DataTransformerInterface;

final class RoleFriendlyNameToStringTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): null|string
    {
        if (null !== $value && !$value instanceof RoleFriendlyName) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? null : $value->value;
    }

    public function reverseTransform(mixed $value): null|RoleFriendlyName
    {
        if (null !== $value && !is_string($value)) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? null : new RoleFriendlyName($value);
    }
}
