<?php

namespace App\Form;

use App\Entity\Utilisateur;
use App\Enum\RoleUtilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $contraintes = [new Length(min: 8, max: 72)];
        if ($options['nouveau']) {
            $contraintes[] = new NotBlank();
        }

        $builder
            ->add('nom', TextType::class, ['empty_data' => ''])
            ->add('email', EmailType::class, ['empty_data' => ''])
            ->add('motDePasse', PasswordType::class, [
                'mapped' => false,
                'required' => $options['nouveau'],
                'constraints' => $contraintes,
                'label' => 'Mot de passe',
                'help' => '8 caractères minimum.',
                'attr' => ['autocomplete' => 'new-password'],
            ]);

        if ($options['gerer_roles']) {
            $builder
                ->add('role', EnumType::class, ['class' => RoleUtilisateur::class, 'label' => 'Rôle'])
                ->add('actif', CheckboxType::class, ['required' => false]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'nouveau' => true,
            'gerer_roles' => true,
        ]);
    }
}
