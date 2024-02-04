<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Role\Description\AbstractRoleDescription;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use Symfony\Component\Form\DataTransformerInterface;

final class RoleDescriptionToStringTransformer implements DataTransformerInterface
{
    /** @param null|AbstractRoleDescription $value */
    public function transform(mixed $value): null|string
    {
        if (null === $value) {
            return null;
        }

        return $value->getText();
    }

    /** @param null|string $value */
    public function reverseTransform(mixed $value): AbstractRoleDescription
    {
        return null === $value ? new EmptyRoleDescription() : new RoleDescription($value);
    }
}
