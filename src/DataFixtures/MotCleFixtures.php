<?php

namespace App\DataFixtures;

use App\Entity\MotCle;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MotCleFixtures extends Fixture
{
    // 25 mots-clés
    public const MOTS_CLES = [
        'symfony', 'php', 'twig', 'doctrine', 'framework',
        'documentation', 'tutoriel', 'outil', 'recherche', 'moteur',
        'code source', 'open source', 'communauté', 'actualités', 'référence',
        'apprentissage', 'sécurité', 'base de données', 'web', 'développement',
        'nouvelle-calédonie', 'association', 'restauration', 'santé', 'animaux',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::MOTS_CLES as $i => $libelle) {
            $motCle = new MotCle();
            $motCle->setLibelle($libelle);
            $manager->persist($motCle);

            // pour pouvoir les récupérer dans BookmarkFixtures
            $this->addReference('mot_cle_'.$i, $motCle);
        }

        $manager->flush();
    }
}
