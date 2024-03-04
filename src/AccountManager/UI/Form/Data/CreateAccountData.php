<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\Data;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Validator\Constraints\UniqueEntityField;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateAccountData
{
    #[Assert\NotBlank]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Email]
    #[UniqueEntityField(User::class, 'email')]
    public string $email;

    #[Assert\NotBlank]
    public string $password;

    /** @var string[] */
    #[Assert\NotBlank]
    #[Assert\All([new Assert\Choice(UserRole::ROLES_AVAILABLE_DURING_CREATION)])]
    public array $privileges = ['ROLE_USER'];
}
