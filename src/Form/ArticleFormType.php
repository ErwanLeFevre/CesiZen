<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArticleFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre',
                'attr'  => ['class' => 'form-control', 'placeholder' => 'Titre de l\'article'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description / Résumé',
                'attr'  => ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Courte description affichée en aperçu'],
            ])
            ->add('contenu', TextareaType::class, [
                'label' => 'Contenu complet',
                'attr'  => ['class' => 'form-control', 'rows' => 12, 'placeholder' => 'Contenu de l\'article…'],
            ])
            ->add('imageUrl', TextType::class, [
                'label'    => 'URL de l\'image',
                'required' => false,
                'attr'     => ['class' => 'form-control', 'placeholder' => 'https://…'],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Temps de lecture (min)',
                'attr'  => ['class' => 'form-control', 'min' => 1],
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
            ->add('isFeatured', CheckboxType::class, [
                'label'    => 'Mettre à la une',
                'required' => false,
            ])
            ->add('isPublished', CheckboxType::class, [
                'label'    => 'Publier l\'article',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Article::class]);
    }
}
