<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Type;

use App\ServiceManager\UI\Form\Transformer\ServiceDescriptionToStringTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

final class ServiceDescriptionType extends AbstractType
{
    private ServiceDescriptionToStringTransformer $transformer;

    public function __construct(ServiceDescriptionToStringTransformer $transformer)
    {
        $this->transformer = $transformer;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer($this->transformer);
    }

    public function getParent(): string
    {
        return TextareaType::class;
    }
}
