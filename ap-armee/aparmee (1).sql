-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 12 déc. 2025 à 14:10
-- Version du serveur : 5.7.40
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `aparmee`
--

-- --------------------------------------------------------

--
-- Structure de la table `equipe`
--

DROP TABLE IF EXISTS `equipe`;
CREATE TABLE IF NOT EXISTS `equipe` (
  `ID` char(32) NOT NULL,
  `NOM` char(32) DEFAULT NULL,
  `POINTS` char(32) DEFAULT NULL,
  `IMAGE` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `equipe`
--

INSERT INTO `equipe` (`ID`, `NOM`, `POINTS`, `IMAGE`) VALUES
('EQUIPE_87730afc', 'Team Alpha', '2500', NULL),
('EQUIPE_877314fa', 'Team Beta', '2200', NULL),
('EQUIPE_87731ee0', 'Team Gamma', '1800', NULL),
('EQUIPE_87733070', 'Team Delta', '2100', NULL),
('EQUIPE_87733fea', 'Team Epsilon', '1900', NULL),
('EQUIPE_87734a39', 'Team Zeta', '2300', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `jouer`
--

DROP TABLE IF EXISTS `jouer`;
CREATE TABLE IF NOT EXISTS `jouer` (
  `ID` char(32) NOT NULL,
  `ID_1` char(32) NOT NULL,
  PRIMARY KEY (`ID`,`ID_1`),
  KEY `FK_JOUER_MATCHS` (`ID_1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `jouer`
--

INSERT INTO `jouer` (`ID`, `ID_1`) VALUES
('EQUIPE_87730afc', 'MATCH_8773c341'),
('EQUIPE_87733070', 'MATCH_8773c341'),
('EQUIPE_87733070', 'MATCH_8773dd5b'),
('EQUIPE_87733fea', 'MATCH_8773dd5b'),
('EQUIPE_87730afc', 'MATCH_8773f262'),
('EQUIPE_87731ee0', 'MATCH_8773f262');

-- --------------------------------------------------------

--
-- Structure de la table `manche`
--

DROP TABLE IF EXISTS `manche`;
CREATE TABLE IF NOT EXISTS `manche` (
  `ID` char(32) NOT NULL,
  `SCORE` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `manche`
--

INSERT INTO `manche` (`ID`, `SCORE`) VALUES
('MANCHE_8773c34f', '30-15'),
('MANCHE_8773dd69', '18-22'),
('MANCHE_8773f271', '15-20');

-- --------------------------------------------------------

--
-- Structure de la table `matchs`
--

DROP TABLE IF EXISTS `matchs`;
CREATE TABLE IF NOT EXISTS `matchs` (
  `ID` char(32) NOT NULL,
  `ID_COMPOSER` char(32) NOT NULL,
  `ID_INCLUE` char(32) NOT NULL,
  `SCOREEQ1` char(32) DEFAULT NULL,
  `SCOREEQ2` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `FK_MATCHS_TOURNOI` (`ID_COMPOSER`),
  KEY `FK_MATCHS_MANCHE` (`ID_INCLUE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `matchs`
--

INSERT INTO `matchs` (`ID`, `ID_COMPOSER`, `ID_INCLUE`, `SCOREEQ1`, `SCOREEQ2`) VALUES
('MATCH_8773c341', 'TOURNOI_877357da', 'MANCHE_8773c34f', '30', '15'),
('MATCH_8773dd5b', 'TOURNOI_877357da', 'MANCHE_8773dd69', '18', '22'),
('MATCH_8773f262', 'TOURNOI_8773622a', 'MANCHE_8773f271', '15', '20');

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

DROP TABLE IF EXISTS `membre`;
CREATE TABLE IF NOT EXISTS `membre` (
  `ID` char(32) NOT NULL,
  `ID_REL_3` char(32) NOT NULL,
  `PSEUDO` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `FK_MEMBRE_EQUIPE` (`ID_REL_3`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `membre`
--

INSERT INTO `membre` (`ID`, `ID_REL_3`, `PSEUDO`) VALUES
('MEMBRE_87745f53', 'EQUIPE_87730afc', 'BobDavis'),
('MEMBRE_87746966', 'EQUIPE_87730afc', 'GraceBrown'),
('MEMBRE_8774745b', 'EQUIPE_87730afc', 'FrankGarcia'),
('MEMBRE_87747f0a', 'EQUIPE_877314fa', 'FrankSmith'),
('MEMBRE_877489b2', 'EQUIPE_877314fa', 'JackSmith'),
('MEMBRE_877494c8', 'EQUIPE_877314fa', 'EvaGarcia'),
('MEMBRE_87749f79', 'EQUIPE_87731ee0', 'EvaMartinez'),
('MEMBRE_8774a964', 'EQUIPE_87731ee0', 'AliceRodriguez'),
('MEMBRE_8774b44d', 'EQUIPE_87731ee0', 'JackRodriguez'),
('MEMBRE_8774bf5d', 'EQUIPE_87733070', 'EvaDavis'),
('MEMBRE_8774c9bd', 'EQUIPE_87733070', 'CharlieBrown'),
('MEMBRE_8774d43e', 'EQUIPE_87733070', 'JackJones'),
('MEMBRE_8774dee1', 'EQUIPE_87733fea', 'EvaBrown'),
('MEMBRE_8774e953', 'EQUIPE_87733fea', 'FrankJohnson'),
('MEMBRE_8774f3e6', 'EQUIPE_87733fea', 'JackMiller'),
('MEMBRE_8774fe7d', 'EQUIPE_87734a39', 'EvaJones'),
('MEMBRE_877508b1', 'EQUIPE_87734a39', 'FrankDavis');

-- --------------------------------------------------------

--
-- Structure de la table `participer`
--

DROP TABLE IF EXISTS `participer`;
CREATE TABLE IF NOT EXISTS `participer` (
  `ID` char(32) NOT NULL,
  `ID_1` char(32) NOT NULL,
  PRIMARY KEY (`ID`,`ID_1`),
  KEY `FK_PARTICIPER_TOURNOI` (`ID_1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `participer`
--

INSERT INTO `participer` (`ID`, `ID_1`) VALUES
('EQUIPE_877314fa', 'TOURNOI_877357da'),
('EQUIPE_87734a39', 'TOURNOI_877357da'),
('EQUIPE_87730afc', 'TOURNOI_8773622a'),
('EQUIPE_87733fea', 'TOURNOI_8773622a'),
('EQUIPE_87731ee0', 'TOURNOI_87736daa'),
('EQUIPE_87734a39', 'TOURNOI_87736daa');

-- --------------------------------------------------------

--
-- Structure de la table `tournoi`
--

DROP TABLE IF EXISTS `tournoi`;
CREATE TABLE IF NOT EXISTS `tournoi` (
  `ID` char(32) NOT NULL,
  `ID_GAGNANT` char(32) DEFAULT NULL,
  `ID_REL_1` char(32) NOT NULL,
  `NOM` char(32) DEFAULT NULL,
  `NOMJEU` char(32) DEFAULT NULL,
  `DATEDEB` char(32) DEFAULT NULL,
  `DATEFIN` char(32) DEFAULT NULL,
  `DATDEBINSCR` char(32) DEFAULT NULL,
  `DATEFININSCR` char(32) DEFAULT NULL,
  `TYPEDETOURNOI` char(32) DEFAULT NULL,
  `STATUTS` char(32) DEFAULT NULL,
  `NBREINSCRIPTION` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `FK_TOURNOI_EQUIPE` (`ID_GAGNANT`),
  KEY `FK_TOURNOI_USER` (`ID_REL_1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `tournoi`
--

INSERT INTO `tournoi` (`ID`, `ID_GAGNANT`, `ID_REL_1`, `NOM`, `NOMJEU`, `DATEDEB`, `DATEFIN`, `DATDEBINSCR`, `DATEFININSCR`, `TYPEDETOURNOI`, `STATUTS`, `NBREINSCRIPTION`) VALUES
('TOURNOI_877357da', 'EQUIPE_87730afc', 'USER_7428e4d0', 'Championnat de Printemps 2025', 'League of Legends', '2025-12-13', '2026-01-11', NULL, NULL, NULL, 'En cours', '4'),
('TOURNOI_8773622a', 'EQUIPE_87730afc', 'USER_7428eea0', 'Coupe d\'Hiver 2024', 'Counter-Strike 2', '2025-12-13', '2026-01-11', NULL, NULL, NULL, 'Terminé', '4'),
('TOURNOI_87736daa', 'EQUIPE_87730afc', 'USER_7428f74e', 'Open Valorant', 'Valorant', '2025-12-13', '2026-01-11', NULL, NULL, NULL, 'Planifié', '4');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `ID` char(32) NOT NULL,
  `EMAIL` char(32) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `NAME` char(32) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `idx_email` (`EMAIL`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`ID`, `EMAIL`, `PASSWORD`, `NAME`) VALUES
('USER_7428e4d0', 'admin@example.com', '$2y$10$uiTBXQHh3TdUmHWBOWiDj.3ArqupcCdSksrT2E1H3tSf8iUZ/NAi6', 'Administrateur'),
('USER_7428eea0', 'coach1@example.com', '$2y$10$ure9cq6S5qnddHUIQp15WOLnHG0406dIEHd299RywDg9Y0XYWSguS', 'Coach Alpha'),
('USER_7428f74e', 'coach2@example.com', '$2y$10$YqgLD.axvJ.dAEF.lysqPuFl8QSxoFTZk/QVarpE7VgMuPt5wZDx6', 'Coach Beta');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `jouer`
--
ALTER TABLE `jouer`
  ADD CONSTRAINT `jouer_ibfk_1` FOREIGN KEY (`ID`) REFERENCES `equipe` (`ID`),
  ADD CONSTRAINT `jouer_ibfk_2` FOREIGN KEY (`ID_1`) REFERENCES `matchs` (`ID`);

--
-- Contraintes pour la table `matchs`
--
ALTER TABLE `matchs`
  ADD CONSTRAINT `matchs_ibfk_1` FOREIGN KEY (`ID_COMPOSER`) REFERENCES `tournoi` (`ID`),
  ADD CONSTRAINT `matchs_ibfk_2` FOREIGN KEY (`ID_INCLUE`) REFERENCES `manche` (`ID`);

--
-- Contraintes pour la table `membre`
--
ALTER TABLE `membre`
  ADD CONSTRAINT `membre_ibfk_1` FOREIGN KEY (`ID_REL_3`) REFERENCES `equipe` (`ID`);

--
-- Contraintes pour la table `participer`
--
ALTER TABLE `participer`
  ADD CONSTRAINT `participer_ibfk_1` FOREIGN KEY (`ID`) REFERENCES `equipe` (`ID`),
  ADD CONSTRAINT `participer_ibfk_2` FOREIGN KEY (`ID_1`) REFERENCES `tournoi` (`ID`);

--
-- Contraintes pour la table `tournoi`
--
ALTER TABLE `tournoi`
  ADD CONSTRAINT `tournoi_ibfk_1` FOREIGN KEY (`ID_GAGNANT`) REFERENCES `equipe` (`ID`),
  ADD CONSTRAINT `tournoi_ibfk_2` FOREIGN KEY (`ID_REL_1`) REFERENCES `user` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
