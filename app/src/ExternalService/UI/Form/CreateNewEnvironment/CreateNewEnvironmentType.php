<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\CreateNewEnvironment;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateNewEnvironmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'service.creating_new_environment.fields.name.label',
                'help' => 'service.creating_new_environment.fields.name.help',
            ])
            ->add('host', UrlType::class, [
                'label' => 'service.creating_new_environment.fields.host.label',
                'help' => 'service.creating_new_environment.fields.host.help',
            ])
            ->add('url', TextType::class, [
                'label' => 'service.creating_new_environment.fields.url.label',
                'help' => 'service.creating_new_environment.fields.url.help',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'service.creating_new_environment.fields.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateNewEnvironmentData::class,
            'translation_domain' => 'service',
        ]);
    }
}
