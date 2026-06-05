-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 05 juin 2026 à 14:23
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
-- Base de données : `magasin`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `id_article` varchar(10) NOT NULL,
  `designation` varchar(150) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `categorie` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`id_article`, `designation`, `prix`, `categorie`) VALUES
('CA300', 'Canon EOS 3000V zoom 28/80', 329.00, 'photo'),
('CAS07', 'Cassette DV60 par 5', 26.90, 'divers'),
('CP100', 'Caméscope Panasonic SV-AV100', 1490.00, 'vidéo'),
('CS330', 'Caméscope Sony DCR-PC330', 1629.00, 'vidéo'),
('DEL30', 'Portable Dell X300', 1715.00, 'informatique'),
('DVD75', 'DVD vierge par 3', 17.50, 'divers'),
('HP497', 'PC bureau HP497 écran TFT', 1500.00, 'informatique'),
('NIK55', 'Nikon F55+zoom 28/80', 269.00, 'photo'),
('NIK80', 'Nikon F80', 479.00, 'photo'),
('SAX15', 'Portable Samsung X15 XVM', 1999.00, 'informatique'),
('SOXMP', 'PC portable Sony Z1-XMP', 2399.00, 'informatique');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `ville` varchar(50) DEFAULT NULL,
  `mail` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `age`, `adresse`, `ville`, `mail`) VALUES
(1, 'Marti', 'Jean', 36, '5 av. Einstein', 'Orléans', 'mart@marti.com'),
(2, 'Rapp', 'Paul', 44, '32 av. Foch', 'Paris', 'rapp@libert.com'),
(3, 'Devos', 'Marie', 18, '75 bd Hochimin', 'Lille', 'grav@waladoo.fr'),
(4, 'Hochon', 'Paul', 22, '33 rue Tsétsé', 'Chartres', 'hoch@fiscali.fr'),
(5, 'Grave', 'Nuyen', 18, '75 bd Hochimin', 'Lille', 'grav@waladoo.fr'),
(6, 'Hachette', 'Jeanne', 45, '60 rue d\'Amiens', 'Versailles', NULL),
(7, 'Marti', 'Pierre', 25, '4 av. Henri', 'Paris', 'martin7@fiscali.fr'),
(8, 'Mac Neal', 'John', 52, '89 rue Diana', 'Lyon', 'mac@freez.fr'),
(9, 'Basile', 'Did', 37, '26 rue Gallas', 'Nantes', 'bas@walabi.com'),
(10, 'Darc', 'Jeanne', 19, '9 av. d\'Orléans', 'Paris', NULL),
(11, 'Gaté', 'Bill', 45, '9 bd des Bugs', 'Lyon', 'bill@microhard.be');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_comm` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_comm`, `id_client`, `date`) VALUES
(1, 1, '2026-05-01'),
(2, 2, '2026-05-02'),
(3, 3, '2026-05-03'),
(4, 4, '2026-05-04'),
(5, 5, '2026-05-05'),
(6, 6, '2026-05-06'),
(7, 7, '2026-05-07'),
(8, 8, '2026-05-08'),
(9, 9, '2026-05-09'),
(10, 10, '2026-05-10'),
(11, 11, '2026-05-11'),
(12, 1, '2026-05-12'),
(13, 2, '2026-05-13');

-- --------------------------------------------------------

--
-- Structure de la table `ligne`
--

CREATE TABLE `ligne` (
  `id_comm` int(11) NOT NULL,
  `id_article` varchar(10) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unit` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ligne`
--

INSERT INTO `ligne` (`id_comm`, `id_article`, `quantite`, `prix_unit`) VALUES
(1, 'CAS07', 3, 26.90),
(1, 'CS330', 1, 1629.00),
(2, 'HP497', 2, 1500.00),
(3, 'NIK80', 5, 479.00),
(4, 'DVD75', 2, 17.50),
(4, 'SOXMP', 3, 2399.00),
(5, 'CA300', 1, 329.00),
(6, 'CAS07', 3, 26.90),
(6, 'CP100', 1, 1490.00),
(7, 'SAX15', 5, 1999.00),
(8, 'CP100', 1, 1490.00),
(8, 'SOXMP', 1, 2399.00),
(9, 'NIK55', 1, 269.00),
(10, 'DEL30', 2, 1715.00),
(10, 'SAX15', 1, 1999.00),
(11, 'DVD75', 10, 17.50),
(12, 'CAS07', 4, 26.90),
(12, 'CS330', 3, 1629.00),
(13, 'SAX15', 2, 1999.00);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `nom`, `prenom`, `contact`, `login`, `password`) VALUES
(1, 'COOPER', 'Prince', '88976578', 'prince_dev', '$2y$10$WSZZyEKh.eB0gBQ8loMy3eXD2I7VvDDcB4QMLgI05/aR/Y0QXTe56'),
(2, 'SMITH', 'Will', '61000000', 'will_dev', '$2y$10$Pf5SRxJiETZwEKXI9.T4se0hFnA8cwa7NsxgtDeT4LVOjrHeNIe7e');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id_article`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_comm`),
  ADD KEY `fk_commande_client` (`id_client`);

--
-- Index pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD PRIMARY KEY (`id_comm`,`id_article`),
  ADD KEY `fk_ligne_article` (`id_article`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_comm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `fk_commande_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD CONSTRAINT `fk_ligne_article` FOREIGN KEY (`id_article`) REFERENCES `article` (`id_article`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_commande` FOREIGN KEY (`id_comm`) REFERENCES `commande` (`id_comm`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
