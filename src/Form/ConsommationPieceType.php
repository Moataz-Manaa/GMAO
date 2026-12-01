<?php

namespace App\Form;

use App\Entity\ConsommationPiece;
use App\Entity\PieceRechange;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConsommationPieceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pieceRechange', EntityType::class, [
                'class' => PieceRechange::class,
                'choice_label' => 'designation',
                'choices' => $options['pieces'],
                'placeholder' => 'Choisir une pièce',
                'label' => 'Pièce utilisée',
            ])
            ->add('quantiteUtilisee', IntegerType::class, [
                'empty_data' => '0',
                'label' => 'Quantité utilisée',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ConsommationPiece::class,
            'pieces' => [],
        ]);
    }
}
