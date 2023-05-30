<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\AddBoardMember;

use Symfony\Component\Validator\Constraints as Assert;

final class AddBoardMemberData
{
    #[Assert\NotBlank()]
    #[Assert\Email()]
    public string $email;
}
