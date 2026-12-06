-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : dim. 06 déc. 2026 à 06:22
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `avengers_lou-anne`
--

-- --------------------------------------------------------

--
-- Structure de la table `adresse`
--

CREATE TABLE `adresse` (
  `id` int NOT NULL,
  `rue` varchar(255) NOT NULL,
  `code_postal` varchar(10) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `pays` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `auteur`
--

CREATE TABLE `auteur` (
  `id` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `auteur`
--

INSERT INTO `auteur` (`id`, `nom`, `prenom`, `slug`, `created_at`, `updated_at`) VALUES
(9, 'Hugo', 'Victor', 'victor-hugo', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(10, 'Verne', 'Jules', 'jules-verne', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(11, 'Dumas', 'Alexandre', 'alexandre-dumas', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(12, 'Zola', 'Émile', 'emile-zola', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(13, 'Camus', 'Albert', 'albert-camus', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(14, 'Duras', 'Marguerite', 'marguerite-duras', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(15, 'de Saint-Exupéry', 'Antoine', 'antoine-de-saint-exupery', '2026-12-06 05:37:53', '2026-12-06 05:37:53'),
(16, 'Christie', 'Agatha', 'agatha-christie', '2026-12-06 05:37:53', '2026-12-06 05:37:53');

-- --------------------------------------------------------

--
-- Structure de la table `bookmark`
--

CREATE TABLE `bookmark` (
  `id` int NOT NULL,
  `url` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `comment` longtext
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `bookmark`
--

INSERT INTO `bookmark` (`id`, `url`, `created_at`, `comment`) VALUES
(39, 'https://www.facebook.com/lespavillonsdeugenie/', '2026-12-06 05:37:53', 'Maison de Retraite Les Pavillons d\'Eugénie'),
(40, 'https://spancasso.jimdofree.com/', '2026-12-06 05:37:53', 'Société Protectrice des Animaux'),
(41, 'https://mcdonalds.nc/', '2026-12-06 05:37:53', 'Restauration rapide NC'),
(42, 'https://symfony.com', '2026-12-06 05:37:53', 'Le grimoire PHP.'),
(43, 'https://www.qwant.com', '2026-12-06 05:37:53', 'Le radar privé.'),
(44, 'https://www.github.com', '2026-12-06 05:37:53', 'La base de données des héros.'),
(45, 'https://twig.symfony.com', '2026-12-06 05:37:53', 'La documentation du moteur de template Twig.'),
(46, 'https://www.doctrine-project.org', '2026-12-06 05:37:53', 'L\'ORM qui parle à la base de données à notre place.'),
(47, 'https://www.php.net', '2026-12-06 05:37:53', 'Le manuel officiel du langage PHP.'),
(48, 'https://developer.mozilla.org', '2026-12-06 05:37:53', 'La référence pour HTML, CSS et JavaScript.'),
(49, 'https://getcomposer.org', '2026-12-06 05:37:53', 'Le gestionnaire de dépendances de PHP.'),
(50, 'https://packagist.org', '2026-12-06 05:37:53', 'Le catalogue des paquets installables avec Composer.');

-- --------------------------------------------------------

--
-- Structure de la table `bookmark_mot_cle`
--

CREATE TABLE `bookmark_mot_cle` (
  `bookmark_id` int NOT NULL,
  `mot_cle_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `bookmark_mot_cle`
--

INSERT INTO `bookmark_mot_cle` (`bookmark_id`, `mot_cle_id`) VALUES
(39, 36),
(39, 41),
(39, 47),
(40, 27),
(40, 28),
(40, 29),
(40, 33),
(40, 45),
(41, 26),
(41, 50),
(42, 28),
(42, 37),
(42, 44),
(42, 46),
(43, 29),
(43, 37),
(43, 41),
(43, 42),
(44, 28),
(44, 30),
(44, 33),
(44, 42),
(44, 45),
(45, 31),
(45, 38),
(45, 44),
(45, 50),
(46, 29),
(46, 35),
(46, 46),
(46, 47),
(46, 50),
(47, 26),
(47, 27),
(47, 33),
(47, 50),
(48, 36),
(48, 42),
(48, 45),
(48, 49),
(48, 50),
(49, 32),
(49, 37),
(49, 43),
(49, 48),
(50, 30),
(50, 34);

-- --------------------------------------------------------

--
-- Structure de la table `caillou`
--

CREATE TABLE `caillou` (
  `id` int NOT NULL,
  `photo` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `categorie` varchar(20) NOT NULL,
  `titre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `caillou`
--

INSERT INTO `caillou` (`id`, `photo`, `description`, `categorie`, `titre`) VALUES
(21, 'faune-cagou.jpg', 'Oiseau emblématique de la Nouvelle-Calédonie, le cagou n\'existe nulle part ailleurs. Gris clair, il porte une huppe qu\'il dresse lors de ses parades et pousse un cri qui ressemble à un aboiement. Il vole très peu et vit dans les forêts humides. C\'est une espèce menacée.', 'faune', 'Le cagou'),
(22, 'faune-notou.jpg', 'Le notou, ou pigeon géant, est le plus grand pigeon arboricole du monde. Endémique de la Nouvelle-Calédonie, il se nourrit de fruits sauvages et son vol bruyant s\'entend de loin dans la forêt.', 'faune', 'Le notou'),
(23, 'faune-roussette.jpg', 'Cette grande chauve-souris se nourrit de fruits et de nectar. Elle dort le jour, suspendue la tête en bas, et part chercher sa nourriture au crépuscule. En dispersant les graines, elle participe à la renaissance de la forêt.', 'faune', 'La roussette'),
(24, 'faune-gecko.jpg', 'Avec ses 35 centimètres ou plus, c\'est le plus grand gecko vivant du monde. Nocturne et arboricole, il se camoufle sur les troncs grâce à sa peau marbrée. On le trouve en Nouvelle-Calédonie et nulle part ailleurs à l\'état sauvage.', 'faune', 'Le gecko géant de Leach'),
(25, 'faune-tricot-raye.jpg', 'Serpent marin aux anneaux bleu-gris et noirs, le tricot rayé chasse les poissons dans les récifs. Il vient sur les plages pour digérer, se reposer et pondre. Son venin est puissant, mais l\'animal est très peu agressif.', 'faune', 'Le tricot rayé'),
(26, 'faune-dugong.jpg', 'Ce mammifère marin herbivore broute les herbiers du lagon. Très discret, il est vulnérable et protégé. Le lagon calédonien, qui l\'abrite, est inscrit au patrimoine mondial de l\'UNESCO.', 'faune', 'Le dugong'),
(27, 'faune-tortue.jpg', 'Elle parcourt les océans pendant des années, puis revient pondre sur les plages où elle est née. Les jeunes tortues rejoignent la mer de nuit, guidées par la lumière de l\'horizon : les éclairages artificiels peuvent les désorienter.', 'faune', 'La tortue verte'),
(28, 'faune-nautile.jpg', 'Ce cousin des pieuvres vit dans une coquille spiralée divisée en chambres, qui lui permet de monter et de descendre dans l\'eau. Il remonte de nuit vers les eaux moins profondes. Sa lignée existe depuis des centaines de millions d\'années.', 'faune', 'Le nautile'),
(29, 'flore-kaori.jpg', 'Grand conifère de la famille des araucarias, il peut atteindre une quarantaine de mètres et vivre plusieurs siècles. Il pousse dans les forêts et sur les sols pauvres du Sud. Les kaoris sont un symbole fort pour les Calédoniens.', 'flore', 'Le kaori'),
(30, 'flore-pin-colonnaire.jpg', 'Reconnaissable à sa silhouette étroite et droite, le pin colonnaire borde les plages de l\'île des Pins. Les jeunes arbres s\'inclinent souvent vers le nord. Il est devenu l\'un des symboles du paysage calédonien.', 'flore', 'Le pin colonnaire'),
(31, 'flore-niaouli.jpg', 'Arbre de la savane, le niaouli est facile à repérer grâce à son écorce blanche qui se détache en feuilles. Il résiste bien aux feux de brousse. Ses feuilles, aromatiques, servent à produire une huile essentielle.', 'flore', 'Le niaouli'),
(32, 'flore-paletuvier.jpg', 'Les palétuviers forment les mangroves, au bord des lagons. Leurs racines échasses plongent dans l\'eau salée : elles fixent la vase, freinent l\'érosion et abritent poissons et crabes.', 'flore', 'Le palétuvier'),
(33, 'flore-flamboyant.jpg', 'Originaire de Madagascar, le flamboyant couvre ses branches de fleurs rouge-orangé en fin d\'année, au début de l\'été austral. Son feuillage dense offre une ombre large : on le plante volontiers dans les villes.', 'flore', 'Le flamboyant'),
(34, 'flore-bourao.webp', 'Arbre du littoral, le bourao forme des fourrés au bord de mer et des rivières. Ses fleurs jaunes virent à l\'orangé en fanant. Son écorce fournit des fibres résistantes, utilisées pour faire des cordes.', 'flore', 'Le bourao'),
(35, 'flore-fougere.jpg', 'Dans les forêts humides, certaines fougères prennent la forme d\'un petit arbre, avec un tronc fibreux et de grandes frondes enroulées en crosse au sommet. Cette famille de plantes est l\'une des plus anciennes de la planète.', 'flore', 'La fougère arborescente'),
(36, 'flore-cocotier.jpg', 'Palmier du bord de mer, le cocotier donne des noix riches en eau et en pulpe. Son tronc souple résiste bien au vent. À Nouméa, la place centrale de la ville est plantée de cocotiers.', 'flore', 'Le cocotier');

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20261206051134', '2026-12-06 05:11:43', 137);

-- --------------------------------------------------------

--
-- Structure de la table `employe`
--

CREATE TABLE `employe` (
  `id` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `adresse_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

CREATE TABLE `livre` (
  `id` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `annee_parution` int NOT NULL,
  `nb_pages` int NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `auteur_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`id`, `titre`, `annee_parution`, `nb_pages`, `slug`, `created_at`, `updated_at`, `auteur_id`) VALUES
(22, 'Les Misérables', 1862, 1488, 'les-miserables', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 9),
(23, 'Notre-Dame de Paris', 1831, 640, 'notre-dame-de-paris', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 9),
(24, 'Les Contemplations', 1856, 480, 'les-contemplations', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 9),
(25, 'Vingt mille lieues sous les mers', 1870, 480, 'vingt-mille-lieues-sous-les-mers', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 10),
(26, 'Le Tour du monde en quatre-vingts jours', 1872, 320, 'le-tour-du-monde-en-quatre-vingts-jours', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 10),
(27, 'Voyage au centre de la Terre', 1864, 340, 'voyage-au-centre-de-la-terre', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 10),
(28, 'L\'Île mystérieuse', 1874, 720, 'l-ile-mysterieuse', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 10),
(29, 'Le Comte de Monte-Cristo', 1844, 1300, 'le-comte-de-monte-cristo', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 11),
(30, 'Les Trois Mousquetaires', 1844, 800, 'les-trois-mousquetaires', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 11),
(31, 'Germinal', 1885, 600, 'germinal', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 12),
(32, 'L\'Assommoir', 1877, 520, 'l-assommoir', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 12),
(33, 'Nana', 1880, 480, 'nana', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 12),
(34, 'L\'Étranger', 1942, 190, 'l-etranger', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 13),
(35, 'La Peste', 1947, 330, 'la-peste', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 13),
(36, 'L\'Amant', 1984, 140, 'l-amant', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 14),
(37, 'Moderato cantabile', 1958, 120, 'moderato-cantabile', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 14),
(38, 'Le Petit Prince', 1943, 96, 'le-petit-prince', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 15),
(39, 'Terre des hommes', 1939, 230, 'terre-des-hommes', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 15),
(40, 'Le Crime de l\'Orient-Express', 1934, 256, 'le-crime-de-l-orient-express', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 16),
(41, 'Mort sur le Nil', 1937, 320, 'mort-sur-le-nil', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 16),
(42, 'Le Meurtre de Roger Ackroyd', 1926, 300, 'le-meurtre-de-roger-ackroyd', '2026-12-06 05:37:53', '2026-12-06 05:37:53', 16),
(43, 'test', 2000, 667, 'test', '2026-12-06 05:49:48', '2026-12-06 05:49:48', 10);

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `mot_cle`
--

CREATE TABLE `mot_cle` (
  `id` int NOT NULL,
  `libelle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `mot_cle`
--

INSERT INTO `mot_cle` (`id`, `libelle`) VALUES
(39, 'actualités'),
(50, 'animaux'),
(41, 'apprentissage'),
(47, 'association'),
(43, 'base de données'),
(36, 'code source'),
(38, 'communauté'),
(45, 'développement'),
(29, 'doctrine'),
(31, 'documentation'),
(30, 'framework'),
(35, 'moteur'),
(46, 'nouvelle-calédonie'),
(37, 'open source'),
(33, 'outil'),
(27, 'php'),
(34, 'recherche'),
(40, 'référence'),
(48, 'restauration'),
(49, 'santé'),
(42, 'sécurité'),
(26, 'symfony'),
(32, 'tutoriel'),
(28, 'twig'),
(44, 'web');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `adresse`
--
ALTER TABLE `adresse`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `auteur`
--
ALTER TABLE `auteur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_55AB140989D9B62` (`slug`);

--
-- Index pour la table `bookmark`
--
ALTER TABLE `bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `bookmark_mot_cle`
--
ALTER TABLE `bookmark_mot_cle`
  ADD PRIMARY KEY (`bookmark_id`,`mot_cle_id`),
  ADD KEY `IDX_C24AB91192741D25` (`bookmark_id`),
  ADD KEY `IDX_C24AB911FE94535C` (`mot_cle_id`);

--
-- Index pour la table `caillou`
--
ALTER TABLE `caillou`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Index pour la table `employe`
--
ALTER TABLE `employe`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_F804D3B94DE7DC5C` (`adresse_id`);

--
-- Index pour la table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_AC634F99989D9B62` (`slug`),
  ADD KEY `IDX_AC634F9960BB6FE6` (`auteur_id`);

--
-- Index pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`);

--
-- Index pour la table `mot_cle`
--
ALTER TABLE `mot_cle`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_AF92D22AA4D60759` (`libelle`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `adresse`
--
ALTER TABLE `adresse`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `auteur`
--
ALTER TABLE `auteur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `bookmark`
--
ALTER TABLE `bookmark`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `caillou`
--
ALTER TABLE `caillou`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `employe`
--
ALTER TABLE `employe`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `livre`
--
ALTER TABLE `livre`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `mot_cle`
--
ALTER TABLE `mot_cle`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `bookmark_mot_cle`
--
ALTER TABLE `bookmark_mot_cle`
  ADD CONSTRAINT `FK_C24AB91192741D25` FOREIGN KEY (`bookmark_id`) REFERENCES `bookmark` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_C24AB911FE94535C` FOREIGN KEY (`mot_cle_id`) REFERENCES `mot_cle` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `employe`
--
ALTER TABLE `employe`
  ADD CONSTRAINT `FK_F804D3B94DE7DC5C` FOREIGN KEY (`adresse_id`) REFERENCES `adresse` (`id`);

--
-- Contraintes pour la table `livre`
--
ALTER TABLE `livre`
  ADD CONSTRAINT `FK_AC634F9960BB6FE6` FOREIGN KEY (`auteur_id`) REFERENCES `auteur` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
