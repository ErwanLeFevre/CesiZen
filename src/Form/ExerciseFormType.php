<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Exercise;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExerciseFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre',
                'attr'  => ['class' => 'form-control', 'placeholder' => 'Titre de l\'exercice'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description courte',
                'attr'  => ['class' => 'form-control', 'rows' => 3],
            ])
            ->add('instruction', TextareaType::class, [
                'label' => 'Instructions (une étape par ligne)',
                'attr'  => [
                    'class'       => 'form-control',
                    'rows'        => 10,
                    'placeholder' => "Étape 1 : Installez-vous confortablement…\nÉtape 2 : Fermez les yeux…",
                ],
            ])
            ->add('type', ChoiceType::class, [
                'label'   => 'Type d\'exercice',
                'choices' => array_flip(Exercise::getTypes()),
                'attr'    => ['class' => 'form-control'],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (minutes)',
                'attr'  => ['class' => 'form-control', 'min' => 1],
            ])
            ->add('difficulte', ChoiceType::class, [
                'label'   => 'Difficulté',
                'choices' => [
                    'Débutant'      => 'débutant',
                    'Intermédiaire' => 'intermédiaire',
                    'Avancé'        => 'avancé',
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('pointReduction', IntegerType::class, [
                'label' => 'Points de réduction du stress',
                'attr'  => ['class' => 'form-control', 'min' => 0],
            ])
            ->add('category', EntityType::class, [
                'class'        => Category::class,
                'choice_label' => 'libelle',
                'label'        => 'Catégorie',
                'required'     => false,
                'placeholder'  => 'Choisir une catégorie',
                'attr'         => ['class' => 'form-control'],
            ])
            ->add('imageUrl', TextType::class, [
                'label'    => 'URL de l\'image',
                'required' => false,
                'attr'     => ['class' => 'form-control', 'placeholder' => 'https://…'],
            ])
            ->add('isPublished', CheckboxType::class, [
                'label'    => 'Activer l\'exercice',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Exercise::class]);
    }
}
