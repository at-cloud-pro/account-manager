<?php

declare(strict_types=1);

namespace App\Form\CreateAccount;

use App\Entity\User;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateAccountFormData
{
    #[Assert\NotBlank]
    #[Assert\NotEqualTo('Initial Admin Account')]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;

    #[Assert\NotBlank]
    public string $password;

    /** @var string[] */
    #[Assert\NotBlank]
    #[Assert\All([new Assert\Choice(User::AVAILABLE_ROLES)])]
    public array $privileges = ['ROLE_USER'];
}
