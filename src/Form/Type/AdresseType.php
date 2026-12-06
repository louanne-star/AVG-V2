<?php

namespace App\Form\Type;

use App\Entity\Adresse;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// pas de bouton ici, il est dans EmployeType
class AdresseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rue', TextType::class, ['label' => 'employe.form.rue'])
            ->add('codePostal', TextType::class, ['label' => 'employe.form.code_postal'])
            ->add('ville', TextType::class, ['label' => 'employe.form.ville'])
            ->add('pays', TextType::class, ['label' => 'employe.form.pays']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Adresse::class,
        ]);
    }
}
