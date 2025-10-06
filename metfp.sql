-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 06 oct. 2025 à 21:40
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
-- Base de données : `metfp`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

CREATE TABLE `activite` (
  `id` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `type_activite` varchar(1000) NOT NULL,
  `activite` varchar(1000) NOT NULL,
  `sous_activite` varchar(1000) NOT NULL,
  `produit` varchar(1000) NOT NULL,
  `compte` varchar(1000) NOT NULL,
  `libelle_pcop` varchar(1000) NOT NULL,
  `montant` varchar(1000) NOT NULL,
  `realise` varchar(1000) NOT NULL,
  `encours` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `capacitedaccueil`
--

CREATE TABLE `capacitedaccueil` (
  `id` int(11) NOT NULL,
  `etat` varchar(1000) NOT NULL,
  `hauteur_salle` varchar(1000) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `largeur_salle` varchar(1000) NOT NULL,
  `longueur_salle` varchar(1000) NOT NULL,
  `nom_salle` varchar(1000) NOT NULL,
  `utilisation_salle` varchar(1000) NOT NULL,
  `effectif_salle` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etablissement`
--

CREATE TABLE `etablissement` (
  `id_etablissement` int(11) NOT NULL,
  `type_etablissement` varchar(1000) NOT NULL,
  `lieu_etablissement` varchar(1000) NOT NULL,
  `id_region` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etablissement`
--

INSERT INTO `etablissement` (`id_etablissement`, `type_etablissement`, `lieu_etablissement`, `id_region`) VALUES
(1, 'LTP', 'Ampefiloha', 1);

-- --------------------------------------------------------

--
-- Structure de la table `formateur`
--

CREATE TABLE `formateur` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `nom_formateur` varchar(1000) NOT NULL,
  `prenom_formateur` varchar(1000) NOT NULL,
  `im` varchar(1000) NOT NULL,
  `genre` varchar(1000) NOT NULL,
  `diplome` varchar(1000) NOT NULL,
  `matiere` varchar(1000) NOT NULL,
  `specialite` varchar(1000) NOT NULL,
  `orange` varchar(1000) NOT NULL,
  `airtel` varchar(1000) NOT NULL,
  `telma` varchar(1000) NOT NULL,
  `volumehoraire` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

CREATE TABLE `formation` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `metier` varchar(1000) NOT NULL,
  `type_formation` varchar(1000) NOT NULL,
  `prevision_effectif` varchar(1000) NOT NULL,
  `realisation_homme` varchar(1000) NOT NULL,
  `realisation_femme` varchar(1000) NOT NULL,
  `date_debut` varchar(1000) NOT NULL,
  `date_fin` varchar(1000) NOT NULL,
  `partenaire` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `materiel`
--

CREATE TABLE `materiel` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `type_materiel` varchar(1000) NOT NULL,
  `designation_materiel` varchar(1000) NOT NULL,
  `specification_technique_materiel` varchar(1000) NOT NULL,
  `unite_materiel` varchar(1000) NOT NULL,
  `quantite_materiel` varchar(1000) NOT NULL,
  `etat_materiel` varchar(1000) NOT NULL,
  `observations_materiel` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `metierporteur`
--

CREATE TABLE `metierporteur` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `lieu_etablissement` varchar(1000) NOT NULL,
  `typeformation1` varchar(1000) NOT NULL,
  `typeformation2` varchar(1000) NOT NULL,
  `nouveaumetier` varchar(1000) NOT NULL,
  `motif` varchar(1000) NOT NULL,
  `prevision` varchar(1000) NOT NULL,
  `infrastructure` varchar(1000) NOT NULL,
  `agrement` varchar(1000) NOT NULL,
  `formateur` varchar(1000) NOT NULL,
  `materiel` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `lu` tinyint(1) NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `obstacles`
--

CREATE TABLE `obstacles` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `probleme` varchar(1000) NOT NULL,
  `solution` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `partenaire`
--

CREATE TABLE `partenaire` (
  `id` int(11) NOT NULL,
  `id_etablissement` int(11) NOT NULL,
  `id_region` int(11) NOT NULL,
  `nom_partenaire` varchar(1000) NOT NULL,
  `intitule_partenaire` varchar(1000) NOT NULL,
  `objectif_partenaire` varchar(1000) NOT NULL,
  `duree_partenaire` varchar(1000) NOT NULL,
  `debut_partenaire` varchar(1000) NOT NULL,
  `fin_partenaire` varchar(1000) NOT NULL,
  `app` varchar(1000) NOT NULL,
  `realisation` varchar(1000) NOT NULL,
  `actencours` varchar(1000) NOT NULL,
  `prevision` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `region`
--

CREATE TABLE `region` (
  `id_region` int(11) NOT NULL,
  `nom_region` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `region`
--

INSERT INTO `region` (`id_region`, `nom_region`) VALUES
(1, 'ANALAMANGA');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `nom_utilisateur` varchar(1000) NOT NULL,
  `prenom_utilisateur` varchar(1000) NOT NULL,
  `immatricule` varchar(1000) NOT NULL,
  `departement` varchar(1000) NOT NULL,
  `numberphone` varchar(1000) NOT NULL,
  `mdp` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom_utilisateur`, `prenom_utilisateur`, `immatricule`, `departement`, `numberphone`, `mdp`) VALUES
(1, 'Tsiory', 'Lovaniaian', '120821', 'dpu', '3452', 'tsiory');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id`,`id_region`,`id_etablissement`);

--
-- Index pour la table `capacitedaccueil`
--
ALTER TABLE `capacitedaccueil`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`),
  ADD KEY `id_region` (`id_region`);

--
-- Index pour la table `etablissement`
--
ALTER TABLE `etablissement`
  ADD PRIMARY KEY (`id_etablissement`,`id_region`),
  ADD KEY `id_region` (`id_region`);

--
-- Index pour la table `formateur`
--
ALTER TABLE `formateur`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_region` (`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`);

--
-- Index pour la table `formation`
--
ALTER TABLE `formation`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_region` (`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`);

--
-- Index pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`),
  ADD KEY `id_region` (`id_region`);

--
-- Index pour la table `metierporteur`
--
ALTER TABLE `metierporteur`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_region` (`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`,`id_etablissement`);

--
-- Index pour la table `obstacles`
--
ALTER TABLE `obstacles`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_region` (`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`);

--
-- Index pour la table `partenaire`
--
ALTER TABLE `partenaire`
  ADD PRIMARY KEY (`id`,`id_etablissement`,`id_region`),
  ADD KEY `id_etablissement` (`id_etablissement`),
  ADD KEY `id_region` (`id_region`);

--
-- Index pour la table `region`
--
ALTER TABLE `region`
  ADD PRIMARY KEY (`id_region`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activite`
--
ALTER TABLE `activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `capacitedaccueil`
--
ALTER TABLE `capacitedaccueil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etablissement`
--
ALTER TABLE `etablissement`
  MODIFY `id_etablissement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `formateur`
--
ALTER TABLE `formateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `formation`
--
ALTER TABLE `formation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `materiel`
--
ALTER TABLE `materiel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `metierporteur`
--
ALTER TABLE `metierporteur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `obstacles`
--
ALTER TABLE `obstacles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `partenaire`
--
ALTER TABLE `partenaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `region`
--
ALTER TABLE `region`
  MODIFY `id_region` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `capacitedaccueil`
--
ALTER TABLE `capacitedaccueil`
  ADD CONSTRAINT `capacitedaccueil_ibfk_1` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `capacitedaccueil_ibfk_2` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `etablissement`
--
ALTER TABLE `etablissement`
  ADD CONSTRAINT `etablissement_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `formateur`
--
ALTER TABLE `formateur`
  ADD CONSTRAINT `formateur_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `formateur_ibfk_2` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `formation`
--
ALTER TABLE `formation`
  ADD CONSTRAINT `formation_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `formation_ibfk_2` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD CONSTRAINT `materiel_ibfk_1` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `materiel_ibfk_2` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `metierporteur`
--
ALTER TABLE `metierporteur`
  ADD CONSTRAINT `metierporteur_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `metierporteur_ibfk_2` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `obstacles`
--
ALTER TABLE `obstacles`
  ADD CONSTRAINT `obstacles_ibfk_1` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `obstacles_ibfk_2` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `partenaire`
--
ALTER TABLE `partenaire`
  ADD CONSTRAINT `partenaire_ibfk_1` FOREIGN KEY (`id_etablissement`) REFERENCES `etablissement` (`id_etablissement`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `partenaire_ibfk_2` FOREIGN KEY (`id_region`) REFERENCES `region` (`id_region`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
