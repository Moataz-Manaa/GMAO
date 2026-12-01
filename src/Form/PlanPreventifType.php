<?php

namespace App\Form;

use App\Entity\Equipement;
use App\Entity\PlanPreventif;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PlanPreventifType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('libelle', TextType::class, ['empty_data' => '', 'label' => 'Libellé'])
            ->add('frequenceJours', IntegerType::class, ['empty_data' => '0', 'label' => 'Fréquence (jours)'])
            ->add('dureeEstimeeMinutes', IntegerType::class, ['empty_data' => '0', 'label' => 'Durée estimée (minutes)'])
            ->add('actif', CheckboxType::class, ['required' => false]);

        if ($options['nouveau']) {
            $builder
                ->add('equipement', EntityType::class, [
                    'class' => Equipement::class,
                    'choice_label' => 'nom',
                    'placeholder' => 'Choisir un équipement',
                    'label' => 'Équipement',
                ])
                ->add('premiereEcheance', DateType::class, [
                    'widget' => 'single_text',
                    'input' => 'datetime_immutable',
                    'label' => 'Première échéance',
                ])
                ->add('operations', CollectionType::class, [
                    'entry_type' => OperationPreventiveType::class,
                    'entry_options' => ['label' => false],
                    'label' => 'Première opération',
                ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PlanPreventif::class,
            'nouveau' => true,
        ]);
    }
}
