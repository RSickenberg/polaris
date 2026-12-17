<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Form;

use Polaris\Vehicle\Entity\Vehicle;
use Polaris\Vehicle\Form\Model\VehicleAddFormData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * The VIN and the name of a vehicle added by hand.
 *
 * @extends AbstractType<VehicleAddFormData>
 */
final class VehicleAddType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('vin', TextType::class, [
                'label' => 'form.add.vin.label',
                'help' => 'form.add.vin.help',
                'attr' => ['autocomplete' => 'off', 'autocapitalize' => 'characters', 'spellcheck' => 'false'],
            ])
            ->add('name', TextType::class, [
                'label' => 'form.add.name.label',
                'attr' => ['maxlength' => Vehicle::NAME_MAX_LENGTH],
            ])
            ->add('save', SubmitType::class, ['label' => 'form.add.submit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VehicleAddFormData::class,
            'translation_domain' => 'vehicle',
        ]);
    }
}
