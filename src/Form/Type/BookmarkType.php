<?php

namespace App\Form\Type;

use App\Entity\Bookmark;
use App\Entity\MotCle;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookmarkType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('url', UrlType::class, [
                'label' => 'bookmark.form.url',
                'default_protocol' => 'https',
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'bookmark.form.commentaire',
                'required' => false,
            ])
            ->add('motCles', EntityType::class, [
                'label' => 'bookmark.form.mots_cles',
                'class' => MotCle::class,
                'choice_label' => 'libelle',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
            ])
            ->add('valider', SubmitType::class, [
                'label' => 'form.valider',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Bookmark::class,
        ]);
    }
}
