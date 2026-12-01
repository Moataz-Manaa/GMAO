<?php

namespace App\Form;

use App\Entity\PieceRechange;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PieceRechangeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class, [
                'empty_data' => '',
                'label' => 'Référence',
            ])
            ->add('designation', TextType::class, [
                'empty_data' => '',
                'label' => 'Désignation',
            ])
            ->add('coutUnitaire', TextType::class, [
                'empty_data' => '',
                'label' => 'Coût unitaire (DT)',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PieceRechange::class,
        ]);
    }
}
