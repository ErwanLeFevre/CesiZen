<?php

namespace App\Form;

use App\Entity\Resultat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ResultatFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('stresseLevel', TextType::class, [
                'label' => 'Identifiant du niveau',
                'attr'  => ['placeholder' => 'ex: faible, modéré, élevé, critique'],
            ])
            ->add('stresseLibelle', TextType::class, [
                'label' => 'Libellé affiché',
                'attr'  => ['placeholder' => 'ex: Pas stressé'],
            ])
            ->add('scoreMin', IntegerType::class, [
                'label' => 'Score minimum',
                'attr'  => ['min' => 0, 'max' => 100],
            ])
            ->add('scoreMax', IntegerType::class, [
                'label' => 'Score maximum',
                'attr'  => ['min' => 0, 'max' => 100],
            ])
            ->add('commentaire', TextareaType::class, [
                'label' => 'Conseil personnalisé',
                'attr'  => ['rows' => 5, 'placeholder' => 'Conseil affiché à l\'utilisateur pour ce niveau de stress…'],
            ])
            ->add('couleur', ColorType::class, [
                'label' => 'Couleur de la jauge',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Resultat::class]);
    }
}
