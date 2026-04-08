-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 02 avr. 2026 à 21:38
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
-- Base de données : `projet web`
--

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `Login` varchar(22) NOT NULL,
  `Password` varchar(15) NOT NULL,
  `Role` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `type` varchar(25) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `prix` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantite` int(11) NOT NULL
);

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits`(`type`, `nom`, `description`, `prix`, `image`, `quantite`) VALUES 
('vetement', 't-shirt', 'description', 45, 'images/TshirtEau.png', 10), 
('vetement', 't-shirt', 'description', 45, 'images/TshirtAir.png', 10), 
('vetement', 't-shirt', 'description', 45, 'images/TshirtFire.png', 10), 
('vetement', 't-shirt', 'description', 45, 'images/TshirtForet.png', 10), 
('vetement', 'Combo t-shirts', 'description', 125, 'images/ComboTshirt.png', 10), 
('vetement', 'Pull', 'description', 65, 'images/Pull.png', 10), 
('objet', 'Manette Xbox', 'description', 69, 'images/manetteXbox.png', 10), 
('objet', 'Manette PlayStation', 'description', 69, 'images/manettePlay.png', 10), 
('objet', 'Mug', 'description', 25, 'images/Mug.png', 25), 
('objet', 'Sticker', 'Description', 2, 'images/Sticker.png', 205);

--
-- Structure de la table `acheteurs`
--

CREATE TABLE `acheteurs` (
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `adresse` varchar(225) NOT NULL
);

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`ID`, `Login`, `Password`, `Role`) VALUES
(1, 'Admin', 'admin1234', 'admin'),
(2, 'Dev', 'Dev1234', 'Dev');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Login` (`Login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
