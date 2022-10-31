<?php

declare(strict_types=1);

namespace App\User\UI\Form\LoginForm;

use App\Common\UI\Translation\TranslationDomain;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SignInFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'sign_in.form.fields.email',
            ])
            ->add('password', PasswordType::class, [
                'label' => 'sign_in.form.fields.password',
            ])
            ->add('shouldUserBeRemembered', CheckboxType::class, [
                'label' => 'sign_in.form.fields.remember_me',
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'sign_in.form.submit_button',
                'attr' => ['class' => 'btn btn-primary d-block w-100'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SignInFormData::class,
            'translation_domain' => TranslationDomain::SIGN_IN_DOMAIN,
        ]);
    }
}
