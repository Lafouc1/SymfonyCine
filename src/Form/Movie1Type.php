<?php

namespace App\Form;

use App\Entity\Movie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class Movie1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('original_title')
            ->add('title')
            ->add('overview')
            ->add('poster_path', 
                null, 
                [
                    'label' => 'Poster URL', 
                    'attr' => ['placeholder' => $_ENV["TMDB_URL"] ]
                ]
            )
            ->add('release_date')
            ->add('created_at')
            ->add('updated_at')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Movie::class,
        ]);
    }
}
