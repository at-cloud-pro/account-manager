<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use Symfony\Component\Form\DataTransformerInterface;

final class ServiceDescriptionToStringTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): null|string
    {
        if (null !== $value && !$value instanceof AbstractServiceDescription) {
            throw new \InvalidArgumentException();
        }

        if (null === $value) {
            return null;
        }

        return $value->getText();
    }

    public function reverseTransform(mixed $value): AbstractServiceDescription
    {
        if (null !== $value && !is_string($value)) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? new EmptyServiceDescription() : new ServiceDescription($value);
    }
}
