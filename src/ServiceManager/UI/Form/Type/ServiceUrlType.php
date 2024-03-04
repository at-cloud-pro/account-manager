<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Type;

use App\ServiceManager\UI\Form\Transformer\ServiceUrlToStringTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;

final class ServiceUrlType extends AbstractType
{
    private readonly ServiceUrlToStringTransformer $transformer;

    public function __construct(ServiceUrlToStringTransformer $transformer)
    {
        $this->transformer = $transformer;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer($this->transformer);
    }

    public function getParent(): string
    {
        return UrlType::class;
    }
}
