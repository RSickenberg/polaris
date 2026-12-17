<?php

declare(strict_types=1);

namespace Polaris\Lease\Form;

use Polaris\Lease\Form\Model\DrivingHoursData;
use Polaris\Shared\Domain\TimeZone;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<DrivingHoursData>
 */
final class DrivingHoursType extends AbstractType
{
    public function __construct(
        // The name the app shows, for the texts below that name it.
        #[Autowire('%polaris.app_name%')]
        private readonly string $appName,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // A wall-clock time of the owner's time zone: no conversion, the domain rebuilds each day from it.
        $time = [
            'widget' => 'single_text',
            'input' => 'string',
            'input_format' => 'H:i',
            'required' => false,
            'model_timezone' => TimeZone::UTC,
            'view_timezone' => TimeZone::UTC,
        ];

        $builder
            ->add('from', TimeType::class, $time + [
                'label' => 'form.hours_from.label',
                'help' => 'form.hours_from.help',
            ])
            ->add('until', TimeType::class, $time + [
                'label' => 'form.hours_until.label',
                'help' => 'form.hours_until.help',
            ])
            ->add('todayWholeDay', CheckboxType::class, [
                'label' => 'form.hours_whole_day.label',
                'help' => 'form.hours_whole_day.help',
                'help_translation_parameters' => ['%name%' => $this->appName],
                'required' => false,
            ])
            ->add('save', SubmitType::class, ['label' => 'form.hours_submit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => DrivingHoursData::class, 'translation_domain' => 'lease']);
    }
}
