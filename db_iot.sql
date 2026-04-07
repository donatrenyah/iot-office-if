-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.29 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.0.0.6468
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for dbdeteksi
CREATE DATABASE IF NOT EXISTS `db_iot` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_iot`;

-- Dumping structure for table dbdeteksi.tb_admin
CREATE TABLE IF NOT EXISTS `tb_admin` (
  `username` varchar(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`username`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table dbdeteksi.tb_admin: ~1 rows (approximately)
INSERT INTO `tb_admin` (`username`, `password`) VALUES
	('admin', 'admin');

-- Dumping structure for table dbdeteksi.tb_relay
CREATE TABLE IF NOT EXISTS `tb_relay` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lamp1` int NOT NULL DEFAULT '0',
  `automation` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- Dumping data for table dbdeteksi.tb_relay: ~1 rows (approximately)
INSERT INTO `tb_relay` (`id`, `lamp1`, `automation`) VALUES
	(1, 0, 0);

-- Dumping structure for table dbdeteksi.tb_sensor
CREATE TABLE IF NOT EXISTS `tb_sensor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `gas` int NOT NULL,
  `suhu` int NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

-- Dumping data for table dbdeteksi.tb_sensor: ~16 rows (approximately)
INSERT INTO `tb_sensor` (`id`, `gas`, `suhu`, `tanggal`) VALUES
	(1, 300, 26, '2025-05-19 00:53:27'),
	(2, 325, 26, '2025-05-19 00:53:29'),
	(3, 350, 26, '2025-05-19 00:53:39'),
	(4, 400, 26, '2025-05-19 00:53:34'),
	(5, 450, 26, '2025-05-19 00:53:37'),
	(6, 500, 26, '2025-05-19 00:53:42'),
	(7, 525, 27, '2025-05-19 00:53:43'),
	(8, 600, 27, '2025-05-19 00:53:44'),
	(9, 499, 27, '2025-05-19 00:53:45'),
	(10, 520, 27, '2025-05-19 00:53:46'),

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
