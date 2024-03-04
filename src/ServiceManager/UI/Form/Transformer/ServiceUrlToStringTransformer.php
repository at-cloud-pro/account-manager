<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use App\ServiceManager\Domain\Url\EmptyServiceUrl;
use App\ServiceManager\Domain\Url\ServiceUrl;
use Symfony\Component\Form\DataTransformerInterface;

final class ServiceUrlToStringTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): null|string
    {
        if (null === $value) {
            return null;
        }

        if (!$value instanceof AbstractServiceUrl) {
            throw new \InvalidArgumentException();
        }

        return $value->getText();
    }

    public function reverseTransform(mixed $value): AbstractServiceUrl
    {
        if (null !== $value && !is_string($value)) {
            throw new \InvalidArgumentException();
        }

        return null === $value ? new EmptyServiceUrl() : new ServiceUrl($value);
    }
}
