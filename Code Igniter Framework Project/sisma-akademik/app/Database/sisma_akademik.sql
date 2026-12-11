-- Sisma Akademik | Impor sekali melalui tab Import pada halaman utama phpMyAdmin.
-- Berisi struktur MariaDB, data dari instalasi SQLite sebelumnya, dan catatan migrasi.
CREATE DATABASE sisma_akademik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sisma_akademik;

/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `users` (`id`, `nama`, `email`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES (1,'Admin Akademik','admin@sisma.test','$2y$10$.dOGN4NL2mxsF0DdivndEeyQnqSqgwgYR9qX4CdxcFNEyqSE6QGyq','admin','2026-12-11 19:42:54','2026-12-11 19:42:54'),(2,'Staf Akademik','staf@sisma.test','$2y$10$/MbOE5saoRHuNLfJg1lf1ejYzCvQpHujziDG6K.7B60ccHmyIdHyS','staf','2026-12-11 19:42:54','2026-12-11 19:42:54');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mahasiswa` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `angkatan` smallint(5) unsigned NOT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `email`, `prodi`, `angkatan`, `foto`, `created_at`, `updated_at`) VALUES (1,'5025241001','Aditya Pratama','aditya@mhs.sisma.test','Teknik Informatika',2024,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(2,'5025241002','Keisya Anindita','keisya@mhs.sisma.test','Teknik Informatika',2024,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(3,'5025241003','Muhammad Rafi','rafi@mhs.sisma.test','Teknik Informatika',2024,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(4,'5025231004','Nadia Ramadhani','nadia@mhs.sisma.test','Sistem Informasi',2023,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(5,'5025251005','Alif Maulana','alif@mhs.sisma.test','Sistem Informasi',2025,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(6,'5025241006','Dinda Maharani','dinda@mhs.sisma.test','Teknik Informatika',2024,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(7,'5025251007','Fajar Wicaksono','fajar@mhs.sisma.test','Teknologi Informasi',2025,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(8,'5025251008','Salsabila Putri','salsabila@mhs.sisma.test','Teknik Informatika',2025,NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dosen` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nidn` varchar(20) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nidn` (`nidn`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `dosen` (`id`, `nidn`, `nama`, `email`, `prodi`, `foto`, `created_at`, `updated_at`) VALUES (1,'0011018001','Dr. Arif Santoso','arif@sisma.test','Teknik Informatika',NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(2,'0015028202','Dr. Maya Lestari','maya@sisma.test','Sistem Informasi',NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(3,'0020038503','Rendra Wijaya, M.Kom.','rendra@sisma.test','Teknik Informatika',NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(4,'0025058704','Citra Permata, M.T.','citra@sisma.test','Teknologi Informasi',NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(5,'0016088105','Dr. Dian Puspita','dian@sisma.test','Teknik Informatika',NULL,'2026-12-11 19:42:54','2026-12-11 19:42:54');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mata_kuliah` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `sks` smallint(5) unsigned NOT NULL,
  `semester` smallint(5) unsigned NOT NULL,
  `dosen_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  KEY `dosen_id` (`dosen_id`),
  CONSTRAINT `mata_kuliah_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `mata_kuliah` (`id`, `kode`, `nama`, `sks`, `semester`, `dosen_id`, `created_at`, `updated_at`) VALUES (1,'IF101','Dasar Pemrograman',4,1,1,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(2,'IF204','Struktur Data',3,2,1,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(3,'IF301','Basis Data',3,3,5,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(4,'IF305','Jaringan Komputer',3,3,4,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(5,'IF410','Rekayasa Perangkat Lunak',3,4,3,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(6,'SI401','Pemodelan Proses Bisnis',3,4,2,'2026-12-11 19:42:54','2026-12-11 19:42:54'),(7,'IF502','Pemrograman Berbasis Kerangka Kerja',3,5,3,'2026-12-11 19:42:54','2026-12-11 19:42:54');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES (1,'2026-12-11-000001','App\\Database\\Migrations\\CreateAcademicTables','default','App',1796994070,1);
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

