<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Transformer;

use App\ServiceManager\Domain\ServiceTag;
use App\ServiceManager\Domain\ServiceTagList;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class ServiceTagsToArrayTransformer implements DataTransformerInterface
{
    private const string SERVICE_TAGS_DELIMITER = ',';

    public function transform(mixed $value): string
    {
        if (!$value instanceof ServiceTagList) {
            return '';
        }

        return implode(self::SERVICE_TAGS_DELIMITER, array_map(fn (ServiceTag $tag) => $tag->toString(), $value->toArray()));
    }

    public function reverseTransform(mixed $value): ServiceTagList
    {
        $serviceTagList = new ServiceTagList();

        if (null === $value || '' === $value) {
            return $serviceTagList;
        }

        try {
            foreach (explode(self::SERVICE_TAGS_DELIMITER, $value) as $tag) {
                $tag = new ServiceTag(trim($tag));
                $serviceTagList->add($tag);
            }
        } catch (\InvalidArgumentException) {
            throw new TransformationFailedException();
        }

        return $serviceTagList;
    }
}
