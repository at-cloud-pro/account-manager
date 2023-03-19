<?php

declare(strict_types=1);

namespace App\Profile\UI\Form\CreateProfile;

use App\Common\UI\Translation\TranslationDomain;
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
                'label' => 'gather_user_id_type.form.fields.type.label',
                'help' => 'gather_user_id_type.form.fields.type.help',
                'choices' => [
                    'gather_user_id_type.form.fields.type.values.id' => 'id',
                    'gather_user_id_type.form.fields.type.values.email' => 'email',
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'gather_user_id_type.form.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateProfileData::class,
            'translation_domain' => TranslationDomain::GATHER_USER_ID_TYPE,
        ]);
    }
}
