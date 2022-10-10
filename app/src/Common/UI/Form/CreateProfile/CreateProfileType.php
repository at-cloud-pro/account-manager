<?php

declare(strict_types=1);

namespace App\Common\UI\Form\CreateProfile;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'login.gather_user_id.fields.type.label',
                'help' => 'login.gather_user_id.fields.type.help',
                'choices' => [
                    'login.gather_user_id.fields.type.values.id' => 'id',
                    'login.gather_user_id.fields.type.values.email' => 'email',
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'login.gather_user_id.fields.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateProfileData::class,
            'translation_domain' => 'login',
        ]);
    }
}
