<?php

namespace App\Form;

use App\Entity\WeatherMeasurement;
use App\Entity\Location;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class WeatherMeasurementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('temperature', NumberType::class, [
                'label' => 'Temperature (°C)',
                'scale' => 2,

            ])
            ->add('pressure', NumberType::class, [
                'label' => 'Pressure (hPa)',

            ])
            ->add('humidity', NumberType::class, [
                'label' => 'Humidity (%)',

            ])
            ->add('timestamp', DateTimeType::class, [
                'label' => 'Date and time',
                'widget' => 'single_text',

            ])
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'city',
                'label' => 'Location',

            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => \App\Entity\WeatherMeasurement::class,
            'validation_groups' => ['create'],
        ]);
    }
}
