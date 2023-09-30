<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\Common\UI\Translation\TranslationDomain;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\UI\Form\Data\ChooseServiceAuthorizationTypeData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChooseServiceAuthorizationTypeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'authorization_wizard.choose_authorization_type.fields.type.values.allow_all' => AuthorizationType::ALLOW_ALL,
                    'authorization_wizard.choose_authorization_type.fields.type.values.deny_all' => AuthorizationType::DENY_ALL,
                ],
                'choice_value' => fn (AuthorizationType|null $type) => $type->value ?? null,
                'expanded' => true
            ])
            ->add('save', SubmitType::class, [
                'label' => 'authorization_wizard.choose_authorization_type.fields.submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ChooseServiceAuthorizationTypeData::class,
            'translation_domain' => TranslationDomain::SERVICE,
        ]);
    }
}
