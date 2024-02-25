<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator;

use App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class UniqueEntityFieldValidator extends ConstraintValidator
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof UniqueEntityField) {
            return;
        }

        /** @phpstan-ignore-next-line */
        $entityRepository = $this->entityManager->getRepository($constraint->entityClass);

        $searchResults = $entityRepository->findBy([
            $constraint->field => $value,
        ]);

        if (0 === count($searchResults)) {
            return;
        }

        $this->context->buildViolation($constraint->message)
            ->atPath($constraint->field)
            ->addViolation()
        ;
    }
}
