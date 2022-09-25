<?php

declare(strict_types=1);

namespace App\Form\CreateProfile;

use App\Form\CreateNewService\CreateNewServiceData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'login.creating_profile.fields.type.label',
                'help' => 'login.creating_profile.fields.type.help',
                'choices' => [
                    'login.creating_profile.fields.type.values.id' => 'id',
                    'login.creating_profile.fields.type.values.email' => 'email'
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'login.creating_profile.fields.save',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateProfileData::class,
            'translation_domain' => 'login',
        ]);
    }
}