<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\Common\UI\Form\DomainListType;
use App\Common\UI\Form\EmailListType;
use App\Common\UI\Translation\TranslationDomain;
use App\ServiceManager\UI\Form\Data\AuthorizationContextData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AuthorizationContextType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('emails', EmailListType::class, ['required' => false])
            ->add('emailDomains', DomainListType::class, ['required' => false])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AuthorizationContextData::class,
            'translation_domain' => TranslationDomain::SERVICE,
        ]);
    }
}
