<?php

namespace Kikwik\EasyAdminUtilsBundle\Form;

use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Count;

class CrudConfigurationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $fieldChoices = [];
        $defaultFields = [];
        foreach ($options['availableFields'] as $field)
        {
            if(!$field instanceof FormField)
            {
                /** @var FieldDto $fieldDto */
                $fieldDto = $field->getAsDto();
                $label = $fieldDto->getLabel() ?: $this->humanize($fieldDto->getProperty());
                $fieldChoices[$label] = $fieldDto->getProperty();

                if($fieldDto->isDisplayedOn(Crud::PAGE_INDEX))
                {
                    $defaultFields[] = $fieldDto->getProperty();
                }
            }
        }

        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) use ($defaultFields): void {
            $data = $event->getData();

            if ($data === null || $data === []) {
                $event->setData([
                    'indexFields' => $defaultFields,
                ]);
            }
        });

        $builder
            ->add('pageSize', IntegerType::class, [
                'label' => 'config_form.pageSize',
                'data' => $options['crud']?->getPaginator()->getPageSize(),
            ])
            ->add('indexFields', ChoiceType::class, [
                'label' => 'config_form.indexFields',
                'choices' => $fieldChoices,
                'multiple' => true,
                'expanded' => true,
                'constraints' => [
                    new Count([
                        'min' => 1,
                        'minMessage' => 'config_form.indexFields_min_count',
                    ]),
                ],
            ])
            ->add('reset', SubmitType::class,['label'=>'config_form.reset','attr' => ['class' => 'btn btn-secondary']])
            ->add('save', SubmitType::class,['label'=>'config_form.save','attr' => ['class' => 'btn btn-primary']])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'translation_domain' => 'KikwikEasyAdminUtilsBundle',
            'crud' => null,
            'availableFields' => null,
        ]);
    }

    private function humanize(string $input): string
    {
        // Sostituisci i punti con " - "
        $replaced = str_replace('.', ' - ', $input);
        // Aggiungi spazi alle parole in camelCase
        $spaced = preg_replace('/(?<!^)([A-Z])/', ' $1', $replaced);
        // Converti la stringa in formato con le prime lettere maiuscole
        return ucwords($spaced);
    }
}