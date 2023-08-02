<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\LoginForm;

use Symfony\Component\Validator\Constraints as Assert;

final class SignInFormData
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;

    #[Assert\NotBlank]
    public string $password;
    public bool $shouldUserBeRemembered;

    public function __construct(string $email)
    {
        $this->email = $email;
    }
}
