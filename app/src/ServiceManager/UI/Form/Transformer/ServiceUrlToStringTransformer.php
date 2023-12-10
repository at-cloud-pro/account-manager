<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use App\ServiceManager\Domain\Url\EmptyServiceUrl;
use App\ServiceManager\Domain\Url\ServiceUrl;
use Symfony\Component\Form\DataTransformerInterface;

final class ServiceUrlToStringTransformer implements DataTransformerInterface
{
    /** @param null|AbstractServiceUrl $value */
    public function transform(mixed $value): null|string
    {
        if (null === $value) {
            return null;
        }

        return $value->getText();
    }

    /** @param null|string $value */
    public function reverseTransform(mixed $value): AbstractServiceUrl
    {
        return null === $value ? new EmptyServiceUrl() : new ServiceUrl($value);
    }
}
