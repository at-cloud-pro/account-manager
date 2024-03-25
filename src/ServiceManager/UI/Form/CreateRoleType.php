<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\Common\UI\Translation\TranslationDomain;
use App\ServiceManager\UI\Form\Data\CreateRoleData;
use App\ServiceManager\UI\Form\Type\RoleApiValueType;
use App\ServiceManager\UI\Form\Type\RoleDescriptionType;
use App\ServiceManager\UI\Form\Type\RoleFriendlyNameType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CreateRoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('friendlyName', RoleFriendlyNameType::class)
            ->add('apiValue', RoleApiValueType::class)
            ->add('description', RoleDescriptionType::class, ['required' => false])
            ->add('isDefault', CheckboxType::class, ['required' => false])
            ->add('assignRoleToExistingProfiles', CheckboxType::class, ['required' => false])
            ->add('save', SubmitType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateRoleData::class,
            'translation_domain' => TranslationDomain::SERVICE,
        ]);
    }
}
