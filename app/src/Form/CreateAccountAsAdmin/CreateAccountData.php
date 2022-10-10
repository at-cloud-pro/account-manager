<?php

declare(strict_types=1);

namespace App\Form\CreateAccountAsAdmin;

use App\User\Infrastructure\Doctrine\Entity\User;
use App\Validator\Constraints as AppAssert;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateAccountData
{
    #[Assert\NotBlank]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Email]
    #[AppAssert\UniqueEntityField(User::class, 'email')]
    public string $email;

    #[Assert\NotBlank]
    public string $password;

    /** @var string[] */
    #[Assert\NotBlank]
    #[Assert\All([new Assert\Choice(User::AVAILABLE_ROLES)])]
    public array $privileges = ['ROLE_USER'];
}
