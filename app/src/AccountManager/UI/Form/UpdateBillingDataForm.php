<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form;

use App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class UpdateBillingDataForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('address', TextareaType::class, ['required' => false])
            ->add('companyName', TextType::class, ['required' => false])
            ->add('taxIdentifier', TextType::class, ['required' => false])
            ->add('courtRegistryIdentifier', TextType::class, ['required' => false])
            ->add('save', SubmitType::class, ['label' => 'account.form.billing_data.submit'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => UpdateBillingDataCommand::class, 'translation_domain' => 'account']);
    }
}
