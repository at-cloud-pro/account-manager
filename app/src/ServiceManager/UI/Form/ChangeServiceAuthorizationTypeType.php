<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\Common\UI\Translation\TranslationDomain;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\UI\Form\Data\ChangeServiceAuthorizationTypeData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChangeServiceAuthorizationTypeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'change_authorization_type.fields.type.values.allow_all' => AuthorizationType::ALLOW_ALL,
                    'change_authorization_type.fields.type.values.deny_all' => AuthorizationType::DENY_ALL,
                ],
                'expanded' => true,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'change_authorization_type.fields.submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ChangeServiceAuthorizationTypeData::class,
            'translation_domain' => TranslationDomain::SERVICE,
        ]);
    }
}
