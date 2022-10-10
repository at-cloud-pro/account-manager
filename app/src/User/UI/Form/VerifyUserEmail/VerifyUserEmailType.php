<?php

declare(strict_types=1);

namespace App\User\UI\Form\VerifyUserEmail;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class VerifyUserEmailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'accounts.verify_email.fields.code.label',
                'help' => 'accounts.verify_email.fields.code.help',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'accounts.verify_email.fields.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VerifyUserEmailData::class,
            'translation_domain' => 'accounts',
        ]);
    }
}
