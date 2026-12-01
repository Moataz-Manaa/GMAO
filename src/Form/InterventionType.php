<?php

namespace App\Form;

use App\Entity\Intervention;
use App\Entity\Utilisateur;
use App\Enum\PrioriteIntervention;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InterventionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('technicien', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'nom',
                'choices' => $options['techniciens'],
                'placeholder' => 'Choisir un technicien',
                'required' => true,
            ])
            ->add('priorite', EnumType::class, [
                'class' => PrioriteIntervention::class,
            ])
            ->add('datePrevue', DateTimeType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'label' => 'Date prévue',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Intervention::class,
            'techniciens' => [],
        ]);
    }
}
