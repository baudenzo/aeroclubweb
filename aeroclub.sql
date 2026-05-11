-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 29 avr. 2026 à 22:21
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `aeroclub`
--

-- --------------------------------------------------------

--
-- Structure de la table `avions`
--

DROP TABLE IF EXISTS `avions`;
CREATE TABLE IF NOT EXISTS `avions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `immatriculation` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modele` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_categorie` int NOT NULL,
  `statut` enum('disponible','maintenance','indisponible') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponible',
  `heures_vol` decimal(8,1) NOT NULL DEFAULT '0.0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `immatriculation` (`immatriculation`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `avions`
--

INSERT INTO `avions` (`id`, `immatriculation`, `modele`, `id_categorie`, `statut`, `heures_vol`) VALUES
(1, 'F-GABC', 'Robin DR400', 1, 'disponible', 1250.5),
(2, 'F-GXYZ', 'Piper PA-28', 1, 'disponible', 890.0),
(3, 'F-GBIM', 'Beechcraft 76', 2, 'maintenance', 450.0),
(4, 'F-GULM', 'Savannah XL', 3, 'disponible', 320.0);

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tarif_heure` decimal(8,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `tarif_heure`) VALUES
(1, 'Monoplace léger', 95.00),
(2, 'Bimoteur', 180.00),
(3, 'ULM', 60.00);

-- --------------------------------------------------------

--
-- Structure de la table `cotisations`
--

DROP TABLE IF EXISTS `cotisations`;
CREATE TABLE IF NOT EXISTS `cotisations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_membre` int NOT NULL,
  `type` enum('cotisation','assurance','formation') COLLATE utf8mb4_unicode_ci NOT NULL,
  `montant` decimal(8,2) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` enum('paye','impaye') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'impaye',
  PRIMARY KEY (`id`),
  KEY `id_membre` (`id_membre`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cotisations`
--

INSERT INTO `cotisations` (`id`, `id_membre`, `type`, `montant`, `date_debut`, `date_fin`, `statut`) VALUES
(1, 1, 'cotisation', 250.00, '2026-01-01', '2026-12-31', 'paye'),
(2, 1, 'assurance', 120.00, '2026-01-01', '2026-12-31', 'paye'),
(3, 2, 'cotisation', 250.00, '2026-01-01', '2026-12-31', 'paye'),
(4, 3, 'cotisation', 250.00, '2026-01-01', '2026-12-31', 'impaye'),
(5, 4, 'cotisation', 250.00, '2026-01-01', '2026-12-31', 'paye');

-- --------------------------------------------------------

--
-- Structure de la table `membres`
--

DROP TABLE IF EXISTS `membres`;
CREATE TABLE IF NOT EXISTS `membres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `numero_licence` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_membre` enum('pilote','eleve','instructeur','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'eleve',
  `statut` enum('actif','inactif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `solde_compte` decimal(10,2) NOT NULL DEFAULT '0.00',
  `droits_utilisateurs` enum('utilisateur','consulteur','administrateur') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'utilisateur',
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `membres`
--

INSERT INTO `membres` (`id`, `nom`, `prenom`, `email`, `telephone`, `date_naissance`, `numero_licence`, `type_membre`, `statut`, `solde_compte`, `droits_utilisateurs`, `mot_de_passe`, `created_at`) VALUES
(1, 'Dupont', 'Jean', 'jean.dupont@email.com', '0612345678', '1985-03-15', 'PPL-F-12345', 'pilote', 'actif', 150.00, 'administrateur', '$2y$10$75cT5gOsZUnuKoDI5Q/WfOalYGL027sccZ3oxZIy7b4scEBYcNUai', '2026-04-11 20:49:25'),
(2, 'Martin', 'Sophie', 'sophie.martin@email.com', '0698765432', '1992-07-22', 'PPL-F-67890', 'instructeur', 'actif', 0.00, 'administrateur', '$2y$10$WsYtiiM9Lq4BE1zYVeqebeVXaWVVvCufbOu7wYQo/Lm51gnSKHvLW', '2026-04-11 20:49:25'),
(3, 'Bernard', 'Lucas', 'lucas.bernard@email.com', '0645678901', '2000-11-08', NULL, 'eleve', 'actif', 50.00, 'utilisateur', '$2y$10$s2CPBq.OkbD6NYJUlfKzRu1tSgBI5ogrojNSimqDAGkAzI5pry5Qm', '2026-04-11 20:49:25'),
(4, 'Leroy', 'Marie', 'marie.leroy@email.com', '0623456789', '1978-05-30', 'PPL-F-11111', 'pilote', 'actif', 75.00, 'consulteur', '$2y$10$lsNnFb5k37FSUBD9OSl4TueTU73l5h.k2QpReYWGMZX/D.RMBTl3.', '2026-04-11 20:49:25');

-- --------------------------------------------------------

--
-- Structure de la table `operations`
--

DROP TABLE IF EXISTS `operations`;
CREATE TABLE IF NOT EXISTS `operations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_membre` int NOT NULL,
  `type` enum('credit','debit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `libelle` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_operation` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_membre` (`id_membre`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `operations`
--

INSERT INTO `operations` (`id`, `id_membre`, `type`, `montant`, `libelle`, `date_operation`) VALUES
(1, 1, 'credit', 500.00, 'Virement bancaire', '2026-01-15'),
(2, 1, 'debit', 142.50, 'Vol F-GABC 01/04/2026', '2026-04-01'),
(3, 3, 'credit', 200.00, 'Virement bancaire', '2026-02-01'),
(4, 3, 'debit', 142.50, 'Vol F-GXYZ 02/04/2026', '2026-04-02'),
(5, 4, 'credit', 300.00, 'Virement bancaire', '2026-03-01'),
(6, 4, 'debit', 190.00, 'Vol F-GABC 05/04/2026', '2026-04-05');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_avion` int NOT NULL,
  `id_membre` int NOT NULL,
  `date_reservation` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` enum('confirmee','annulee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmee',
  PRIMARY KEY (`id`),
  KEY `id_avion` (`id_avion`),
  KEY `id_membre` (`id_membre`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `id_avion`, `id_membre`, `date_reservation`, `heure_debut`, `heure_fin`, `statut`) VALUES
(1, 1, 1, '2026-04-12', '09:00:00', '11:00:00', 'confirmee'),
(2, 2, 3, '2026-04-13', '14:00:00', '16:00:00', 'confirmee'),
(3, 4, 4, '2026-04-14', '08:00:00', '10:00:00', 'confirmee');

-- --------------------------------------------------------

--
-- Structure de la table `vols`
--

DROP TABLE IF EXISTS `vols`;
CREATE TABLE IF NOT EXISTS `vols` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_avion` int NOT NULL,
  `id_pilote` int NOT NULL,
  `id_instructeur` int DEFAULT NULL,
  `date_vol` date NOT NULL,
  `heure_depart` time NOT NULL,
  `heure_arrivee` time NOT NULL,
  `duree` decimal(4,2) NOT NULL,
  `type_vol` enum('local','navigation','instruction') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `cout` decimal(8,2) NOT NULL DEFAULT '0.00',
  `statut` enum('prevu','termine','annule') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'prevu',
  PRIMARY KEY (`id`),
  KEY `id_avion` (`id_avion`),
  KEY `id_pilote` (`id_pilote`),
  KEY `id_instructeur` (`id_instructeur`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vols`
--

INSERT INTO `vols` (`id`, `id_avion`, `id_pilote`, `id_instructeur`, `date_vol`, `heure_depart`, `heure_arrivee`, `duree`, `type_vol`, `cout`, `statut`) VALUES
(1, 1, 1, NULL, '2026-04-01', '09:00:00', '10:30:00', 1.50, 'local', 142.50, 'termine'),
(2, 2, 3, 2, '2026-04-02', '14:00:00', '15:30:00', 1.50, 'instruction', 142.50, 'termine'),
(3, 1, 4, NULL, '2026-04-05', '10:00:00', '12:00:00', 2.00, 'navigation', 190.00, 'termine'),
(4, 4, 1, NULL, '2026-04-10', '08:00:00', '09:00:00', 1.00, 'local', 60.00, 'prevu');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
