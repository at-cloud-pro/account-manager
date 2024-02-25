<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\ServiceManager\UI\Form\Data\CreateServiceData;
use App\ServiceManager\UI\Form\Type\ServiceDescriptionType;
use App\ServiceManager\UI\Form\Type\ServiceTagListType;
use App\ServiceManager\UI\Form\Type\ServiceUrlType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateServiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('friendlyName', TextType::class)
            ->add('canonicalName', TextType::class)
            ->add('description', ServiceDescriptionType::class, ['required' => false])
            ->add('tags', ServiceTagListType::class, ['required' => false])
            ->add('url', ServiceUrlType::class, ['required' => false])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateServiceData::class,
            'translation_domain' => 'service',
        ]);
    }
}
