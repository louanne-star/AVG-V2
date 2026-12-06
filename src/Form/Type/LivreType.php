<?php

namespace App\Form\Type;

use App\Entity\Auteur;
use App\Entity\Livre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LivreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'livre.form.titre'])
            ->add('anneeParution', IntegerType::class, ['label' => 'livre.form.annee'])
            ->add('nbPages', IntegerType::class, ['label' => 'livre.form.nb_pages'])
            // liste déroulante des auteurs (utilise __toString de Auteur)
            ->add('auteur', EntityType::class, [
                'label' => 'livre.form.auteur',
                'class' => Auteur::class,
                'placeholder' => 'livre.form.auteur_placeholder',
            ])
            ->add('valider', SubmitType::class, ['label' => 'form.valider']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livre::class,
        ]);
    }
}
