<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\CreateNewService;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateNewServiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('friendlyName', TextType::class, [
                'label' => 'service.creating_new_service.fields.friendly_name.label',
                'help' => 'service.creating_new_service.fields.friendly_name.help',
            ])
            ->add('canonicalName', TextType::class, [
                'label' => 'service.creating_new_service.fields.canonical_name.label',
                'help' => 'service.creating_new_service.fields.canonical_name.help',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'service.creating_new_service.fields.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateNewServiceData::class,
            'translation_domain' => 'service',
        ]);
    }
}
