<?php

declare(strict_types=1);

namespace App\Common\UI\Form\Transformer;

use App\Common\Domain\Domain;
use App\Common\Domain\DomainList;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class DomainListToArrayTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): string
    {
        if (!$value instanceof DomainList) {
            return '';
        }

        return implode("\n", array_map(fn (Domain $domain) => $domain->toString(), $value->toArray()));
    }

    public function reverseTransform(mixed $value): DomainList
    {
        $domainList = new DomainList();

        if (null === $value || '' === $value) {
            return $domainList;
        }

        try {
            foreach (explode("\n", $value) as $domain) {
                $domain = new Domain(trim($domain));
                $domainList->add($domain);
            }
        } catch (\InvalidArgumentException) {
            throw new TransformationFailedException();
        }

        return $domainList;
    }
}
