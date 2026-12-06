<?php

namespace App\DataFixtures;

use App\Entity\Caillou;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CaillouFixtures extends Fixture
{
    // catégorie, titre, photo, texte
    private const CAILLOUX = [
        [Caillou::FAUNE, 'Le cagou', 'faune-cagou.jpg',
            "Oiseau emblématique de la Nouvelle-Calédonie, le cagou n'existe nulle part ailleurs. Gris clair, il porte une huppe qu'il dresse lors de ses parades et pousse un cri qui ressemble à un aboiement. Il vole très peu et vit dans les forêts humides. C'est une espèce menacée."],
        [Caillou::FAUNE, 'Le notou', 'faune-notou.jpg',
            "Le notou, ou pigeon géant, est le plus grand pigeon arboricole du monde. Endémique de la Nouvelle-Calédonie, il se nourrit de fruits sauvages et son vol bruyant s'entend de loin dans la forêt."],
        [Caillou::FAUNE, 'La roussette', 'faune-roussette.jpg',
            "Cette grande chauve-souris se nourrit de fruits et de nectar. Elle dort le jour, suspendue la tête en bas, et part chercher sa nourriture au crépuscule. En dispersant les graines, elle participe à la renaissance de la forêt."],
        [Caillou::FAUNE, 'Le gecko géant de Leach', 'faune-gecko.jpg',
            "Avec ses 35 centimètres ou plus, c'est le plus grand gecko vivant du monde. Nocturne et arboricole, il se camoufle sur les troncs grâce à sa peau marbrée. On le trouve en Nouvelle-Calédonie et nulle part ailleurs à l'état sauvage."],
        [Caillou::FAUNE, 'Le tricot rayé', 'faune-tricot-raye.jpg',
            "Serpent marin aux anneaux bleu-gris et noirs, le tricot rayé chasse les poissons dans les récifs. Il vient sur les plages pour digérer, se reposer et pondre. Son venin est puissant, mais l'animal est très peu agressif."],
        [Caillou::FAUNE, 'Le dugong', 'faune-dugong.jpg',
            "Ce mammifère marin herbivore broute les herbiers du lagon. Très discret, il est vulnérable et protégé. Le lagon calédonien, qui l'abrite, est inscrit au patrimoine mondial de l'UNESCO."],
        [Caillou::FAUNE, 'La tortue verte', 'faune-tortue.jpg',
            "Elle parcourt les océans pendant des années, puis revient pondre sur les plages où elle est née. Les jeunes tortues rejoignent la mer de nuit, guidées par la lumière de l'horizon : les éclairages artificiels peuvent les désorienter."],
        [Caillou::FAUNE, 'Le nautile', 'faune-nautile.jpg',
            "Ce cousin des pieuvres vit dans une coquille spiralée divisée en chambres, qui lui permet de monter et de descendre dans l'eau. Il remonte de nuit vers les eaux moins profondes. Sa lignée existe depuis des centaines de millions d'années."],

        [Caillou::FLORE, 'Le kaori', 'flore-kaori.jpg',
            "Grand conifère de la famille des araucarias, il peut atteindre une quarantaine de mètres et vivre plusieurs siècles. Il pousse dans les forêts et sur les sols pauvres du Sud. Les kaoris sont un symbole fort pour les Calédoniens."],
        [Caillou::FLORE, 'Le pin colonnaire', 'flore-pin-colonnaire.jpg',
            "Reconnaissable à sa silhouette étroite et droite, le pin colonnaire borde les plages de l'île des Pins. Les jeunes arbres s'inclinent souvent vers le nord. Il est devenu l'un des symboles du paysage calédonien."],
        [Caillou::FLORE, 'Le niaouli', 'flore-niaouli.jpg',
            "Arbre de la savane, le niaouli est facile à repérer grâce à son écorce blanche qui se détache en feuilles. Il résiste bien aux feux de brousse. Ses feuilles, aromatiques, servent à produire une huile essentielle."],
        [Caillou::FLORE, 'Le palétuvier', 'flore-paletuvier.jpg',
            "Les palétuviers forment les mangroves, au bord des lagons. Leurs racines échasses plongent dans l'eau salée : elles fixent la vase, freinent l'érosion et abritent poissons et crabes."],
        [Caillou::FLORE, 'Le flamboyant', 'flore-flamboyant.jpg',
            "Originaire de Madagascar, le flamboyant couvre ses branches de fleurs rouge-orangé en fin d'année, au début de l'été austral. Son feuillage dense offre une ombre large : on le plante volontiers dans les villes."],
        [Caillou::FLORE, 'Le bourao', 'flore-bourao.webp',
            "Arbre du littoral, le bourao forme des fourrés au bord de mer et des rivières. Ses fleurs jaunes virent à l'orangé en fanant. Son écorce fournit des fibres résistantes, utilisées pour faire des cordes."],
        [Caillou::FLORE, 'La fougère arborescente', 'flore-fougere.jpg',
            "Dans les forêts humides, certaines fougères prennent la forme d'un petit arbre, avec un tronc fibreux et de grandes frondes enroulées en crosse au sommet. Cette famille de plantes est l'une des plus anciennes de la planète."],
        [Caillou::FLORE, 'Le cocotier', 'flore-cocotier.jpg',
            "Palmier du bord de mer, le cocotier donne des noix riches en eau et en pulpe. Son tronc souple résiste bien au vent. À Nouméa, la place centrale de la ville est plantée de cocotiers."],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::CAILLOUX as [$categorie, $titre, $photo, $description]) {
            $caillou = new Caillou();
            $caillou->setCategorie($categorie);
            $caillou->setTitre($titre);
            $caillou->setPhoto($photo);
            $caillou->setDescription($description);
            $manager->persist($caillou);
        }

        $manager->flush();
    }
}
