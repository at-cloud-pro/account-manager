<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form;

use App\AccountManager\UI\Form\Data\ForcedPasswordChangeData;
use App\Common\UI\Translation\TranslationDomain;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ForcedPasswordChangeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('newPassword', RepeatedType::class, ['type' => PasswordType::class])
            ->add('save', SubmitType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ForcedPasswordChangeData::class,
            'translation_domain' => TranslationDomain::ACCOUNT,
        ]);
    }
}
