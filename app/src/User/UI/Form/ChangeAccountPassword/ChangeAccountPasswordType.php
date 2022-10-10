<?php

declare(strict_types=1);

namespace App\User\UI\Form\ChangeAccountPassword;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChangeAccountPasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('currentPassword', PasswordType::class, [
                'label' => 'accounts.change_password.fields.current_password',
            ])
            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => [
                    'label' => 'accounts.change_password.fields.password_one',
                    'help' => 'accounts.change_password.fields.password_one_help',
                ],
                'second_options' => ['label' => 'accounts.change_password.fields.password_repeat'],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'accounts.change_password.submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ChangeAccountPasswordData::class,
            'translation_domain' => 'accounts',
        ]);
    }
}
