<?php

namespace App\DataFixtures;

use App\Entity\Bookmark;
use App\Entity\MotCle;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class BookmarkFixtures extends Fixture implements DependentFixtureInterface
{
    private const BOOKMARKS = [
        ['https://www.facebook.com/lespavillonsdeugenie/', "Maison de Retraite Les Pavillons d'Eugénie"],
        ['https://spancasso.jimdofree.com/', 'Société Protectrice des Animaux'],
        ['https://mcdonalds.nc/', 'Restauration rapide NC'],
        ['https://symfony.com', 'Le grimoire PHP.'],
        ['https://www.qwant.com', 'Le radar privé.'],
        ['https://www.github.com', 'La base de données des héros.'],
        ['https://twig.symfony.com', 'La documentation du moteur de template Twig.'],
        ['https://www.doctrine-project.org', "L'ORM qui parle à la base de données à notre place."],
        ['https://www.php.net', 'Le manuel officiel du langage PHP.'],
        ['https://developer.mozilla.org', 'La référence pour HTML, CSS et JavaScript.'],
        ['https://getcomposer.org', 'Le gestionnaire de dépendances de PHP.'],
        ['https://packagist.org', 'Le catalogue des paquets installables avec Composer.'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::BOOKMARKS as [$url, $commentaire]) {
            $bookmark = new Bookmark();
            $bookmark->setUrl($url);
            $bookmark->setComment($commentaire);

            // entre 2 et 5 mots-clés au hasard
            $indices = array_rand(MotCleFixtures::MOTS_CLES, mt_rand(2, 5));
            foreach ((array) $indices as $indice) {
                $bookmark->addMotCle($this->getReference('mot_cle_'.$indice, MotCle::class));
            }

            $manager->persist($bookmark);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [MotCleFixtures::class];
    }
}
