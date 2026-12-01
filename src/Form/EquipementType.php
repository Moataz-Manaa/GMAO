<?php

namespace App\Form;

use App\Entity\Equipement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Enum\Criticite;
use App\Enum\EtatEquipement;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;

class EquipementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', null, ['empty_data' => ''])
            ->add('nom', null, ['empty_data' => ''])
            ->add('marque')
            ->add('modele')
            ->add('numeroSerie')
            ->add('localisation', null, ['empty_data' => ''])
            ->add('dateInstallation', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            ->add('etat', EnumType::class, ['class' => EtatEquipement::class])
            ->add('criticite', EnumType::class, ['class' => Criticite::class]);
    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Equipement::class,
        ]);
    }
}
