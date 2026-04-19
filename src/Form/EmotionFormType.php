<?php

namespace App\Form;

use App\Entity\Emotion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmotionFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('libelle', TextType::class, [
                'label' => 'Libellé de l\'émotion',
                'attr'  => ['placeholder' => 'ex: Anxieux, Triste, Stressé...'],
            ])
            ->add('emoji', TextType::class, [
                'label'    => 'Emoji',
                'required' => false,
                'attr'     => ['placeholder' => 'ex: 😟'],
            ])
            ->add('couleur', ColorType::class, [
                'label'    => 'Couleur',
                'required' => false,
            ])
            ->add('pointsStress', IntegerType::class, [
                'label' => 'Points de stress associés',
                'attr'  => ['min' => 0, 'max' => 50],
            ])
            ->add('isActive', CheckboxType::class, [
                'label'    => 'Émotion active',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Emotion::class]);
    }
}
