<?php

declare(strict_types=1);

namespace Polaris\Tesla\Form;

use Polaris\Tesla\Form\Model\ConsentFormData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ConsentFormData>
 */
final class ConsentType extends AbstractType
{
    public function __construct(
        // The name the app shows, for the texts below that name it.
        #[Autowire('%polaris.app_name%')]
        private readonly string $appName,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('agree', CheckboxType::class, [
                'label' => 'form.consent.label',
                'label_translation_parameters' => ['%name%' => $this->appName],
                'required' => false,
            ])
            ->add('save', SubmitType::class, ['label' => 'form.consent.submit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ConsentFormData::class,
            'translation_domain' => 'tesla',
        ]);
    }
}
