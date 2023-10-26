<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\UI\Form\Data\CreateEnvironmentData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateEnvironmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('host', UrlType::class)
            ->add('url', TextType::class)
            ->add('type', ChoiceType::class, [
                'choice_label' => fn (ServiceEnvironmentType $type) => 'edit_environment.fields.type.options.'.$type->value,
                'choice_value' => fn (null|ServiceEnvironmentType $type) => $type->value ?? '',
                'choices' => ServiceEnvironmentType::cases(),
                'expanded' => true,
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateEnvironmentData::class,
            'translation_domain' => 'service',
        ]);
    }
}
