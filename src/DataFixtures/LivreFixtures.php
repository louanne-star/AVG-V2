<?php

namespace App\DataFixtures;

use App\Entity\Auteur;
use App\Entity\Livre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LivreFixtures extends Fixture implements DependentFixtureInterface
{
    // titre, année, nombre de pages, numéro de l'auteur
    private const LIVRES = [
        ['Les Misérables', 1862, 1488, 0],
        ['Notre-Dame de Paris', 1831, 640, 0],
        ['Les Contemplations', 1856, 480, 0],
        ['Vingt mille lieues sous les mers', 1870, 480, 1],
        ['Le Tour du monde en quatre-vingts jours', 1872, 320, 1],
        ['Voyage au centre de la Terre', 1864, 340, 1],
        ["L'Île mystérieuse", 1874, 720, 1],
        ['Le Comte de Monte-Cristo', 1844, 1300, 2],
        ['Les Trois Mousquetaires', 1844, 800, 2],
        ['Germinal', 1885, 600, 3],
        ["L'Assommoir", 1877, 520, 3],
        ['Nana', 1880, 480, 3],
        ["L'Étranger", 1942, 190, 4],
        ['La Peste', 1947, 330, 4],
        ["L'Amant", 1984, 140, 5],
        ['Moderato cantabile', 1958, 120, 5],
        ['Le Petit Prince', 1943, 96, 6],
        ['Terre des hommes', 1939, 230, 6],
        ["Le Crime de l'Orient-Express", 1934, 256, 7],
        ['Mort sur le Nil', 1937, 320, 7],
        ['Le Meurtre de Roger Ackroyd', 1926, 300, 7],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::LIVRES as [$titre, $annee, $nbPages, $indexAuteur]) {
            $livre = new Livre();
            $livre->setTitre($titre);
            $livre->setAnneeParution($annee);
            $livre->setNbPages($nbPages);
            $livre->setAuteur($this->getReference('auteur_'.$indexAuteur, Auteur::class));
            $manager->persist($livre);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [AuteurFixtures::class];
    }
}
