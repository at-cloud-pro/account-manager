<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use App\ServiceManager\UI\Form\Data\ChangeServiceOwnerData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChangeServiceOwnerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Service $service */
        $service = $options['service'];

        $builder
            ->add('newOwner', ChoiceType::class, [
                'choices' => $service->getBoard(),
                'choice_filter' => fn (null|ServiceBoard $board) => null !== $board && !$board->isOwner(),
                'choice_value' => fn (ServiceBoard $board) => $board->getId(),
                'choice_label' => fn (ServiceBoard $board) => $this->getLabel($board),
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'service' => null,
            'data_class' => ChangeServiceOwnerData::class,
            'translation_domain' => 'service',
        ]);
    }

    private function getLabel(ServiceBoard $board): string
    {
        return "{$board->getUser()->getName()} ({$board->getUser()->getEmail()->toString()})";
    }
}
