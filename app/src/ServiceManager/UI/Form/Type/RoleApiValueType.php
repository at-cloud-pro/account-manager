<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Type;

use App\ServiceManager\UI\Form\Transformer\RoleApiValueToStringTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class RoleApiValueType extends AbstractType
{
    public function __construct(public RoleApiValueToStringTransformer $transformer) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer($this->transformer);
    }

    public function getParent(): string
    {
        return TextType::class;
    }
}
