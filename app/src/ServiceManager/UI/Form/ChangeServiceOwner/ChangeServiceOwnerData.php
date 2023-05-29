<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\ChangeServiceOwner;

use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;

final class ChangeServiceOwnerData
{
    public ServiceBoard $newOwner;
}
