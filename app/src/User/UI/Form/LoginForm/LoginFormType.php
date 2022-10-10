<?php

declare(strict_types=1);

namespace App\User\UI\Form\LoginForm;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class LoginFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'login.sign_in_form.fields.email',
            ])
            ->add('password', PasswordType::class, [
                'label' => 'login.sign_in_form.fields.password',
            ])
            ->add('shouldUserBeRemembered', CheckboxType::class, [
                'label' => 'login.sign_in_form.fields.remember_me',
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'login.sign_in_form.fields.button',
                'attr' => ['class' => 'btn btn-primary d-block w-100'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LoginFormData::class,
            'translation_domain' => 'login',
        ]);
    }
}
