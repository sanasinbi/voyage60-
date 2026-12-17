-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 15 déc. 2026 à 14:37
-- Version du serveur : 10.11.19-MariaDB
-- Version de PHP : 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `voyage60`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id_avis` int(11) NOT NULL,
  `note` tinyint(4) NOT NULL,
  `commentaire` text DEFAULT NULL,
  `date_avis` date NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_circuit` int(11) NOT NULL
) ;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id_avis`, `note`, `commentaire`, `date_avis`, `id_client`, `id_circuit`) VALUES
(1, 5, 'Un guide aux petits soins et un rythme parfait. Je me suis sentie en sécurité du début à la fin.', '2026-06-20', 4, 7),
(2, 5, 'Des repas délicieux et une organisation sans faille. Un vrai bonheur du premier au dernier jour.', '2026-10-15', 6, 8),
(3, 4, 'Hôtels confortables et étapes courtes, exactement ce qu\'il nous fallait. Nous repartirons.', '2026-06-22', 5, 7),
(4, 4, 'Très bonne ambiance dans le groupe, Michel et moi avons fait de belles rencontres.', '2026-10-18', 7, 8),
(5, 3, NULL, '2026-10-20', 7, 8);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `nom_categorie` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `nom_categorie`, `description`) VALUES
(1, 'Plage', 'Séjours détente en bord de mer'),
(2, 'Relaxation & Spa', 'Cures et moments de bien-être'),
(3, 'Pet-friendly', 'Voyagez avec votre compagnon'),
(4, 'Culinaire', 'Saveurs et spécialités locales');

-- --------------------------------------------------------

--
-- Structure de la table `circuit`
--

CREATE TABLE `circuit` (
  `id_circuit` int(11) NOT NULL,
  `libelle` varchar(150) NOT NULL,
  `lieu` varchar(150) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `duree` int(11) NOT NULL COMMENT 'durée en jours',
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `id_transport` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `circuit`
--

INSERT INTO `circuit` (`id_circuit`, `libelle`, `lieu`, `prix`, `duree`, `description`, `image`, `id_transport`) VALUES
(1, 'Douceur de la Provence', 'Provence', 900.00, 7, NULL, 'circuit-1.jpeg', 1),
(2, 'Côte d\'Azur en sérénité', 'Nice', 1000.00, 6, NULL, 'circuit-2.jpeg', 1),
(3, 'Escapade en Bretagne', 'Bretagne', 990.00, 5, NULL, 'circuit-3.jpeg', 1),
(4, 'Cure thermale à budapest', 'Budapest', 1200.00, 5, 'Cinq jours de cure thermale au cœur de Budapest, la ville des bains. Bains chauds, balades au bord du Danube et visites sans fatigue, accompagnés d\'un guide dédié.', 'circuit-4.jpg', 3),
(5, 'Saveurs d\'Alsace', 'Alsace', 1090.00, 5, NULL, 'circuit-5.jpg', 1),
(6, 'Détente en Thaïlande', 'Thaïlande', 2500.00, 10, 'Dix jours pour se ressourcer entre les temples de Bangkok et les plages de Phuket. Un rythme doux, des hôtels confortables, des moments de détente et un guide dédié à vos côtés.', 'circuit-6.webp', 3),
(7, 'Randonnée douce dans les Alpes', 'Alpes', 1390.00, 6, NULL, 'circuit-7.jpeg', 1),
(8, 'Gastronomie en Toscane', 'Toscane', 1790.00, 8, NULL, 'circuit-8.jpg', 3),
(9, 'Cure thermale à Vichy', 'Vichy', 1190.00, 7, NULL, 'circuit-9.webp', 2),
(10, 'Détente à Biarritz', 'Biarritz', 1350.00, 6, NULL, 'circuit-10.jpg', 2),
(21, 'test3', 'Teast3', 23.00, 3, NULL, 'circuit-21.webp', 1);

-- --------------------------------------------------------

--
-- Structure de la table `circuit_categorie`
--

CREATE TABLE `circuit_categorie` (
  `id_circuit` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `circuit_categorie`
--

INSERT INTO `circuit_categorie` (`id_circuit`, `id_categorie`) VALUES
(1, 4),
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 3),
(4, 2),
(5, 3),
(5, 4),
(6, 1),
(6, 2),
(6, 4),
(7, 3),
(8, 4),
(9, 2),
(10, 1),
(10, 2);

-- --------------------------------------------------------

--
-- Structure de la table `contact_message`
--

CREATE TABLE `contact_message` (
  `id_message` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `sujet` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp(),
  `traite` tinyint(1) NOT NULL DEFAULT 0,
  `id_utilisateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact_message`
--

INSERT INTO `contact_message` (`id_message`, `nom`, `email`, `telephone`, `sujet`, `message`, `date_envoi`, `traite`, `id_utilisateur`) VALUES
(1, 'Monique Durand', 'monique@example.fr', NULL, 'Une question sur un circuit', 'blablablaaaaaaaaaaaaa', '2026-12-14 10:38:08', 1, 4),
(2, 'Sanaa Aarouchi', 'sanaa.aarouchi@gmail.com', '+33767944588', 'Autre demande', 'BLAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA', '2026-12-14 14:09:27', 0, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `groupe`
--

CREATE TABLE `groupe` (
  `id_groupe` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `numero_whatsapp` varchar(20) DEFAULT NULL,
  `id_guide` int(11) NOT NULL,
  `id_circuit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `groupe`
--

INSERT INTO `groupe` (`id_groupe`, `libelle`, `date_debut`, `date_fin`, `numero_whatsapp`, `id_guide`, `id_circuit`) VALUES
(1, 'Provence - Mai 2027', '2027-05-10', '2027-05-16', '+33600000011', 2, 1),
(2, 'Nice - Mars 2027', '2027-03-15', '2027-03-20', '+33600000012', 3, 2),
(3, 'Bretagne - Juin 2027', '2027-06-07', '2027-06-11', '+33600000013', 2, 3),
(4, 'Budapest - Avril 2027', '2027-04-12', '2027-04-16', '+33600000014', 3, 4),
(5, 'Alsace - Janvier 2027', '2027-01-18', '2027-01-22', '+33600000015', 2, 5),
(6, 'Thaïlande - Septembre 2027', '2027-09-13', '2027-09-22', '+33600000016', 3, 6),
(7, 'Alpes - Juin 2026', '2026-06-08', '2026-06-13', '+33600000017', 2, 7),
(8, 'Toscane - Octobre 2026', '2026-10-05', '2026-10-12', '+33600000018', 3, 8),
(9, 'Thaïlande - Novembre 2027', '2027-11-08', '2027-11-17', '+33600000019', 3, 6),
(11, 'Provence - Septembre 2026', '2026-09-14', '2026-09-20', '+33600000019', 2, 1),
(12, 'Vichy - Avril 2027', '2027-04-12', '2027-04-18', '+33600000014', 3, 9),
(13, 'Biarritz - Septembre 2027', '2027-09-13', '2027-09-18', '+33600000016', 3, 10),
(14, 'Alpes - Décembre 2026', '2026-12-07', '2026-12-20', '+33600000017', 2, 7),
(15, 'Budapest - Décembre 2026', '2026-12-27', '2026-12-31', '+33600000014', 3, 4),
(17, 'budapest Février', '2027-02-09', '2027-02-13', NULL, 2, 4),
(21, 'Normandie - Juin 2026', '2026-06-15', '2026-06-20', '+33600000021', 2, 1),
(22, 'Bretagne - Juillet 2026', '2026-07-06', '2026-07-11', '+33600000022', 3, 2),
(23, 'Alsace - Août 2026', '2026-08-10', '2026-08-14', '+33600000023', 2, 3),
(24, 'Biarritz - Novembre 2026', '2026-11-09', '2026-11-14', '+33600000024', 3, 4),
(25, 'Nice - Décembre 2026', '2026-12-12', '2026-12-18', '+33600000025', 3, 2),
(26, 'Provence - Mars 2027', '2027-03-08', '2027-03-14', '+33600000026', 2, 1),
(27, 'Bretagne - Mai 2027', '2027-05-03', '2027-05-07', '+33600000027', 3, 3),
(28, 'Toscane - Juillet 2027', '2027-07-12', '2027-07-19', '+33600000028', 2, 4);

-- --------------------------------------------------------

--
-- Structure de la table `incident`
--

CREATE TABLE `incident` (
  `id_incident` int(11) NOT NULL,
  `type_incident` varchar(50) NOT NULL,
  `portee` enum('collectif','individuel') NOT NULL DEFAULT 'collectif',
  `id_client_concerne` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date_signalement` date NOT NULL,
  `statut_traitement` varchar(30) NOT NULL,
  `reponse_admin` text DEFAULT NULL,
  `date_maj_admin` datetime DEFAULT NULL,
  `id_guide` int(11) NOT NULL,
  `id_groupe` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `incident`
--

INSERT INTO `incident` (`id_incident`, `type_incident`, `portee`, `id_client_concerne`, `description`, `date_signalement`, `statut_traitement`, `reponse_admin`, `date_maj_admin`, `id_guide`, `id_groupe`) VALUES
(1, 'Retard', 'collectif', NULL, 'Autocar arrivé avec 30 minutes de retard à l\'étape de midi.', '2026-06-10', 'Résolu', 'je le contacte de suite', '2026-12-11 10:28:27', 2, 7),
(2, 'Médical / santé', 'individuel', 5, 'testtest', '2026-12-10', 'Signalé', NULL, NULL, 2, 14),
(3, 'Médical / santé', 'individuel', 5, 'Allérgie fruit de mère', '2026-12-11', 'En cours de traitement', 'ok pas de fruits de mère', '2026-12-11 10:46:56', 2, 14),
(4, 'Retard', 'collectif', NULL, 'youssef est hors ligne mode avion', '2026-12-14', 'Signalé', NULL, NULL, 2, 17),
(5, 'Médical / santé', 'individuel', 4, 'asthme', '2026-12-15', 'En cours de traitement', NULL, '2026-12-15 12:10:06', 2, 14);

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id_paiement` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `date_paiement` date DEFAULT NULL,
  `moyen_paiement` varchar(30) NOT NULL,
  `statut_paiement` varchar(30) NOT NULL DEFAULT 'À régler',
  `id_reservation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id_paiement`, `montant`, `date_paiement`, `moyen_paiement`, `statut_paiement`, `id_reservation`) VALUES
(1, 1390.00, '2026-04-22', 'Carte bancaire', 'Payé', 1),
(2, 1390.00, '2026-04-27', 'Virement', 'Payé', 2),
(3, 1790.00, '2026-07-04', 'Chèque', 'Payé', 3),
(4, 1790.00, '2026-07-12', 'Carte bancaire', 'Payé', 4),
(5, 1190.00, '2026-11-27', 'Virement', 'Payé', 6),
(6, 1200.00, '2026-12-11', 'Carte bancaire', 'Payé', 11),
(7, 1000.00, NULL, 'Virement', 'À régler', 12),
(8, 2500.00, '2026-12-14', 'Carte bancaire', 'Payé', 19),
(9, 1200.00, '2026-12-15', 'Carte bancaire', 'Payé', 20),
(10, 2500.00, '2026-12-15', 'Carte bancaire', 'À rembourser', 21);

-- --------------------------------------------------------

--
-- Structure de la table `presence`
--

CREATE TABLE `presence` (
  `id_presence` int(11) NOT NULL,
  `id_groupe` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `date_appel` date NOT NULL,
  `statut` enum('present','absent') NOT NULL DEFAULT 'present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `presence`
--

INSERT INTO `presence` (`id_presence`, `id_groupe`, `id_utilisateur`, `date_appel`, `statut`) VALUES
(1, 14, 4, '2026-12-10', 'present'),
(2, 14, 5, '2026-12-10', 'present'),
(3, 14, 4, '2026-12-12', 'present'),
(4, 14, 5, '2026-12-12', 'present'),
(5, 14, 6, '2026-12-12', 'present'),
(6, 14, 7, '2026-12-12', 'present'),
(7, 14, 8, '2026-12-12', 'absent'),
(8, 14, 9, '2026-12-12', 'absent'),
(9, 14, 10, '2026-12-12', 'absent'),
(10, 14, 4, '2026-12-11', 'present'),
(11, 14, 5, '2026-12-11', 'present'),
(12, 14, 6, '2026-12-11', 'present'),
(13, 14, 7, '2026-12-11', 'present'),
(14, 14, 8, '2026-12-11', 'absent'),
(15, 14, 9, '2026-12-11', 'absent'),
(16, 14, 10, '2026-12-11', 'present'),
(17, 14, 4, '2026-12-14', 'present'),
(18, 14, 5, '2026-12-14', 'present'),
(19, 14, 7, '2026-12-14', 'present'),
(20, 14, 8, '2026-12-14', 'absent'),
(21, 14, 9, '2026-12-14', 'present'),
(22, 14, 10, '2026-12-14', 'present');

-- --------------------------------------------------------

--
-- Structure de la table `programme_jour`
--

CREATE TABLE `programme_jour` (
  `id_programme` int(11) NOT NULL,
  `id_circuit` int(11) NOT NULL,
  `numero_jour` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `programme_jour`
--

INSERT INTO `programme_jour` (`id_programme`, `id_circuit`, `numero_jour`, `titre`, `description`) VALUES
(1, 4, 1, 'Arrivée à Budapest', 'Accueil par votre guide, installation à l\'hôtel et première balade tranquille au bord du Danube.'),
(2, 4, 2, 'Les bains Széchenyi', 'Matinée de cure thermale dans le célèbre complexe de bains Széchenyi : bassins chauds en plein air, détente et massage facultatif.'),
(3, 4, 3, 'Buda et son château', 'Montée en funiculaire vers le quartier du château, visite du Bastion des Pêcheurs et de l\'église Matthias, vues sur le Danube.'),
(4, 4, 4, 'Bains Gellért et croisière', 'Matinée de détente aux bains Gellért, puis croisière commentée sur le Danube en fin de journée.'),
(5, 4, 5, 'Marché central et retour', 'Visite du Grand Marché, temps libre pour les souvenirs, puis transfert vers l\'aéroport.'),
(6, 6, 1, 'Arrivée à Bangkok', 'Accueil à l\'aéroport par votre guide, transfert à l\'hôtel, installation et dîner de bienvenue.'),
(7, 6, 2, 'Bangkok, temples et fleuve', 'Visite à pas lents du temple Wat Pho et de son Bouddha couché, puis promenade en bateau sur le fleuve Chao Phraya.'),
(8, 6, 3, 'Ayutthaya, l\'ancienne capitale', 'Journée dans la cité historique d\'Ayutthaya : ruines, temples et déjeuner local, en autocar confortable.'),
(9, 6, 4, 'Envol pour Phuket', 'Vol intérieur, transfert à l\'hôtel en bord de mer et après-midi libre pour se reposer.'),
(10, 6, 5, 'Détente sur la plage', 'Matinée à la plage, puis massage thaï traditionnel en fin d\'après-midi.'),
(11, 6, 6, 'Baie de Phang Nga', 'Excursion en bateau parmi les îlots calcaires de la baie, baignade facultative.'),
(12, 6, 7, 'Cuisine thaïe', 'Atelier de cuisine avec un chef local, puis dégustation du déjeuner que vous avez préparé.'),
(13, 6, 8, 'Journée bien-être', 'Piscine, hammam et temps libre pour profiter pleinement de l\'hôtel.'),
(14, 6, 9, 'Vieille ville de Phuket', 'Balade dans les ruelles colorées de Phuket Town, marché et temps libre pour les souvenirs.'),
(15, 6, 10, 'Retour', 'Dernier petit-déjeuner, transfert à l\'aéroport et vol retour.');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL,
  `date_reservation` date NOT NULL,
  `statut_reservation` varchar(30) NOT NULL,
  `justificatif` varchar(255) DEFAULT NULL,
  `id_groupe` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL COMMENT 'le client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `date_reservation`, `statut_reservation`, `justificatif`, `id_groupe`, `id_utilisateur`) VALUES
(1, '2026-04-20', 'Validée', 'justif_durand.pdf', 7, 4),
(2, '2026-04-25', 'Validée', 'justif_martin.pdf', 7, 5),
(3, '2026-07-02', 'Validée', 'justif_leroy.pdf', 8, 6),
(4, '2026-07-10', 'Validée', 'justif_bernard.pdf', 8, 7),
(5, '2026-11-20', 'En attente', 'justif_petit.pdf', 2, 8),
(6, '2026-11-25', 'Validée', 'justif_durand2.pdf', 4, 4),
(7, '2026-12-01', 'Annulée', NULL, 1, 5),
(8, '2026-12-10', 'Annulée', 'justif_4_ca54dae6276faf67.pdf', 6, 4),
(9, '2026-12-11', 'En attente', 'justif_4_82cc982e4e5257e2.pdf', 6, 4),
(10, '2026-12-11', 'Annulée', 'justif_4_b17f6988fe1fead9.pdf', 9, 4),
(11, '2026-12-11', 'En attente', 'justif_7_d5fe64dad3d9f3e1.pdf', 4, 7),
(12, '2026-12-14', 'En attente', 'justif_4_67f7f03eb08b2066.pdf', 2, 4),
(13, '2026-11-05', 'Validée', 'justif_bernard_alpes.pdf', 14, 7),
(14, '2026-11-08', 'Validée', 'justif_petit_alpes.pdf', 14, 8),
(15, '2026-11-12', 'Refusée', 'justif_morel_alpes.pdf', 14, 9),
(16, '2026-11-15', 'Validée', 'justif_garnier_alpes.pdf', 14, 10),
(17, '2026-04-20', 'Validée', 'justif_durand.pdf', 14, 4),
(18, '2026-04-25', 'Validée', 'justif_martin.pdf', 14, 5),
(19, '2026-12-14', 'Validée', 'justif_4_738185d58a48645e.pdf', 9, 4),
(20, '2026-12-15', 'Refusée', 'justif_18_1a17b7cc3bb81ce6.pdf', 15, 18),
(21, '2026-12-15', 'Annulée', 'justif_18_5720aecde48207cf.pdf', 9, 18),
(22, '2026-11-12', 'Validée', 'justif_resa_14_01.pdf', 14, 20),
(23, '2026-11-15', 'Validée', 'justif_resa_14_02.pdf', 14, 21),
(24, '2026-11-18', 'Validée', 'justif_resa_14_03.pdf', 14, 22),
(25, '2026-11-22', 'Validée', 'justif_resa_14_04.pdf', 14, 23),
(26, '2026-11-25', 'En attente', 'justif_resa_14_05.pdf', 14, 24),
(27, '2026-11-28', 'Validée', 'justif_resa_14_06.pdf', 14, 25),
(28, '2026-08-20', 'Validée', 'justif_resa_08_07.pdf', 8, 26),
(29, '2026-08-24', 'Validée', 'justif_resa_08_08.pdf', 8, 27),
(30, '2026-08-29', 'Annulée', 'justif_resa_08_09.pdf', 8, 28),
(31, '2026-09-02', 'Validée', 'justif_resa_08_10.pdf', 8, 29),
(32, '2026-09-05', 'Refusée', 'justif_resa_08_11.pdf', 8, 30),
(33, '2026-07-18', 'Validée', 'justif_resa_11_12.pdf', 11, 31),
(34, '2026-07-22', 'Validée', 'justif_resa_11_13.pdf', 11, 32),
(35, '2026-07-26', 'Validée', 'justif_resa_11_14.pdf', 11, 33),
(36, '2026-08-01', 'Annulée', 'justif_resa_11_15.pdf', 11, 34),
(37, '2026-04-10', 'Validée', 'justif_resa_07_16.pdf', 7, 35),
(38, '2026-04-14', 'Validée', 'justif_resa_07_17.pdf', 7, 36),
(39, '2026-04-19', 'Validée', 'justif_resa_07_18.pdf', 7, 37),
(40, '2026-04-23', 'Refusée', 'justif_resa_07_19.pdf', 7, 38),
(41, '2026-04-27', 'Validée', 'justif_resa_07_20.pdf', 7, 39);

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `libelle_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id_role`, `libelle_role`) VALUES
(1, 'client'),
(2, 'guide'),
(3, 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `transport`
--

CREATE TABLE `transport` (
  `id_transport` int(11) NOT NULL,
  `vehicule` varchar(50) NOT NULL,
  `marque` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transport`
--

INSERT INTO `transport` (`id_transport`, `vehicule`, `marque`) VALUES
(1, 'Autocar', 'Mercedes'),
(2, 'Train', 'SNCF'),
(3, 'Avion + autocar', 'Air France');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `contact_urgence_nom` varchar(100) DEFAULT NULL,
  `contact_urgence_tel` varchar(20) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `id_role` int(11) NOT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mdp`, `tel`, `contact_urgence_nom`, `contact_urgence_tel`, `date_naissance`, `id_role`, `email_verified`) VALUES
(1, 'Administrateur', 'Agence', 'admin@agence60.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0100000000', NULL, NULL, '1985-03-12', 3, 1),
(2, 'Lefèvre', 'Thomas', 'guide1@agence60.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0600000001', NULL, NULL, '1990-07-21', 2, 1),
(3, 'Moreau', 'Camille', 'guide2@agence60.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0600000002', NULL, NULL, '1988-11-05', 2, 1),
(4, 'Durande', 'Monique', 'monique@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0611111111', 'Claire Durand', '0671111111', '1955-04-18', 1, 1),
(5, 'Martin', 'Jean-Pierre', 'jp@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0622222222', 'Sophie Martin', '0672222222', '1952-09-30', 1, 1),
(6, 'Leroy', 'Françoise', 'francoise@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0633333333', 'Paul Leroy', '0673333333', '1958-01-25', 1, 1),
(7, 'Bernard', 'Michel', 'michel@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0644444444', 'Hélène Bernard', '0674444444', '1950-06-14', 1, 1),
(8, 'Petit', 'Odile', 'odile@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0655555555', 'Marc Petit', '0675555555', '1961-12-03', 1, 1),
(9, 'Morel', 'Gérard', 'gerard.morel@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0666666666', 'Lucie Morel', '0676666666', '1954-02-14', 1, 1),
(10, 'Garnier', 'Simone', 'simone.garnier@example.fr', '$2y$10$mVsr4b7GE9M3SCf0EwoWbOlO9p13iqJYdJPm4QIoW7r61S3L/pJ1O', '0677777777', 'Henri Garnier', '0678888888', '1957-08-23', 1, 1),
(12, 'Test', 'Neila', 'guidemaroc@gmail.com', '$2y$12$oYO.bKVc2yJ8nRqUB0CAx.6LrG9O3dwwv6LTUh1eR1S6gQV9o4HU6', NULL, NULL, NULL, NULL, 2, 1),
(16, 'gamer', 'YOYOX', 'gamer@gmail.com', '$2y$12$oQcYJbQbdghVwoq6R0kIRuuLk7ii./BR9T9rLzHczqd3lecZWcFuG', '12345678', NULL, NULL, NULL, 2, 1),
(17, 'yahya cherif', 'neila', 'neilapubs@gmail.com', '$2y$12$koi1XBm.nFCZU2Rnr0FYLO01uP6i71v33V6MsaYUlI7G.O3uFg4Ai', '0767944588', 'maman', '0767944588', '2026-12-03', 1, 0),
(18, 'Aarouchi', 'Sanaa', 'Sanaa.aarouchi@gmail.com', '$2y$12$w2P4bqEhCQLiUiCRrMXQ1.QaNNU5Fut.ClCucVY3WmnPcri/SpZoy', '0767944588', 'Youssef', '0767944588', '2026-12-03', 1, 1),
(20, 'Moreau', 'Henri', 'henri.moreau60@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345601', 'Claire Moreau', '+33612345611', '1956-03-14', 1, 1),
(21, 'Laurent', 'Monique', 'monique.laurent@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345602', 'Paul Laurent', '+33612345612', '1958-07-22', 1, 1),
(22, 'Simon', 'Bernard', 'bernard.simon@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345603', 'Hélène Simon', '+33612345613', '1954-11-05', 1, 1),
(23, 'Michel', 'Françoise', 'francoise.michel@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345604', 'Luc Michel', '+33612345614', '1960-01-19', 1, 1),
(24, 'Garcia', 'Jean-Pierre', 'jp.garcia@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345605', 'Maria Garcia', '+33612345615', '1955-09-30', 1, 1),
(25, 'David', 'Nicole', 'nicole.david@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345606', 'Marc David', '+33612345616', '1959-04-12', 1, 1),
(26, 'Bertrand', 'Jacques', 'jacques.bertrand@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345607', 'Anne Bertrand', '+33612345617', '1953-06-28', 1, 1),
(27, 'Roux', 'Chantal', 'chantal.roux@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345608', 'Yves Roux', '+33612345618', '1961-02-09', 1, 1),
(28, 'Vincent', 'Patrick', 'patrick.vincent@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345609', 'Sophie Vincent', '+33612345619', '1957-12-03', 1, 1),
(29, 'Fournier', 'Martine', 'martine.fournier@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345610', 'Alain Fournier', '+33612345620', '1956-08-17', 1, 1),
(30, 'Morel', 'Daniel', 'daniel.morel@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345621', 'Brigitte Morel', '+33612345631', '1952-10-25', 1, 1),
(31, 'Girard', 'Sylvie', 'sylvie.girard@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345622', 'Éric Girard', '+33612345632', '1962-05-11', 1, 1),
(32, 'Andre', 'Philippe', 'philippe.andre@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345623', 'Valérie André', '+33612345633', '1958-01-07', 1, 1),
(33, 'Lefevre', 'Catherine', 'catherine.lefevre@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345624', 'Denis Lefèvre', '+33612345634', '1959-11-21', 1, 1),
(34, 'Mercier', 'Christian', 'christian.mercier@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345625', 'Pascale Mercier', '+33612345635', '1955-03-04', 1, 1),
(35, 'Dupont', 'Christine', 'christine.dupont@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345626', 'Gérard Dupont', '+33612345636', '1960-07-16', 1, 1),
(36, 'Lambert', 'Michel', 'michel.lambert@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345627', 'Dominique Lambert', '+33612345637', '1954-04-29', 1, 1),
(37, 'Bonnet', 'Annie', 'annie.bonnet@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345628', 'Roger Bonnet', '+33612345638', '1957-09-12', 1, 1),
(38, 'Francois', 'Guy', 'guy.francois@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345629', 'Jeanne François', '+33612345639', '1953-12-18', 1, 1),
(39, 'Martinez', 'Josiane', 'josiane.martinez@exemple.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+33612345630', 'Robert Martinez', '+33612345640', '1961-06-02', 1, 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id_avis`),
  ADD KEY `fk_avis_client` (`id_client`),
  ADD KEY `fk_avis_circuit` (`id_circuit`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Index pour la table `circuit`
--
ALTER TABLE `circuit`
  ADD PRIMARY KEY (`id_circuit`),
  ADD KEY `fk_circuit_transport` (`id_transport`);

--
-- Index pour la table `circuit_categorie`
--
ALTER TABLE `circuit_categorie`
  ADD PRIMARY KEY (`id_circuit`,`id_categorie`),
  ADD KEY `fk_cc_categorie` (`id_categorie`);

--
-- Index pour la table `contact_message`
--
ALTER TABLE `contact_message`
  ADD PRIMARY KEY (`id_message`),
  ADD KEY `fk_contact_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `groupe`
--
ALTER TABLE `groupe`
  ADD PRIMARY KEY (`id_groupe`),
  ADD KEY `fk_groupe_guide` (`id_guide`),
  ADD KEY `fk_groupe_circuit` (`id_circuit`);

--
-- Index pour la table `incident`
--
ALTER TABLE `incident`
  ADD PRIMARY KEY (`id_incident`),
  ADD KEY `fk_incident_guide` (`id_guide`),
  ADD KEY `fk_incident_groupe` (`id_groupe`),
  ADD KEY `fk_incident_client` (`id_client_concerne`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id_paiement`),
  ADD UNIQUE KEY `id_reservation` (`id_reservation`);

--
-- Index pour la table `presence`
--
ALTER TABLE `presence`
  ADD PRIMARY KEY (`id_presence`),
  ADD UNIQUE KEY `uq_presence_groupe_user_date` (`id_groupe`,`id_utilisateur`,`date_appel`),
  ADD KEY `fk_presence_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `programme_jour`
--
ALTER TABLE `programme_jour`
  ADD PRIMARY KEY (`id_programme`),
  ADD UNIQUE KEY `uq_circuit_jour` (`id_circuit`,`numero_jour`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `fk_reservation_groupe` (`id_groupe`),
  ADD KEY `fk_reservation_client` (`id_utilisateur`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

--
-- Index pour la table `transport`
--
ALTER TABLE `transport`
  ADD PRIMARY KEY (`id_transport`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_utilisateur_role` (`id_role`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id_avis` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `circuit`
--
ALTER TABLE `circuit`
  MODIFY `id_circuit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `contact_message`
--
ALTER TABLE `contact_message`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `groupe`
--
ALTER TABLE `groupe`
  MODIFY `id_groupe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `incident`
--
ALTER TABLE `incident`
  MODIFY `id_incident` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id_paiement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `presence`
--
ALTER TABLE `presence`
  MODIFY `id_presence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `programme_jour`
--
ALTER TABLE `programme_jour`
  MODIFY `id_programme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT pour la table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `transport`
--
ALTER TABLE `transport`
  MODIFY `id_transport` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `fk_avis_circuit` FOREIGN KEY (`id_circuit`) REFERENCES `circuit` (`id_circuit`),
  ADD CONSTRAINT `fk_avis_client` FOREIGN KEY (`id_client`) REFERENCES `utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `circuit`
--
ALTER TABLE `circuit`
  ADD CONSTRAINT `fk_circuit_transport` FOREIGN KEY (`id_transport`) REFERENCES `transport` (`id_transport`);

--
-- Contraintes pour la table `circuit_categorie`
--
ALTER TABLE `circuit_categorie`
  ADD CONSTRAINT `fk_cc_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`),
  ADD CONSTRAINT `fk_cc_circuit` FOREIGN KEY (`id_circuit`) REFERENCES `circuit` (`id_circuit`);

--
-- Contraintes pour la table `contact_message`
--
ALTER TABLE `contact_message`
  ADD CONSTRAINT `fk_contact_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL;

--
-- Contraintes pour la table `groupe`
--
ALTER TABLE `groupe`
  ADD CONSTRAINT `fk_groupe_circuit` FOREIGN KEY (`id_circuit`) REFERENCES `circuit` (`id_circuit`),
  ADD CONSTRAINT `fk_groupe_guide` FOREIGN KEY (`id_guide`) REFERENCES `utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `incident`
--
ALTER TABLE `incident`
  ADD CONSTRAINT `fk_incident_client` FOREIGN KEY (`id_client_concerne`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_incident_groupe` FOREIGN KEY (`id_groupe`) REFERENCES `groupe` (`id_groupe`),
  ADD CONSTRAINT `fk_incident_guide` FOREIGN KEY (`id_guide`) REFERENCES `utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_paiement_reservation` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`);

--
-- Contraintes pour la table `presence`
--
ALTER TABLE `presence`
  ADD CONSTRAINT `fk_presence_groupe` FOREIGN KEY (`id_groupe`) REFERENCES `groupe` (`id_groupe`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_presence_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `programme_jour`
--
ALTER TABLE `programme_jour`
  ADD CONSTRAINT `fk_programme_circuit` FOREIGN KEY (`id_circuit`) REFERENCES `circuit` (`id_circuit`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `fk_reservation_client` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `fk_reservation_groupe` FOREIGN KEY (`id_groupe`) REFERENCES `groupe` (`id_groupe`);

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_utilisateur_role` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
