<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use Symfony\Component\Validator\Constraints as Assert;

final class ChangeServiceAuthorizationTypeData
{
    #[Assert\Choice([
        AuthorizationType::ALLOW_ALL,
        AuthorizationType::DENY_ALL,
    ])]
    public AuthorizationType $type;

    public function __construct(AuthorizationType $type)
    {
        $this->type = $type;
    }
}
