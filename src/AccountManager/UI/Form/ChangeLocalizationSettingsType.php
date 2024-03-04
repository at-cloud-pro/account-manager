<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form;

use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Domain\UserCountry;
use App\AccountManager\UI\Form\Data\ChangeLocalizationSettingsData;
use App\Common\UI\Translation\TranslationDomain;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChangeLocalizationSettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $allCountries = array_map(fn (UserCountry $c) => $c->value, UserCountry::cases());
        $preferredCountries = [UserCountry::PL->value, UserCountry::US->value];
        $otherCountries = array_diff($allCountries, $preferredCountries);

        $allLanguages = array_map(fn (UserAppLanguage $l) => $l->value, UserAppLanguage::cases());

        $builder
            ->add('country', ChoiceType::class, [
                'choices' => [
                    'change_region_and_language.fields.country.preferred_values' => $preferredCountries,
                    'change_region_and_language.fields.country.all_values' => $otherCountries,
                ],
                'choice_label' => fn (string $country) => 'settings.language_and_region.countries.'.$country,
                'required' => true,
            ])
            ->add('language', ChoiceType::class, [
                'choices' => $allLanguages,
                'choice_label' => fn (string $language) => 'settings.language_and_region.languages.'.$language,
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ChangeLocalizationSettingsData::class,
            'translation_domain' => TranslationDomain::ACCOUNT,
        ]);
    }
}
