<?php

declare(strict_types=1);

namespace Polaris\Tesla\Form;

use Polaris\Tesla\Domain\FleetRegion;
use Polaris\Tesla\Entity\TeslaApp;
use Polaris\Tesla\Form\Model\TeslaAppSettingsFormData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<TeslaAppSettingsFormData>
 */
final class TeslaAppSettingsType extends AbstractType
{
    private const string STORED_SECRET_PLACEHOLDER = '••••••••';

    public function __construct(
        // The name the app shows, for the texts below that name it.
        #[Autowire('%polaris.app_name%')]
        private readonly string $appName,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $secretStored = $options['secret_stored'];

        $builder
            ->add('clientId', TextType::class, [
                'label' => 'form.client_id.label',
                'attr' => ['autocomplete' => 'off', 'spellcheck' => 'false'],
            ])
            ->add('clientSecret', PasswordType::class, [
                'label' => 'form.client_secret.label',
                'help' => $secretStored ? 'form.client_secret.help_stored' : 'form.client_secret.help_new',
                'required' => !$secretStored,
                // The stored secret is never sent back to the page: dots in the empty field show that one exists.
                'attr' => $secretStored
                    ? ['autocomplete' => 'new-password', 'placeholder' => self::STORED_SECRET_PLACEHOLDER]
                    : ['autocomplete' => 'new-password'],
            ])
            ->add('domain', TextType::class, [
                'label' => 'form.domain.label',
                'help' => 'form.domain.help',
                'attr' => ['autocomplete' => 'off', 'spellcheck' => 'false', 'inputmode' => 'url'],
            ])
            ->add('regions', EnumType::class, [
                'label' => 'form.regions.label',
                'help' => 'form.regions.help',
                'help_translation_parameters' => ['%name%' => $this->appName],
                'class' => FleetRegion::class,
                'multiple' => true,
                'expanded' => true,
                'choice_label' => static fn (FleetRegion $region): string => 'region.' . $region->value,
                // China is listed so that the choice is visible, but it cannot be enabled.
                'choice_attr' => static fn (FleetRegion $region): array => $region->isSupported()
                    ? []
                    : ['disabled' => 'disabled'],
            ])
            ->add('dailyWakeCap', IntegerType::class, [
                'label' => 'form.wake_cap.label',
                'help' => 'form.wake_cap.help',
                'help_translation_parameters' => ['%name%' => $this->appName],
                'attr' => ['min' => 0, 'max' => TeslaApp::MAX_DAILY_WAKE_CAP, 'inputmode' => 'numeric'],
            ])
            ->add('wakeOnLastCheck', CheckboxType::class, [
                'label' => 'form.wake_on_last_check.label',
                'help' => 'form.wake_on_last_check.help',
                'help_translation_parameters' => ['%name%' => $this->appName],
                'required' => false,
            ])
            ->add('keepVehicleData', CheckboxType::class, [
                'label' => 'form.keep_vehicle_data.label',
                'help' => 'form.keep_vehicle_data.help',
                'required' => false,
            ])
            ->add('save', SubmitType::class, ['label' => 'form.submit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'data_class' => TeslaAppSettingsFormData::class,
                'translation_domain' => 'tesla',
                'secret_stored' => false,
            ])
            ->setAllowedTypes('secret_stored', 'bool');
    }
}
