-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : jeu. 21 mai 2026 à 13:54
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sahtek`
--

-- --------------------------------------------------------

--
-- Structure de la table `alertes`
--

CREATE TABLE `alertes` (
  `id` int(11) NOT NULL,
  `titre` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `niveau` enum('INFO','AVERTISSEMENT','CRITIQUE') NOT NULL DEFAULT 'INFO',
  `audience` enum('TOUS','PATIENT','MEDECIN','SECRETAIRE') NOT NULL DEFAULT 'TOUS',
  `cree_par` int(11) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `hopital_id` int(11) DEFAULT NULL,
  `secteur_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `alertes`
--

INSERT INTO `alertes` (`id`, `titre`, `message`, `niveau`, `audience`, `cree_par`, `date_creation`, `updated_at`, `updated_by`, `active`, `hopital_id`, `secteur_id`) VALUES
(1, 'Bienvenue sur Sahtek', 'Le module Secrétariat Médical est maintenant actif. Les alertes apparaissent ici.', 'INFO', 'TOUS', NULL, '2026-05-19 11:19:55', NULL, NULL, 0, NULL, NULL),
(2, 'error', 'testing', 'INFO', 'TOUS', 39, '2026-05-21 00:13:12', NULL, NULL, 1, 5, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `annonces`
--

CREATE TABLE `annonces` (
  `id` int(11) NOT NULL,
  `titre` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(40) NOT NULL DEFAULT 'ANNONCE',
  `audience` varchar(40) NOT NULL DEFAULT 'TOUS',
  `cree_par` int(11) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `hopital_id` int(11) DEFAULT NULL,
  `secteur_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `annonces`
--

INSERT INTO `annonces` (`id`, `titre`, `message`, `type`, `audience`, `cree_par`, `date_creation`, `hopital_id`, `secteur_id`, `created_at`, `active`, `updated_at`, `updated_by`) VALUES
(1, 'IRM indisponible', 'L\'IRM du service radiologie est temporairement indisponible. Les rendez-vous urgents sont priorisés.', 'EQUIPEMENT', 'TOUS', NULL, '2026-05-19 11:53:59', NULL, NULL, '2026-05-19 16:17:34', 1, NULL, NULL),
(2, 'Campagne Octobre Rose', 'Consultations gratuites de dépistage du cancer du sein pendant la campagne Octobre Rose.', 'CAMPAGNE', 'PATIENT', NULL, '2026-05-19 11:53:59', NULL, NULL, '2026-05-19 16:17:34', 1, NULL, NULL),
(3, 'Note hospitalière', 'Merci de valider les demandes urgentes avant les rendez-vous standards.', 'URGENT', 'MEDECIN', NULL, '2026-05-19 11:53:59', NULL, NULL, '2026-05-19 16:17:34', 1, NULL, NULL),
(4, 'hello', 'testing function', 'ANNONCE', 'TOUS', 39, '2026-05-21 00:12:55', 5, NULL, '2026-05-21 01:12:55', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `disponibilites`
--

CREATE TABLE `disponibilites` (
  `id` int(11) NOT NULL,
  `medecin_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `max_rendez_vous` int(11) NOT NULL,
  `hopital_id` int(11) DEFAULT NULL,
  `secteur_id` int(11) DEFAULT NULL,
  `statut` varchar(30) NOT NULL DEFAULT 'DISPONIBLE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `disponibilites`
--

INSERT INTO `disponibilites` (`id`, `medecin_id`, `date`, `heure_debut`, `heure_fin`, `max_rendez_vous`, `hopital_id`, `secteur_id`, `statut`) VALUES
(1, 2, '2026-04-30', '09:00:00', '14:00:00', 10, 1, 1, 'DISPONIBLE'),
(2, 2, '2026-05-01', '08:00:00', '12:00:00', 8, 1, 1, 'DISPONIBLE'),
(4, 2, '2026-04-27', '07:00:00', '12:00:00', 10, 1, 1, 'DISPONIBLE'),
(6, 21, '2026-05-21', '01:00:00', '01:30:00', 1, 5, 14, 'DISPONIBLE'),
(7, 21, '2026-05-21', '01:30:00', '02:00:00', 1, 5, 14, 'DISPONIBLE'),
(8, 21, '2026-05-21', '02:00:00', '02:30:00', 1, 5, 14, 'DISPONIBLE'),
(9, 21, '2026-05-21', '02:30:00', '03:00:00', 1, 5, 14, 'DISPONIBLE'),
(10, 21, '2026-05-21', '03:00:00', '03:30:00', 1, 5, 14, 'DISPONIBLE'),
(11, 21, '2026-05-21', '03:30:00', '04:00:00', 1, 5, 14, 'DISPONIBLE'),
(12, 21, '2026-05-21', '04:00:00', '04:30:00', 1, 5, 14, 'DISPONIBLE'),
(13, 21, '2026-05-21', '04:30:00', '05:00:00', 1, 5, 14, 'DISPONIBLE'),
(14, 21, '2026-05-21', '05:00:00', '05:30:00', 1, 5, 14, 'DISPONIBLE'),
(15, 21, '2026-05-21', '05:30:00', '06:00:00', 1, 5, 14, 'DISPONIBLE'),
(16, 21, '2026-05-21', '06:00:00', '06:30:00', 1, 5, 14, 'DISPONIBLE'),
(17, 21, '2026-05-21', '06:30:00', '07:00:00', 1, 5, 14, 'DISPONIBLE'),
(18, 21, '2026-05-21', '07:00:00', '07:30:00', 1, 5, 14, 'DISPONIBLE'),
(19, 21, '2026-05-21', '07:30:00', '08:00:00', 1, 5, 14, 'DISPONIBLE'),
(20, 21, '2026-05-21', '08:00:00', '08:30:00', 1, 5, 14, 'DISPONIBLE'),
(21, 21, '2026-05-21', '08:30:00', '09:00:00', 1, 5, 14, 'DISPONIBLE'),
(22, 21, '2026-05-21', '09:00:00', '09:30:00', 1, 5, 14, 'DISPONIBLE'),
(23, 21, '2026-05-21', '09:30:00', '10:00:00', 1, 5, 14, 'DISPONIBLE');

-- --------------------------------------------------------

--
-- Structure de la table `hopital`
--

CREATE TABLE `hopital` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `region` varchar(100) NOT NULL,
  `gouvernorat` varchar(120) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `statut` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hopital`
--

INSERT INTO `hopital` (`id`, `nom`, `adresse`, `region`, `gouvernorat`, `telephone`, `email`, `statut`, `created_at`) VALUES
(1, 'Hôpital Charles Nicolle', 'Boulevard du 9 Avril', 'Tunis', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(2, 'Hôpital La Rabta', '', 'Tunis', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(3, 'Hôpital Habib Thameur', '', 'Tunis', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(4, 'CHU Farhat Hached', '', 'Sousse', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(5, 'CHU Sahloul', '', 'Sousse', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(6, 'Hôpital Régional de M\'saken', '', 'Sousse', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(7, 'CHU Habib Bourguiba', '', 'Sfax', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(8, 'CHU Hédi Chaker', '', 'Sfax', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(9, 'Hôpital Régional de Jebeniana', '', 'Sfax', NULL, NULL, NULL, 'actif', '2026-05-19 17:18:11'),
(10, 'Hôpital Régional de Nabeul', 'Route de Tunis', 'Nabeul', 'Nabeul', '+216 72 000 000', 'nabeul@sahtek.tn', 'inactif', '2026-05-19 18:33:32');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0,
  `type` enum('DEMANDE_RENDEZ_VOUS','RENDEZ_VOUS_ACCEPTE','RENDEZ_VOUS_REFUSE') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `utilisateur_id`, `message`, `date`, `lu`, `type`) VALUES
(1, 1, 'Votre rendez-vous a été accepté.', '2026-04-25 19:37:57', 1, 'RENDEZ_VOUS_ACCEPTE'),
(2, 1, 'Votre rendez-vous a été refusé.', '2026-04-25 19:38:20', 1, 'RENDEZ_VOUS_REFUSE'),
(3, 1, 'Votre rendez-vous a été refusé.', '2026-04-25 19:38:39', 1, 'RENDEZ_VOUS_REFUSE'),
(5, 1, 'Votre demande de rendez-vous a été envoyée au secrétariat.', '2026-05-20 23:39:23', 1, ''),
(6, 1, 'Votre rendez-vous a été accepté par le secrétariat.', '2026-05-20 23:40:09', 1, 'RENDEZ_VOUS_ACCEPTE'),
(7, 1, 'Votre demande de rendez-vous a été envoyée au secrétariat.', '2026-05-21 00:10:48', 0, ''),
(8, 1, 'Votre demande de rendez-vous a été envoyée au secrétariat.', '2026-05-21 00:11:10', 0, ''),
(9, 1, 'Votre rendez-vous a été refusé par le secrétariat.', '2026-05-21 00:15:57', 0, 'RENDEZ_VOUS_REFUSE'),
(10, 1, 'Votre rendez-vous a été accepté par le secrétariat.', '2026-05-21 00:15:58', 0, 'RENDEZ_VOUS_ACCEPTE');

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `medecin_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` enum('EN_ATTENTE','VALIDE','ANNULE','TERMINE') DEFAULT 'EN_ATTENTE',
  `emergency_case` tinyint(1) NOT NULL DEFAULT 0,
  `emergency_proof` varchar(255) DEFAULT NULL,
  `validated_by` int(11) DEFAULT NULL,
  `hopital_id` int(11) DEFAULT NULL,
  `secteur_id` int(11) DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `completed_by` int(11) DEFAULT NULL,
  `hidden_for_doctor` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id`, `patient_id`, `medecin_id`, `date`, `heure_debut`, `heure_fin`, `statut`, `emergency_case`, `emergency_proof`, `validated_by`, `hopital_id`, `secteur_id`, `completed_at`, `completed_by`, `hidden_for_doctor`) VALUES
(1, 1, 2, '2026-04-30', '09:00:00', '09:30:00', 'ANNULE', 0, NULL, NULL, 1, 1, NULL, NULL, 0),
(2, 1, 2, '2026-04-30', '09:00:00', '09:30:00', 'ANNULE', 0, NULL, NULL, 1, 1, NULL, NULL, 0),
(3, 1, 2, '2026-04-30', '09:00:00', '09:30:00', 'VALIDE', 0, NULL, NULL, 1, 1, NULL, NULL, 0),
(4, 1, 2, '2026-04-30', '09:30:00', '10:00:00', '', 0, NULL, NULL, 1, 1, NULL, NULL, 0),
(6, 1, 2, '2026-04-30', '10:00:00', '10:30:00', 'ANNULE', 0, NULL, NULL, 1, 1, NULL, NULL, 0),
(7, 1, 21, '2026-05-21', '01:00:00', '01:30:00', 'VALIDE', 0, NULL, 42, 5, 14, NULL, NULL, 0),
(8, 1, 21, '2026-05-21', '02:00:00', '02:30:00', 'VALIDE', 0, NULL, 42, 5, 14, NULL, NULL, 0),
(9, 1, 21, '2026-05-21', '01:30:00', '02:00:00', 'ANNULE', 0, NULL, 42, 5, 14, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Structure de la table `secteurs`
--

CREATE TABLE `secteurs` (
  `id` int(11) NOT NULL,
  `hopital_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `secteurs`
--

INSERT INTO `secteurs` (`id`, `hopital_id`, `nom`, `created_at`) VALUES
(1, 1, 'Cardiologie', '2026-05-19 19:22:46'),
(2, 1, 'Neurologie', '2026-05-19 19:22:46'),
(3, 1, 'Orthopédie', '2026-05-19 19:22:46'),
(4, 2, 'Pédiatrie', '2026-05-19 19:22:46'),
(5, 2, 'Gynécologie', '2026-05-19 19:22:46'),
(6, 2, 'Ophtalmologie', '2026-05-19 19:22:46'),
(7, 3, 'Généraliste', '2026-05-19 19:22:46'),
(8, 3, 'Dermatologie', '2026-05-19 19:22:46'),
(9, 3, 'Psychiatrie', '2026-05-19 19:22:46'),
(10, 4, 'Cardiologie', '2026-05-19 19:22:46'),
(11, 4, 'Gynécologie', '2026-05-19 19:22:46'),
(12, 4, 'Pédiatrie', '2026-05-19 19:22:46'),
(13, 5, 'Orthopédie', '2026-05-19 19:22:46'),
(14, 5, 'Neurologie', '2026-05-19 19:22:46'),
(15, 5, 'Généraliste', '2026-05-19 19:22:46'),
(16, 6, 'Dermatologie', '2026-05-19 19:22:46'),
(17, 6, 'Ophtalmologie', '2026-05-19 19:22:46'),
(18, 6, 'Psychiatrie', '2026-05-19 19:22:46'),
(19, 7, 'Cardiologie', '2026-05-19 19:22:46'),
(20, 7, 'Neurologie', '2026-05-19 19:22:46'),
(21, 7, 'Orthopédie', '2026-05-19 19:22:46'),
(22, 8, 'Pédiatrie', '2026-05-19 19:22:46'),
(23, 8, 'Gynécologie', '2026-05-19 19:22:46'),
(24, 8, 'Dermatologie', '2026-05-19 19:22:46'),
(25, 9, 'Généraliste', '2026-05-19 19:22:46'),
(26, 9, 'Ophtalmologie', '2026-05-19 19:22:46');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('PATIENT','MEDECIN','SECRETAIRE','ADMIN','SUPER_ADMIN') NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `specialite` varchar(150) DEFAULT NULL,
  `poste` varchar(150) DEFAULT NULL,
  `hopital_id` int(11) DEFAULT NULL,
  `secteur_id` int(11) DEFAULT NULL,
  `statut_dispo` enum('DISPONIBLE','INDISPONIBLE','URGENCE') NOT NULL DEFAULT 'DISPONIBLE',
  `medical_file` varchar(255) DEFAULT NULL,
  `medical_note` text DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `verification_status` enum('PENDING','APPROVED','REJECTED') DEFAULT NULL,
  `doctor_document_path` varchar(255) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `telephone`, `specialite`, `poste`, `hopital_id`, `secteur_id`, `statut_dispo`, `medical_file`, `medical_note`, `actif`, `verification_status`, `doctor_document_path`, `verified_by`, `verified_at`, `rejection_reason`, `deleted_at`, `deleted_by`) VALUES
(1, 'Amine kortli', 'amin@test.com', '$2y$10$sz9f7w0OuSRkkEkaaLaE5udzEtbZVrMxyhfQtlKDxAKAlxrZV1XTO', 'PATIENT', '99887765', NULL, NULL, NULL, NULL, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Dr. Youssef', 'youssef@test.com', 'hashed_pwd_here', 'MEDECIN', NULL, 'Cardiologie', 'Chef de service', 1, 1, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Super Admin', 'admin@sahtek.tn', '$2y$12$WWFhaEZKzG0WztseI/7cJ.fZe1fLaz4EToNMQT1G2qQSUEXGqe1ly', 'SUPER_ADMIN', NULL, NULL, NULL, NULL, NULL, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'Dr.mansour', 'mansour@sahtek.tn', '$2y$10$fSyTsw21Ag5MRyNrUcb2hu7nGxhT4gHq54uNvT16HhT9DoMpVJ7d2', 'MEDECIN', NULL, 'Gynécologie', '', NULL, NULL, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Dr. Sami Trabelsi', 'sami.trabelsi@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Cardiologie', 'Chef de service', 1, 1, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'Dr. Amira Ben Ali', 'amira.benali@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Neurologie', 'Médecin spécialiste', 1, 2, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'Dr. Youssef Gharbi', 'youssef.gharbi@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Orthopédie', 'Médecin spécialiste', 1, 3, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'Dr. Leila Mnif', 'leila.mnif@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Pédiatrie', 'Chef de service', 2, 4, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'Dr. Karim Ben Youssef', 'karim.benyoussef@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Gynécologie', 'Médecin spécialiste', 2, 5, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'Dr. Asma Charni', 'asma.charni@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Ophtalmologie', 'Médecin spécialiste', 2, 6, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(14, 'Dr. Mehdi Jendoubi', 'mehdi.jendoubi@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Généraliste', 'Médecin de la santé publique', 3, 7, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'Dr. Rym Khemiri', 'rym.khemiri@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Dermatologie', 'Médecin spécialiste', 3, 8, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'Dr. Ali Bouazizi', 'ali.bouazizi@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Psychiatrie', 'Chef de service', 3, 9, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'Dr. Ahmed Baccouche', 'ahmed.baccouche@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Cardiologie', 'Chef de service', 4, 10, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'Dr. Salma Essid', 'salma.essid@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Gynécologie', 'Médecin spécialiste', 4, 11, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(19, 'Dr. Nizar Knani', 'nizar.knani@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Pédiatrie', 'Médecin spécialiste', 4, 12, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Dr. Faten Dridi', 'faten.dridi@sahtek.tn', '$2y$10$1AeiO.CHJoCCvzW5SrAbBefLOMlYLcyptkcJ.4zGVE1suPK4ATs46', 'MEDECIN', NULL, 'Orthopédie', 'Chef de service', 5, 13, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'Dr. Walid Chaieb', 'walid.chaieb@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Neurologie', 'Médecin spécialiste', 5, 14, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'Dr. Hela Mahjoub', 'hela.mahjoub@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Généraliste', 'Médecin de la santé publique', 5, 15, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'Dr. Anis Letaief', 'anis.letaief@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Dermatologie', 'Médecin spécialiste', 6, 16, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(24, 'Dr. Meriem Ghedira', 'meriem.ghedira@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Ophtalmologie', 'Médecin spécialiste', 6, 17, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(25, 'Dr. Tarek Ben Ammar', 'tarek.benammar@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Psychiatrie', 'Médecin spécialiste', 6, 18, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'Dr. Mohamed Frikha', 'mohamed.frikha@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Cardiologie', 'Chef de service', 7, 19, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(27, 'Dr. Sana Karray', 'sana.karray@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Neurologie', 'Médecin spécialiste', 7, 20, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(28, 'Dr. Hatem Rekik', 'hatem.rekik@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Orthopédie', 'Médecin spécialiste', 7, 21, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(29, 'Dr. Imen Ayadi', 'imen.ayadi@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Pédiatrie', 'Chef de service', 8, 22, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(30, 'Dr. Slim Gargouri', 'slim.gargouri@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Gynécologie', 'Médecin spécialiste', 8, 23, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(31, 'Dr. Nour Dammak', 'nour.dammak@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Dermatologie', 'Médecin spécialiste', 8, 24, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(32, 'Dr. Bassem Sellami', 'bassem.sellami@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Généraliste', 'Médecin de la santé publique', 9, 25, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(33, 'Dr. Wafa Kammoun', 'wafa.kammoun@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN', NULL, 'Ophtalmologie', 'Médecin spécialiste', 9, 26, 'DISPONIBLE', NULL, NULL, 1, 'APPROVED', NULL, NULL, NULL, NULL, NULL, NULL),
(35, 'Fatma Chaabane', 'secretaire@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SECRETAIRE', '+216 71 100 200', NULL, 'Secrétariat Médical', 1, NULL, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 'mini admin', 'miniadmin@sahtek.tn', '$2y$10$TiFU2BEQBAAyhvq8pPbULO.d1SIyoLv7LIxEpdTncbIV9qVhp6j4q', 'ADMIN', '', '', 'Admin local', 5, NULL, 'INDISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 'Admin Hôpital Charles Nicolle', 'admin.charles@sahtek.tn', '$2y$12$.cWCKrj92b5KWqiyqEIIeesspCgwS7I9zHrF00EkCRUTAiCF1uhHK', 'ADMIN', NULL, NULL, 'Administrateur local', 1, NULL, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 'Secrétaire Cardiologie', 'secretaire.cardio@sahtek.tn', '$2y$12$q0ZvW3UAU1iHHhpQB8UwreBVhI14CJzQ1NlToIjx9ZrRD1I3YDADq', 'SECRETAIRE', '+216 20 000 000', NULL, 'Secrétaire médicale', 1, 1, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 'ali 5lagadayra', 'ali@sahtek.tn', '$2y$10$jLICRtXLKTT3nIrtC68o6eacu/DUghqX82kR.xrBycVFY7RRt.RLq', 'SECRETAIRE', NULL, NULL, NULL, 5, 14, 'DISPONIBLE', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cree_par` (`cree_par`);

--
-- Index pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `disponibilites`
--
ALTER TABLE `disponibilites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medecin_id` (`medecin_id`);

--
-- Index pour la table `hopital`
--
ALTER TABLE `hopital`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `medecin_id` (`medecin_id`);

--
-- Index pour la table `secteurs`
--
ALTER TABLE `secteurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_secteur_hopital_nom` (`hopital_id`,`nom`),
  ADD KEY `idx_secteurs_hopital` (`hopital_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `hopital_id` (`hopital_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `alertes`
--
ALTER TABLE `alertes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `annonces`
--
ALTER TABLE `annonces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `disponibilites`
--
ALTER TABLE `disponibilites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `hopital`
--
ALTER TABLE `hopital`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `secteurs`
--
ALTER TABLE `secteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `disponibilites`
--
ALTER TABLE `disponibilites`
  ADD CONSTRAINT `disponibilites_ibfk_1` FOREIGN KEY (`medecin_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD CONSTRAINT `rendez_vous_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rendez_vous_ibfk_2` FOREIGN KEY (`medecin_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `secteurs`
--
ALTER TABLE `secteurs`
  ADD CONSTRAINT `fk_secteurs_hopital` FOREIGN KEY (`hopital_id`) REFERENCES `hopital` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`hopital_id`) REFERENCES `hopital` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
