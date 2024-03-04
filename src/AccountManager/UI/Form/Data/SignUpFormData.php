<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\Data;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField;
use Symfony\Component\Validator\Constraints as Assert;

final class SignUpFormData
{
    #[Assert\NotBlank]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Email]
    #[UniqueEntityField(User::class, 'email')]
    public string $email;

    #[Assert\NotBlank]
    public string $password;
}
