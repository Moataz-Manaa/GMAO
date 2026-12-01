<?php

namespace App\Form;

use App\Entity\Intervention;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RapportInterventionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('diagnostic', TextareaType::class, [
                'required' => false,
            ])
            ->add('causeProbable', TextareaType::class, [
                'required' => false,
                'label' => 'Cause probable',
            ])
            ->add('actionsRealisees', TextareaType::class, [
                'required' => false,
                'label' => 'Actions réalisées',
            ])
            ->add('tempsPasseMinutes', IntegerType::class, [
                'required' => false,
                'label' => 'Temps passé (minutes)',
            ])
            ->add('commentaire', TextareaType::class, [
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Intervention::class,
        ]);
    }
}
