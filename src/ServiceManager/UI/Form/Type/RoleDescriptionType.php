<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Type;

use App\ServiceManager\UI\Form\Transformer\RoleDescriptionToStringTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

final class RoleDescriptionType extends AbstractType
{
    public function __construct(public RoleDescriptionToStringTransformer $transformer) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer($this->transformer);
    }

    public function getParent(): string
    {
        return TextareaType::class;
    }
}
