<?php

declare(strict_types=1);

namespace App\Common\UI\Form\Transformer;

use App\Common\Domain\Email;
use App\Common\Domain\EmailList;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class EmailListToArrayTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): string
    {
        if (!$value instanceof EmailList) {
            return '';
        }

        return implode("\n", array_map(fn (Email $email) => $email->toString(), $value->toArray()));
    }

    public function reverseTransform(mixed $value): EmailList
    {
        $emailList = new EmailList();

        if (null === $value || '' === $value) {
            return $emailList;
        }

        try {
            foreach (explode("\n", $value) as $email) {
                $email = new Email(trim($email));
                $emailList->add($email);
            }
        } catch (\InvalidArgumentException) {
            throw new TransformationFailedException();
        }

        return $emailList;
    }
}
