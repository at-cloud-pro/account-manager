<?php

declare(strict_types=1);

namespace App\User\UI\Form;

use App\User\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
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
            ->add('address', TextareaType::class, [
                'label' => 'account.form.billing_data.address.label',
                'help' => 'account.form.billing_data.address.help',
                'required' => false,
            ])
            ->add('companyName', TextType::class, [
                'label' => 'account.form.billing_data.company_name.label',
                'help' => 'account.form.billing_data.company_name.help',
                'row_attr' => [
                    'class' => 'form-floating',
                ],
                'required' => false,
            ])
            ->add('taxIdentifier', TextType::class, [
                'label' => 'account.form.billing_data.tax_identifier.label',
                'help' => 'account.form.billing_data.tax_identifier.help',
                'required' => false,
            ])
            ->add('courtRegistryIdentifier', TextType::class, [
                'label' => 'account.form.billing_data.court_registry_identifier.label',
                'help' => 'account.form.billing_data.court_registry_identifier.help',
                'attr' => [
                    'placeholder' => 'account.form.billing_data.court_registry_identifier.label',
                ],
                'row_attr' => [
                    'class' => 'form-floating',
                ],
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'account.form.billing_data.submit',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => UpdateBillingDataCommand::class, 'translation_domain' => 'account']);
    }
}
