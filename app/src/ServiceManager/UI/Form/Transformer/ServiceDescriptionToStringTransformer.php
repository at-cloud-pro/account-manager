<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use Symfony\Component\Form\DataTransformerInterface;

final class ServiceDescriptionToStringTransformer implements DataTransformerInterface
{
    /** @param null|AbstractServiceDescription $value */
    public function transform(mixed $value): null|string
    {
        if (null === $value) {
            return null;
        }

        return $value->getText();
    }

    /** @param null|string $value */
    public function reverseTransform(mixed $value): AbstractServiceDescription
    {
        return null === $value ? new EmptyServiceDescription() : new ServiceDescription($value);
    }
}
