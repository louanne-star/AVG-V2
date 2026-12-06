<?php

namespace App\DataFixtures;

use App\Entity\Auteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AuteurFixtures extends Fixture
{
    public const AUTEURS = [
        ['Victor', 'Hugo'],
        ['Jules', 'Verne'],
        ['Alexandre', 'Dumas'],
        ['Émile', 'Zola'],
        ['Albert', 'Camus'],
        ['Marguerite', 'Duras'],
        ['Antoine', 'de Saint-Exupéry'],
        ['Agatha', 'Christie'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::AUTEURS as $i => [$prenom, $nom]) {
            $auteur = new Auteur();
            $auteur->setPrenom($prenom);
            $auteur->setNom($nom);
            $manager->persist($auteur);

            $this->addReference('auteur_'.$i, $auteur);
        }

        $manager->flush();
    }
}
