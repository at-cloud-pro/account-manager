<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\ChangeServiceOwner;

use App\ExternalService\UI\Form\CreateNewEnvironment\CreateNewEnvironmentData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChangeServiceOwnerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('newUserEmailAddress', EmailType::class, [
                'label' => 'service.change_service_owner.fields.email.label',
                'help' => 'service.change_service_owner.fields.email.help',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'service.change_service_owner.fields.save',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ChangeServiceOwnerData::class,
            'translation_domain' => 'service',
        ]);
    }
}
