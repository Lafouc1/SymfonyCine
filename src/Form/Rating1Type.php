<?php

namespace App\Form;

use App\Entity\Movie;
use App\Entity\MovieLover;
use App\Entity\Rating;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType; 
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class Rating1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            ->add('Movie', EntityType::class, [
                'class' => Movie::class,
                'choice_label' => 'title', // 'title' est plus joli que 'id' pour l'utilisateur
            ])

            ->add('MovieLover', EntityType::class, [
                'class' => MovieLover::class,
                'choice_label' => 'firstname', // Affiche le nom d'utilisateur au lieu de l'id
            ])

            ->add('note', ChoiceType::class, [
                'choices'  => [
                    '5 Stars' => 5,
                    '4 Stars' => 4,
                    '3 Stars' => 3,
                    '2 Stars' => 2,
                    '1 Star'  => 1,
                ],
                'expanded' => true, 
                'multiple' => false,
                'label'    => 'Your note'
            ])

            ->add('rating', TextType::class, [
                'label' => 'Your rating',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Rating::class,
        ]);
    }
}