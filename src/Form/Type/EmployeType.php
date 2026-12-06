<?php

namespace App\Form\Type;

use App\Entity\Employe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, ['label' => 'employe.form.prenom'])
            ->add('nom', TextType::class, ['label' => 'employe.form.nom'])
            // formulaire imbriqué
            ->add('adresse', AdresseType::class, ['label' => 'employe.form.adresse'])
            ->add('valider', SubmitType::class, ['label' => 'form.valider']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employe::class,
        ]);
    }
}
