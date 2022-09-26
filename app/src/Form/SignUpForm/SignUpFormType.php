<?php

declare(strict_types=1);

namespace App\Form\SignUpForm;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SignUpFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'accounts.creating_new.fields.name',
            ])
            ->add('email', EmailType::class, [
                'label' => 'accounts.creating_new.fields.email',
                'help' => 'accounts.creating_new.fields.email_help',
            ])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => [
                    'label' => 'accounts.creating_new.fields.password_one',
                    'help' => 'accounts.creating_new.fields.password_one_help',
                ],
                'second_options' => ['label' => 'accounts.creating_new.fields.password_repeat'],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'accounts.creating_new.submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SignUpFormData::class,
            'translation_domain' => 'accounts',
        ]);
    }
}
