<?php

declare(strict_types=1);

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class UniqueValueInEntity extends Constraint
{
    public string $message = 'This value is already used.';
    public string $entityClass;
    public string $field;

    #[HasNamedArguments]
    public function __construct(string $entityClass, string $field, mixed $options = null, array $groups = null, mixed $payload = null)
    {
        parent::__construct($options, $groups, $payload);
        $this->entityClass = $entityClass;
        $this->field = $field;
    }
}
