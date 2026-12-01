<?php

namespace App\Form;

use App\Enum\EtatEquipement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class SearchEquipementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l’équipement',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex. CNC',
                ],
            ])
            ->add('etat', EnumType::class, [
                'class' => EtatEquipement::class,
                'label' => 'État',
                'placeholder' => 'Tous les états',
                'required' => false,
            ]);
    }
}