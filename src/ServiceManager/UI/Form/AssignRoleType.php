<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\Common\UI\Translation\TranslationDomain;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use App\ServiceManager\UI\Form\Data\AssignRoleData;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AssignRoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Service $service */
        $service = $options['service'];

        /** @var Profile $profile */
        $profile = $options['profile'];

        $allRoles = $service->getRoles();
        $alreadyExistingRoles = $profile->getRoles();

        $availableRoles = $allRoles->filter(
            fn (ServiceRole $role) => !$alreadyExistingRoles->contains($role)
        );

        $builder
            ->add('role', EntityType::class, [
                'class' => ServiceRole::class,
                'choices' => $availableRoles,
                'choice_label' => fn (ServiceRole $role) => $role->getFriendlyName()->value,
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AssignRoleData::class,
            'translation_domain' => TranslationDomain::SERVICE,
            'service' => null,
            'profile' => null,
        ]);

        $resolver->setAllowedTypes('service', Service::class);
        $resolver->setAllowedTypes('profile', Profile::class);
    }
}
