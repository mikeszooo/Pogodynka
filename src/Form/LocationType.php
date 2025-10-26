<?php

namespace App\Form;

use App\Entity\Location;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class LocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('city', TextType::class, [
                'label' => 'City',

            ])
            ->add('country', ChoiceType::class, [
                'label' => 'Country',
                'choices' => [
                    'Poland (PL)' => 'PL',
                    'Germany (DE)' => 'DE',
                    'France (FR)' => 'FR',
                    'Spain (ES)' => 'ES',
                ],
                'placeholder' => 'Select a country',

            ])
            ->add('latitude', NumberType::class, [
                'label' => 'Latitude',
                'scale' => 7,

            ])
            ->add('longitude', NumberType::class, [
                'label' => 'Longitude',
                'scale' => 7,

            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Location::class,
            'validation_groups' => ['Default', 'create'],
        ]);
    }
}
