/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - toko_elektronik
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`toko_elektronik` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `toko_elektronik`;

/*Table structure for table `barang` */

DROP TABLE IF EXISTS `barang`;

CREATE TABLE `barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `satuan` varchar(255) DEFAULT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `barang_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `barang` */

insert  into `barang`(`id`,`kode`,`nama`,`kategori`,`stok`,`satuan`,`harga_beli`,`harga_jual`,`deskripsi`,`aktif`,`created_at`,`updated_at`) values 
(1,'TV32','TV LED 32\"','TV',2,'unit',2100000.00,2600000.00,NULL,1,'2025-12-01 05:19:13','2025-12-17 01:37:53'),
(2,'KULKAS2','Kulkas 2 Pintu','Kulkas',3,'unit',3500000.00,4200000.00,NULL,1,'2025-12-01 05:19:13','2025-12-14 10:50:02'),
(3,'MCUCI','Mesin Cuci','Mesin Cuci',3,'unit',2800000.00,3300000.00,NULL,1,'2025-12-01 05:19:13','2025-12-04 05:01:24'),
(4,'HPAN','HP Android','HP',2,'unit',1800000.00,2200000.00,NULL,1,'2025-12-01 05:19:13','2025-12-16 06:04:58'),
(5,'HDMI2','Kabel HDMI 2m','Aksesoris',2,'pcs',30000.00,50000.00,NULL,1,'2025-12-01 05:19:13','2025-12-17 01:37:53'),
(6,'Lamp','Lampu kuning','Lampu',91,'1',15000.00,20000.00,'Ini Lampu',1,'2025-12-16 06:06:58','2025-12-16 17:12:21'),
(7,'MOUSE','Mouse Lucitik','Mouse',101,'pcs',50000.00,60000.00,'Ini Mouse gemink',1,'2025-12-16 06:11:44','2025-12-16 07:21:26'),
(8,'Keyboard','Keyboard V75','Keyboard',45,'pcs',300000.00,320000.00,'Ini Keyboarddd',1,'2025-12-16 17:20:50','2025-12-17 01:21:12');

/*Table structure for table `barang_masuk` */

DROP TABLE IF EXISTS `barang_masuk`;

CREATE TABLE `barang_masuk` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `barang_masuk_supplier_id_foreign` (`supplier_id`),
  KEY `barang_masuk_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `barang_masuk_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`),
  CONSTRAINT `barang_masuk_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `barang_masuk` */

insert  into `barang_masuk`(`id`,`supplier_id`,`pengguna_id`,`tanggal`,`total`,`catatan`,`created_at`,`updated_at`) values 
(1,1,NULL,'2025-12-01',51600000.00,'Pengisian awal stok','2025-12-01 05:19:13','2025-12-01 05:19:13'),
(2,1,1,'2025-12-16',50000.00,'Kabel HDMI mantap','2025-12-16 06:03:53','2025-12-16 06:03:53'),
(3,1,1,'2025-12-15',0.00,NULL,'2025-12-16 06:04:58','2025-12-16 06:04:58'),
(4,1,1,'2025-12-16',1500000.00,NULL,'2025-12-16 06:07:48','2025-12-16 06:07:48'),
(5,1,1,'2025-12-16',100000.00,NULL,'2025-12-16 06:12:04','2025-12-16 06:12:04');

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `detail_barang_masuk` */

DROP TABLE IF EXISTS `detail_barang_masuk`;

CREATE TABLE `detail_barang_masuk` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `barang_masuk_id` bigint(20) unsigned NOT NULL,
  `barang_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_barang_masuk_barang_masuk_id_foreign` (`barang_masuk_id`),
  KEY `detail_barang_masuk_barang_id_foreign` (`barang_id`),
  CONSTRAINT `detail_barang_masuk_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  CONSTRAINT `detail_barang_masuk_barang_masuk_id_foreign` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `detail_barang_masuk` */

insert  into `detail_barang_masuk`(`id`,`barang_masuk_id`,`barang_id`,`jumlah`,`harga_beli`,`subtotal`,`created_at`,`updated_at`) values 
(1,1,1,5,2100000.00,10500000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(2,1,2,5,3500000.00,17500000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(3,1,3,5,2800000.00,14000000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(4,1,4,5,1800000.00,9000000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(5,1,5,20,30000.00,600000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(6,2,5,1,50000.00,50000.00,'2025-12-16 06:03:53','2025-12-16 06:03:53'),
(7,3,4,1,0.00,0.00,'2025-12-16 06:04:58','2025-12-16 06:04:58'),
(8,4,6,100,15000.00,1500000.00,'2025-12-16 06:07:48','2025-12-16 06:07:48'),
(9,5,7,2,50000.00,100000.00,'2025-12-16 06:12:04','2025-12-16 06:12:04');

/*Table structure for table `detail_penjualan` */

DROP TABLE IF EXISTS `detail_penjualan`;

CREATE TABLE `detail_penjualan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `penjualan_id` bigint(20) unsigned NOT NULL,
  `barang_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon_item` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_penjualan_penjualan_id_foreign` (`penjualan_id`),
  KEY `detail_penjualan_barang_id_foreign` (`barang_id`),
  CONSTRAINT `detail_penjualan_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  CONSTRAINT `detail_penjualan_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `detail_penjualan` */

insert  into `detail_penjualan`(`id`,`penjualan_id`,`barang_id`,`jumlah`,`harga_jual`,`diskon_item`,`subtotal`,`created_at`,`updated_at`) values 
(1,1,1,1,2600000.00,0.00,2600000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(2,1,2,1,4200000.00,0.00,4200000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(3,1,3,1,3300000.00,0.00,3300000.00,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(4,2,5,1,50000.00,0.00,50000.00,'2025-12-01 05:20:52','2025-12-01 05:20:52'),
(5,3,4,2,2200000.00,0.00,4400000.00,'2025-12-02 17:54:30','2025-12-02 17:54:30'),
(6,4,5,10,50000.00,0.00,500000.00,'2025-12-03 01:13:07','2025-12-03 01:13:07'),
(7,5,5,1,50000.00,0.00,50000.00,'2025-12-04 05:01:24','2025-12-04 05:01:24'),
(8,5,4,1,2200000.00,0.00,2200000.00,'2025-12-04 05:01:24','2025-12-04 05:01:24'),
(9,5,3,1,3300000.00,0.00,3300000.00,'2025-12-04 05:01:24','2025-12-04 05:01:24'),
(10,6,5,2,50000.00,0.00,100000.00,'2025-12-14 10:48:41','2025-12-14 10:48:41'),
(11,7,2,1,4200000.00,0.00,4200000.00,'2025-12-14 10:50:02','2025-12-14 10:50:02'),
(12,8,4,1,2200000.00,0.00,2200000.00,'2025-12-16 05:50:28','2025-12-16 05:50:28'),
(13,8,1,1,2600000.00,0.00,2600000.00,'2025-12-16 05:50:28','2025-12-16 05:50:28'),
(14,9,5,1,50000.00,0.00,50000.00,'2025-12-16 06:00:55','2025-12-16 06:00:55'),
(15,10,5,1,50000.00,0.00,50000.00,'2025-12-16 06:01:08','2025-12-16 06:01:08'),
(16,11,5,1,50000.00,0.00,50000.00,'2025-12-16 06:01:16','2025-12-16 06:01:16'),
(17,12,5,1,50000.00,0.00,50000.00,'2025-12-16 06:01:43','2025-12-16 06:01:43'),
(18,13,5,2,50000.00,0.00,100000.00,'2025-12-16 07:11:06','2025-12-16 07:11:06'),
(19,14,7,1,60000.00,0.00,60000.00,'2025-12-16 07:21:26','2025-12-16 07:21:26'),
(20,15,6,8,20000.00,0.00,160000.00,'2025-12-16 08:31:39','2025-12-16 08:31:39'),
(21,16,6,3,20000.00,0.00,60000.00,'2025-12-16 16:21:26','2025-12-16 16:21:26'),
(22,17,6,3,20000.00,0.00,60000.00,'2025-12-16 17:12:21','2025-12-16 17:12:21'),
(23,18,8,5,320000.00,0.00,1600000.00,'2025-12-17 01:21:12','2025-12-17 01:21:12'),
(24,19,5,3,50000.00,0.00,150000.00,'2025-12-17 01:37:53','2025-12-17 01:37:53'),
(25,19,1,1,2600000.00,0.00,2600000.00,'2025-12-17 01:37:53','2025-12-17 01:37:53');

/*Table structure for table `diskon` */

DROP TABLE IF EXISTS `diskon`;

CREATE TABLE `diskon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `tipe` enum('persen','nominal') NOT NULL,
  `nilai` decimal(12,2) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `mulai` date DEFAULT NULL,
  `berakhir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `diskon` */

insert  into `diskon`(`id`,`nama`,`tipe`,`nilai`,`aktif`,`mulai`,`berakhir`,`created_at`,`updated_at`) values 
(1,'Diskon Akhir Tahun 10%','persen',10.00,1,NULL,NULL,'2025-12-01 05:19:13','2025-12-01 05:19:13');

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2025_11_30_160729_create_barang_table',1),
(5,'2025_11_30_160737_create_supplier_table',1),
(6,'2025_11_30_160746_create_barang_masuk_table',1),
(7,'2025_11_30_160758_create_detail_barang_masuk_table',1),
(8,'2025_11_30_160809_create_penjualan_table',1),
(9,'2025_11_30_160826_create_detail_penjualan_table',1),
(10,'2025_11_30_160837_create_diskon_table',1);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `pengguna` */

DROP TABLE IF EXISTS `pengguna`;

CREATE TABLE `pengguna` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `pengguna` */

insert  into `pengguna`(`id`,`name`,`email`,`email_verified_at`,`password`,`peran`,`aktif`,`remember_token`,`created_at`,`updated_at`) values 
(1,'Zidan','zidan@gmail.com',NULL,'$2y$12$Apbgy/LR6Ek3CJ2zBeIYE.G8iSsAE.sweCFMksen99YP5v9nVqjD2','admin',1,'AI5mOKeM6Hj4dIb5Lt6edTAFws6GjplJmPAJzWyorePhcDGPylie3GMHpZdM','2025-11-30 16:23:12','2025-11-30 16:23:12'),
(2,'Ali','ali@gmail.com',NULL,'$2y$12$julAj5BBUz0nISMjb6kqEOJIA5vonlwcBC.tG2MaeTGGpT4bZsDH.','kasir',1,'OyDtggPH6fw0G2ZaMnBeeCZn4XViOKKuWq77AeIu4FO9JYzHSxTckdtfctr7','2025-11-30 16:27:52','2025-12-17 00:23:43'),
(6,'Fufa','fufa@gmail.com',NULL,'$2y$12$XcjHJwr7muoJQL2xc0RV4.aR9OyQyVXLvM6d99RJT7JrwYqKX1/Jy','kasir',0,'cTlDhOzOcQXcFhutKB65zRqJpGWCStwG9UxQlLOcLJREjSzSaKheAUT5i7Ux','2025-12-16 17:09:54','2025-12-16 17:15:22');

/*Table structure for table `penjualan` */

DROP TABLE IF EXISTS `penjualan`;

CREATE TABLE `penjualan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `nomor_struk` varchar(255) NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kembalian` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_pembayaran` enum('tunai','non_tunai') NOT NULL DEFAULT 'tunai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penjualan_nomor_struk_unique` (`nomor_struk`),
  KEY `penjualan_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `penjualan_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `penjualan` */

insert  into `penjualan`(`id`,`pengguna_id`,`tanggal`,`nomor_struk`,`total`,`diskon_total`,`bayar`,`kembalian`,`metode_pembayaran`,`created_at`,`updated_at`) values 
(1,NULL,'2025-12-01 05:19:13','TRX-2PUQPR48',10100000.00,1010000.00,9090000.00,0.00,'tunai','2025-12-01 05:19:13','2025-12-01 05:19:13'),
(2,2,'2025-12-01 05:20:52','TRX-PJW5FU5O',50000.00,0.00,0.00,0.00,'tunai','2025-12-01 05:20:52','2025-12-01 05:20:52'),
(3,2,'2025-12-02 17:54:30','TRX-KDSK2MSM',4400000.00,0.00,5000000.00,600000.00,'tunai','2025-12-02 17:54:30','2025-12-02 17:54:30'),
(4,2,'2025-12-03 01:13:07','TRX-OPO4DILL',500000.00,0.00,500000.00,0.00,'tunai','2025-12-03 01:13:07','2025-12-03 01:13:07'),
(5,2,'2025-12-04 05:01:24','TRX-MQMEXWIB',5550000.00,0.00,6000000.00,450000.00,'tunai','2025-12-04 05:01:24','2025-12-04 05:01:24'),
(6,1,'2025-12-14 10:48:41','TRX-PXPU5LKN',100000.00,0.00,1000000.00,900000.00,'tunai','2025-12-14 10:48:41','2025-12-14 10:48:41'),
(7,2,'2025-12-14 10:50:02','TRX-HUXGHYNT',4200000.00,0.00,43000000.00,38800000.00,'tunai','2025-12-14 10:50:02','2025-12-14 10:50:02'),
(8,2,'2025-12-16 05:50:28','TRX-FUAPXPTM',4800000.00,0.00,0.00,0.00,'non_tunai','2025-12-16 05:50:28','2025-12-16 05:50:28'),
(9,2,'2025-12-16 06:00:55','TRX-ZSKNIH5M',50000.00,50000.00,2200000.00,2200000.00,'tunai','2025-12-16 06:00:55','2025-12-16 06:00:55'),
(10,2,'2025-12-16 06:01:08','TRX-MAZRMXV9',50000.00,100.00,2200000.00,2150100.00,'tunai','2025-12-16 06:01:08','2025-12-16 06:01:08'),
(11,2,'2025-12-16 06:01:16','TRX-BVBEE52S',50000.00,10000.00,2200000.00,2160000.00,'tunai','2025-12-16 06:01:16','2025-12-16 06:01:16'),
(12,2,'2025-12-16 06:01:43','TRX-QSRFPG2E',50000.00,25000.00,2200000.00,2175000.00,'tunai','2025-12-16 06:01:43','2025-12-16 06:01:43'),
(13,1,'2025-12-16 07:11:06','TRX-OKL6JJQ8',100000.00,20000.00,0.00,0.00,'non_tunai','2025-12-16 07:11:06','2025-12-16 07:11:06'),
(14,2,'2025-12-16 07:21:26','TRX-WITYQNQL',60000.00,3000.00,100000.00,43000.00,'tunai','2025-12-16 07:21:26','2025-12-16 07:21:26'),
(15,2,'2025-12-16 08:31:39','TRX-ZN1YLCHM',160000.00,8000.00,0.00,0.00,'non_tunai','2025-12-16 08:31:39','2025-12-16 08:31:39'),
(16,2,'2025-12-16 16:21:25','TRX-FU5QE5YF',60000.00,0.00,60000.00,0.00,'tunai','2025-12-16 16:21:25','2025-12-16 16:21:25'),
(17,6,'2025-12-16 17:12:21','TRX-SUPBNNHN',60000.00,1200.00,0.00,0.00,'non_tunai','2025-12-16 17:12:21','2025-12-16 17:12:21'),
(18,2,'2025-12-17 01:21:12','TRX-M9EHNRON',1600000.00,0.00,1600000.00,0.00,'tunai','2025-12-17 01:21:12','2025-12-17 01:21:12'),
(19,2,'2025-12-17 01:37:52','TRX-LZZETPML',2750000.00,137500.00,5000000.00,2387500.00,'tunai','2025-12-17 01:37:52','2025-12-17 01:37:52');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('7HUrw5VfFmlj2hFNivWkhZevcuZVzej3NscMBfal',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNjhjYTRZcVlncGRENXpXTmhrUjdMY2NWU0d3eVFuOXFSZDBFRXlURiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW5qdWFsYW4vcml3YXlhdCI7czo1OiJyb3V0ZSI7czoxNzoicGVuanVhbGFuLnJpd2F5YXQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=',1765935952);

/*Table structure for table `supplier` */

DROP TABLE IF EXISTS `supplier`;

CREATE TABLE `supplier` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `supplier` */

insert  into `supplier`(`id`,`nama`,`telepon`,`email`,`kontak`,`alamat`,`keterangan`,`created_at`,`updated_at`) values 
(1,'PT Sumber Elektronik','021-123456','info@sumber.com','Budi','Jl. Raya No.1, Jakarta',NULL,'2025-12-01 05:19:13','2025-12-01 05:19:13'),
(2,'Lampu kuning','1230291871','Ube@gmail.id','2322','Ngadiluwih','Ini Ube','2025-12-16 06:25:17','2025-12-16 06:25:17');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
