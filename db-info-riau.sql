-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table db-info-riau.kabupaten_kota
CREATE TABLE IF NOT EXISTS `kabupaten_kota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_daerah` varchar(100) NOT NULL,
  `jenis` enum('Kota','Kabupaten') NOT NULL,
  `ibu_kota` varchar(100) DEFAULT NULL,
  `julukan` varchar(100) DEFAULT NULL,
  `luas` varchar(50) DEFAULT NULL,
  `penduduk` varchar(50) DEFAULT NULL,
  `wisata_unggulan` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-info-riau.kabupaten_kota: ~4 rows (approximately)
INSERT INTO `kabupaten_kota` (`id`, `nama_daerah`, `jenis`, `ibu_kota`, `julukan`, `luas`, `penduduk`, `wisata_unggulan`, `deskripsi`, `updated_at`) VALUES
	(1, 'Kota Pekanbaru', 'Kota', 'Pekanbaru', 'Kota Bertuah', '632,26 km²', '± 1,03 Juta Jiwa', 'Masjid Agung An-Nur, Perpustakaan Soeman HS', 'Ibu kota sekaligus pusat pemerintahan, perdagangan, dan jasa di Provinsi Riau.', '2026-12-07 04:51:50'),
	(2, 'Kota Dumai', 'Kota', 'Dumai', 'Kota Pengantin Berseri', '1.623,38 km²', '± 330 Ribu Jiwa', 'Pantai Koneng, Hutan Wisata Bandar Bakau', 'Kota pelabuhan dan industri strategis di pesisir timur Sumatra yang berhadapan langsung dengan Selat Malaka.', '2026-12-07 04:51:50'),
	(3, 'Kabupaten Siak', 'Kabupaten', 'Siak Sri Indrapura', 'Negeri Istana', '8.556,09 km²', '± 480 Ribu Jiwa', 'Istana Siak Sri Indrapura, Jembatan Tengku Agung Sultanah Latifah', 'Pusat sejarah Kesultanan Siak dengan peninggalan arsitektur dan budaya Melayu yang terjaga.', '2026-12-07 04:51:50'),
	(4, 'Kabupaten Kampar', 'Kabupaten', 'Bangkinang', 'Serambi Mekkah Riau', '10.983,47 km²', '± 860 Ribu Jiwa', 'Candi Muara Takus, Ulu Kasok', 'Wilayah yang kaya akan sejarah peradaban kuno dan wisata alam perbukitan serta sungai.', '2026-12-07 04:51:50');

-- Dumping structure for table db-info-riau.profil_provinsi
CREATE TABLE IF NOT EXISTS `profil_provinsi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_provinsi` varchar(100) NOT NULL,
  `julukan` varchar(100) DEFAULT NULL,
  `ibu_kota` varchar(100) DEFAULT NULL,
  `luas_wilayah` varchar(50) DEFAULT NULL,
  `jumlah_penduduk` varchar(50) DEFAULT NULL,
  `sejarah_singkat` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-info-riau.profil_provinsi: ~1 rows (approximately)
INSERT INTO `profil_provinsi` (`id`, `nama_provinsi`, `julukan`, `ibu_kota`, `luas_wilayah`, `jumlah_penduduk`, `sejarah_singkat`) VALUES
	(1, 'Provinsi Riau', 'Bumi Lancang Kuning', 'Kota Pekanbaru', '87.023,66 km²', '± 6,6 Juta Jiwa', 'Provinsi di bagian tengah pesisir timur Sumatra yang dikenal sebagai pusat kebudayaan Melayu serta penghasil minyak bumi, gas alam, dan kelapa sawit.');

-- Dumping structure for table db-info-riau.users_admin
CREATE TABLE IF NOT EXISTS `users_admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-info-riau.users_admin: ~1 rows (approximately)
INSERT INTO `users_admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
	(1, 'admin', '$2y$10$780brJQqkvvoVyYK1gQk9u3dTXafAhm6VnkZnhQ3JL.UKvnlSJrmW', 'Administrator Riau');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
