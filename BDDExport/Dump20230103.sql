-- MySQL dump 10.13  Distrib 8.0.19, for macos10.15 (x86_64)
--
-- Host: localhost    Database: photoforyou2
-- ------------------------------------------------------
-- Server version	5.7.25

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `idMenu` int(3) NOT NULL,
  `nomMenu` varchar(45) NOT NULL,
  `Lien` varchar(45) DEFAULT NULL,
  `Habilitation` char(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`idMenu`),
  UNIQUE KEY `nomMenu_UNIQUE` (`nomMenu`),
  UNIQUE KEY `Lien_UNIQUE` (`Lien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `selector` char(16) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `selector_UNIQUE` (`selector`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Menu utilisable selon les habilitations : A (administrateur), C (client),
-- P (photographe) et V (visiteur).
--
INSERT INTO `menu` (`idMenu`, `nomMenu`, `Lien`, `Habilitation`) VALUES
(1, 'Photos', '', 'ACPV'),
(2, 'Tarifs', 'abonnements.php', 'C'),
(3, 'Nous contacter', '', 'ACPV'),
(5, 'Votre profil', '', 'CP'),
(11, 'Acheter des photos', 'acheterPhotos.php', 'AC'),
(12, 'Ajouter une photo', 'ajoutImage.php', 'AP'),
(13, 'Rechercher des photos', 'recherchePhoto.php', 'ACPV'),
(31, 'Google Map', 'emplacement.php', 'ACPV'),
(51, 'Modifier le profil', 'profil.php', 'CP'),
(52, 'Supprimer un utilisateur', 'suprUser.php', 'A'),
(54, 'Supprimer mon profil', 'supprMonProfil.php', 'CPA'),
(55, 'Acheter des crédits', 'acheterCredits.php', 'C');

--
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id_photo` int(11) NOT NULL,
  `nom_photo` varchar(20) NOT NULL,
  `taille_pixels_x` int(11) NOT NULL,
  `taille_pixels_y` int(11) NOT NULL,
  `poids` int(11) NOT NULL,
  `nbrdephoto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(30) NOT NULL,
  `Prenom` varchar(30) NOT NULL,
  `Type` varchar(30) NOT NULL,
  `Mail` varchar(50) NOT NULL,
  `Mdp` varchar(255) NOT NULL,
  `Credit` int(11) NOT NULL DEFAULT '0',
  `Abonnement` varchar(20) DEFAULT NULL,
  `DateDebutAbonnement` date DEFAULT NULL,
  `EssaiUtilise` tinyint(1) NOT NULL DEFAULT '0',
  `Photo` varchar(145) DEFAULT NULL COMMENT 'Chemin de la photo de profil du photographe',
  `AdresseFacturation` varchar(255) DEFAULT NULL,
  `Societe` varchar(100) DEFAULT NULL,
  `NomPublic` varchar(60) DEFAULT NULL,
  `Biographie` text,
  `SiteWebPhotographe` varchar(255) DEFAULT NULL,
  `EmailPromo` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `mail_UNIQUE` (`Mail`)
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-01-03 10:18:45
