-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 10 avr. 2026 à 21:29
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE USER 'Dev'@'localhost' IDENTIFIED BY 'web1234';
GRANT SELECT, INSERT, UPDATE, DELETE ON *.* TO 'Dev'@'localhost';

--
-- Base de données :  `projet_web`
--

CREATE DATABASE IF NOT EXISTS `projet_web` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `projet_web`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_web`
--

-- --------------------------------------------------------

--
-- Structure de la table `acheteurs`
--

CREATE TABLE `acheteurs` (
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `adresse` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `editor_page`
--

CREATE TABLE `editor_page` (
  `id` int(11) NOT NULL,
  `cle` varchar(100) NOT NULL,
  `contenu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `editor_page`
--

INSERT INTO `editor_page` (`id`, `cle`, `contenu`) VALUES
(1, 'hero_titre', 'MASKED INTERACTIVE!'),
(2, 'hero_soustitre', 'Embarquez dans une aventure platformer 2D épique'),
(3, 'inscription_titre', 'Prêt pour l\'aventure ?'),
(4, 'inscription_soustitre', 'Rejoignez des milliers de joueurs dans un monde de pixels'),
(5, 'trailer_titre', 'Trailer officiel'),
(6, 'plateforme_titre', 'Nos platformes'),
(7, 'contact_titre', 'Contact');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `type` varchar(25) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `prix` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `type`, `nom`, `description`, `prix`, `image`, `quantite`) VALUES
(1, 'vetement', 'T-shirt Eau', 'Un t‑shirt imprégné de l’énergie de l’élément Eau. Léger, fluide et apaisant, il rappelle la puissance tranquille des vagues. Parfait pour les joueurs qui préfèrent la stratégie et la maîtrise.', 45, 'images_boutique/TshirtEau.png', 10),
(2, 'vetement', 'T-shirt Air', 'Un vêtement aussi léger que le vent lui‑même. Il symbolise la vitesse, l’agilité et la liberté totale de mouvement. Idéal pour les aventuriers rapides et insaisissables.', 45, 'images_boutique/TshirtAir.png', 10),
(3, 'vetement', 'T-shirt Feu', 'Un t‑shirt vibrant d’énergie, marqué par la force brute de l’élément Feu. Il dégage une aura ardente, parfaite pour les joueurs offensifs et passionnés.', 45, 'images_boutique/TshirtFire.png', 10),
(4, 'vetement', 'T-shirt Foret', 'Un t‑shirt inspiré de la nature profonde. Il évoque la sérénité, la croissance et la connexion avec les créatures du monde sauvage. Parfait pour les joueurs protecteurs et stratégiques.', 45, 'images_boutique/TshirtForet.png', 10),
(5, 'vetement', 'Combo t-shirts', 'Un pack regroupant les quatre éléments fondamentaux. Idéal pour les collectionneurs ou ceux qui veulent afficher leur maîtrise totale des forces du jeu.', 125, 'images_boutique/ComboTshirt.png', 10),
(6, 'vetement', 'Pull', 'Un pull confortable renforcé par une énergie magique discrète. Chaud, robuste et stylé, il accompagne les joueurs dans leurs quêtes les plus longues.', 65, 'images_boutique/Pull.png', 10),
(7, 'objet', 'Manette Xbox', 'Une manette optimisée pour une immersion totale dans le jeu. Réactive, précise et ergonomique, elle permet de contrôler chaque action avec fluidité.', 69, 'images_boutique/manetteXbox.png', 10),
(8, 'objet', 'Manette PlayStation 5', 'Une manette moderne dotée d’un retour haptique immersif. Parfaite pour ressentir chaque élément, chaque impact et chaque mouvement du jeu.', 69, 'images_boutique/manettePlay.png', 10),
(9, 'objet', 'Mug', 'Un mug aux couleurs de l’univers du jeu. Idéal pour accompagner les longues sessions, il garde ton énergie au maximum pendant tes aventures.', 25, 'images_boutique/Mug.png', 25),
(10, 'objet', 'Sticker', 'Un sticker stylisé représentant un symbole du jeu. Parfait pour personnaliser ton matériel, ton PC ou ta manette, et afficher ton appartenance à l’univers.', 2, 'images_boutique/Sticker.png', 205);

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
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`ID`, `Login`, `Password`, `Role`) VALUES
(1, 'Admin', 'admin1234', '2'),
(2, 'Dev', 'Dev1234', '2'),
(3, 'Guest', 'guest1234', '0'),
(6, 'Adel', 'adel1234', '1'),
(7, 'Charles', 'hola', '2');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `editor_page`
--
ALTER TABLE `editor_page`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT pour la table `editor_page`
--
ALTER TABLE `editor_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
