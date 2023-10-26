<?php

declare(strict_types=1);

namespace App\Common\UI\Form;

use App\Common\UI\Form\Transformer\DomainListToArrayTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

final class DomainListType extends AbstractType
{
    private DomainListToArrayTransformer $transformer;

    public function __construct(DomainListToArrayTransformer $transformer)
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
