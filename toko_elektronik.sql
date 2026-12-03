-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: toko_elektronik
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `toko_elektronik`
--

/*!40000 DROP DATABASE IF EXISTS `toko_elektronik`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `toko_elektronik` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `toko_elektronik`;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `kategori_id` bigint(20) unsigned DEFAULT NULL,
  `tipe` varchar(255) DEFAULT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `stok_minimum` int(10) unsigned NOT NULL DEFAULT 5,
  `satuan` varchar(255) DEFAULT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `garansi_hari` int(10) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `barang_kode_unique` (`kode`),
  KEY `barang_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `barang_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_barang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES (1,'LMP-LED09','Lampu LED 9W Putih','Lampu & Penerangan',1,'LED Bulb','Philips',38,10,'pcs',24000.00,32000.00,365,'Lampu LED 9 Watt cahaya putih dingin (6500K), fitting E27, hemat energi.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(2,'LMP-LED12','Lampu LED 12W Putih','Lampu & Penerangan',1,'LED Bulb','Philips',26,10,'pcs',31000.00,42000.00,365,'Lampu LED 12 Watt cahaya putih terang untuk ruang tamu dan toko.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(3,'LMP-LED18','Lampu LED 18W Jumbo','Lampu & Penerangan',1,'LED Bulb','Hannochs',7,8,'pcs',45000.00,58000.00,90,'Lampu LED daya besar 18 Watt setara 150W pijar untuk ruangan luas.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(4,'LMP-DWN12','Downlight Panel LED 12W Bulat','Lampu & Penerangan',1,'Downlight','Panasonic',18,6,'pcs',48000.00,65000.00,90,'Lampu plafon tanam (inbow) tipis 12 Watt cahaya putih netral.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(5,'LMP-TL18','Lampu TL LED 18W 120cm + Kap','Lampu & Penerangan',1,'LED Tube / TL','Philips',14,5,'set',62000.00,82000.00,180,'Satu set lampu neon LED panjang 120 cm lengkap dengan rumah lampu.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(6,'LMP-SRT50','Lampu Sorot Floodlight LED 50W','Lampu & Penerangan',1,'Lampu Sorot','Visicom',4,5,'unit',95000.00,128000.00,30,'Lampu tembak luar ruangan tahan hujan (IP65) 50 Watt untuk halaman/toko.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(7,'LMP-EMG15','Lampu Emergency LED Charge 15W','Lampu & Penerangan',1,'Lampu Emergency','Luby',11,5,'unit',52000.00,72000.00,30,'Lampu otomatis menyala saat mati listrik, baterai tahan hingga 6 jam.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(8,'KBL-NYM215','Kabel NYM 2x1.5 mm (Roll 50m)','Kabel & Konduktor',2,'Kabel NYM','Eterna',9,4,'roll',315000.00,375000.00,0,'Kabel tembaga kaku isi 2 berisolasi ganda SNI untuk instalasi lampu & stop kontak.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(9,'KBL-NYM325','Kabel NYM 3x2.5 mm (Roll 50m)','Kabel & Konduktor',2,'Kabel NYM','Eterna',6,3,'roll',540000.00,635000.00,0,'Kabel instalasi utama isi 3 dengan kabel arde, standar SNI LMK.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(10,'KBL-NYA15M','Kabel Tunggal NYA 1.5 mm (Eceran/Meter)','Kabel & Konduktor',2,'Kabel NYA','Supreme',120,30,'meter',4500.00,6500.00,0,'Kabel kaku tunggal isi 1 untuk jalur pipa listrik dalam dinding.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(11,'KBL-NYYHY2','Kabel Serabut NYYHY 2x0.75 mm (Eceran/Meter)','Kabel & Konduktor',2,'Kabel Serabut NYYHY','Eterna',85,25,'meter',6000.00,8500.00,0,'Kabel fleksibel lentur untuk stop kontak portabel dan peralatan rumah.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(12,'KBL-ROLL10','Kabel Roll Box 10 Meter + Saklar','Kabel & Konduktor',2,'Kabel Roll / Ekstensi','Uticon',12,5,'unit',88000.00,115000.00,7,'Gulungan kabel ekstensi 10 meter dengan 4 lubang colokan dan lampu indikator.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(13,'KBL-HDMI2','Kabel HDMI Full HD 2 Meter','Kabel & Konduktor',2,'Kabel HDMI / Data','Vention',15,5,'pcs',28000.00,45000.00,7,'Kabel penghubung TV LED ke set top box, laptop, atau proyektor.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(14,'SKL-TGL01','Saklar Tunggal Tanam (Inbow)','Saklar & Stop Kontak',3,'Saklar Tunggal','Broco',34,10,'pcs',14000.00,21000.00,0,'Saklar lampu 1 tombol model tanam seri Galleo warna putih.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(15,'SKL-GND02','Saklar Seri Ganda Tanam (Inbow)','Saklar & Stop Kontak',3,'Saklar Ganda','Broco',28,10,'pcs',19000.00,27500.00,0,'Saklar lampu 2 tombol model tanam untuk mengontrol 2 lampu sekaligus.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(16,'SKL-STK01','Stop Kontak Dinding Arde 1 Lubang','Saklar & Stop Kontak',3,'Stop Kontak Dinding','Panasonic',22,8,'pcs',21000.00,30000.00,0,'Stop kontak tembok dengan pengaman arde dan pelindung anak.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(17,'SKL-TRM04','Stop Kontak Terminal 4 Lubang + Kabel 3m','Saklar & Stop Kontak',3,'Stop Kontak Terminal','Uticon',16,6,'pcs',54000.00,74000.00,7,'Terminal kuningan asli 4 lubang dilengkapi saklar on/off utama dan kabel 3 meter.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(18,'MCB-06A','MCB 1 Phase 6A (1300VA)','MCB & Panel Listrik',4,'MCB 1 Phase','Schneider',19,6,'pcs',44000.00,62000.00,90,'Pemutus arus otomatis Domae 6 Ampere untuk proteksi instalasi rumah 1300 Watt.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(19,'MCB-10A','MCB 1 Phase 10A (2200VA)','MCB & Panel Listrik',4,'MCB 1 Phase','Schneider',4,6,'pcs',45000.00,64000.00,90,'Pemutus arus otomatis Domae 10 Ampere untuk instalasi rumah 2200 Watt.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(20,'MCB-BOX04','Box MCB Tanam Isi 4 Group','MCB & Panel Listrik',4,'Box MCB','Presto',9,4,'unit',38000.00,55000.00,0,'Kotak pelindung MCB kapasitas hingga 4 modul dengan pintu transparan.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(21,'MCB-STB1000','Stabilizer Tegangan Matsunaga 1000W','MCB & Panel Listrik',4,'Stabilizer / AVR','Matsunaga',3,2,'unit',320000.00,415000.00,180,'Penstabil tegangan listrik otomatis 1000VA untuk kulkas, TV, atau komputer.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(22,'ELK-KPS16','Kipas Angin Berdiri 16 Inch','Elektronik Rumah Tangga',5,'Kipas Angin','Cosmos',8,3,'unit',235000.00,295000.00,365,'Kipas angin stand fan 3 kecepatan dengan timer dan baling-baling senyap.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(23,'ELK-STR01','Setrika Listrik Otomatis Anti Lengket','Elektronik Rumah Tangga',5,'Setrika Listrik','Philips',10,4,'unit',245000.00,310000.00,365,'Setrika 350W dengan tapak anti lengket dan pengatur suhu otomatis.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(24,'ELK-RICE18','Magic Com Rice Cooker 1.8 Liter','Elektronik Rumah Tangga',5,'Magic Com','Miyako',6,3,'unit',265000.00,335000.00,365,'Penanak nasi 3-in-1 (masak, kukus, hangatkan) kapasitas 1.8L.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(25,'ELK-TV32','TV LED Digital 32 Inch HD','Elektronik Rumah Tangga',5,'TV LED','Sharp',3,2,'unit',1750000.00,2150000.00,365,'Televisi LED 32 inch sudah mendukung siaran digital DVB-T2 tanpa STB.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(26,'AKS-FIT01','Fitting Plafon Segi E27 Keramik','Aksesoris & Alat Listrik',6,'Fitting Lampu','Broco',42,12,'pcs',9500.00,15000.00,0,'Rumah lampu tempel plafon bahan tahan panas dengan drat kuningan E27.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(27,'AKS-STK01','Steker Arde Bulat Heavy Duty','Aksesoris & Alat Listrik',6,'Steker / Colokan','Broco',36,10,'pcs',11000.00,17500.00,0,'Colokan listrik model L/lurus dengan pin kuningan tebal dan pengaman arde.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(28,'AKS-ISO01','Isolasi Listrik Hitam 3M 18mm','Aksesoris & Alat Listrik',6,'Isolasi Listrik','3M',48,15,'pcs',7500.00,12000.00,0,'Selotip isolasi kabel listrik tahan panas dan tidak mudah mengelupas.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(29,'AKS-TSP01','Tespen Obeng Cek Arus Listrik','Aksesoris & Alat Listrik',6,'Tespen','Tekiro',3,8,'pcs',14000.00,22000.00,0,'Alat uji arus tegangan AC 100-500V dengan lampu indikator terang.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barang_masuk`
--

DROP TABLE IF EXISTS `barang_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_masuk`
--

LOCK TABLES `barang_masuk` WRITE;
/*!40000 ALTER TABLE `barang_masuk` DISABLE KEYS */;
INSERT INTO `barang_masuk` VALUES (1,4,1,'2026-11-07',14410000.00,'Stok awal elektronik rumah tangga & TV LED','2026-12-03 05:10:35','2026-12-03 05:10:36'),(2,2,1,'2026-11-12',9521000.00,'Stok awal kabel instalasi & perlengkapan','2026-12-03 05:10:36','2026-12-03 05:10:36'),(3,1,1,'2026-11-22',3525000.00,'Kulakan rutin lampu LED & downlight','2026-12-03 05:10:36','2026-12-03 05:10:36'),(4,3,1,'2026-11-25',2725000.00,'Restock saklar Broco, MCB Schneider & aksesoris','2026-12-03 05:10:36','2026-12-03 05:10:36'),(5,4,1,'2026-11-28',4205000.00,'Tambah stok kipas angin & magic com','2026-12-03 05:10:36','2026-12-03 05:10:36'),(6,2,1,'2026-12-01',3089000.00,'Kulakan kabel NYM & terminal stop kontak','2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `barang_masuk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_barang_masuk`
--

DROP TABLE IF EXISTS `detail_barang_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_barang_masuk`
--

LOCK TABLES `detail_barang_masuk` WRITE;
/*!40000 ALTER TABLE `detail_barang_masuk` DISABLE KEYS */;
INSERT INTO `detail_barang_masuk` VALUES (1,1,22,10,235000.00,2350000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(2,1,23,12,245000.00,2940000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(3,1,24,8,265000.00,2120000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(4,1,25,4,1750000.00,7000000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(5,2,8,10,315000.00,3150000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(6,2,9,6,540000.00,3240000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(7,2,10,150,4500.00,675000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(8,2,11,120,6000.00,720000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(9,2,12,14,88000.00,1232000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(10,2,13,18,28000.00,504000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(11,3,1,40,24000.00,960000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(12,3,2,35,31000.00,1085000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(13,3,4,20,48000.00,960000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(14,3,7,10,52000.00,520000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(15,4,14,35,14000.00,490000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(16,4,15,25,19000.00,475000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(17,4,16,20,21000.00,420000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(18,4,18,15,44000.00,660000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(19,4,26,40,9500.00,380000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(20,4,28,40,7500.00,300000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(21,5,22,6,235000.00,1410000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(22,5,24,5,265000.00,1325000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(23,5,23,6,245000.00,1470000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(24,6,8,5,315000.00,1575000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(25,6,12,8,88000.00,704000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(26,6,17,15,54000.00,810000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `detail_barang_masuk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_penjualan`
--

DROP TABLE IF EXISTS `detail_penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_penjualan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `penjualan_id` bigint(20) unsigned NOT NULL,
  `barang_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon_item` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_penjualan_penjualan_id_foreign` (`penjualan_id`),
  KEY `detail_penjualan_barang_id_foreign` (`barang_id`),
  CONSTRAINT `detail_penjualan_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  CONSTRAINT `detail_penjualan_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_penjualan`
--

LOCK TABLES `detail_penjualan` WRITE;
/*!40000 ALTER TABLE `detail_penjualan` DISABLE KEYS */;
INSERT INTO `detail_penjualan` VALUES (1,1,1,6,32000.00,24000.00,0.00,192000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(2,1,26,6,15000.00,9500.00,0.00,90000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(3,1,28,4,12000.00,7500.00,0.00,48000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(4,2,8,2,375000.00,315000.00,0.00,750000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(5,2,14,4,21000.00,14000.00,0.00,84000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(6,2,16,3,30000.00,21000.00,0.00,90000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(7,2,18,2,62000.00,44000.00,0.00,124000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(8,3,22,2,295000.00,235000.00,0.00,590000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(9,3,17,2,74000.00,54000.00,0.00,148000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(10,4,4,8,65000.00,48000.00,0.00,520000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(11,4,10,30,6500.00,4500.00,0.00,195000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(12,4,28,4,12000.00,7500.00,0.00,48000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(13,5,25,1,2150000.00,1750000.00,0.00,2150000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(14,5,13,2,45000.00,28000.00,0.00,90000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(15,6,22,2,295000.00,235000.00,0.00,590000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(16,6,2,6,42000.00,31000.00,0.00,252000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(17,7,2,8,42000.00,31000.00,0.00,336000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(18,7,7,2,72000.00,52000.00,0.00,144000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(19,7,27,4,17500.00,11000.00,0.00,70000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(20,8,8,2,375000.00,315000.00,0.00,750000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(21,8,15,4,27500.00,19000.00,0.00,110000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(22,8,18,2,62000.00,44000.00,0.00,124000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(23,9,23,2,310000.00,245000.00,0.00,620000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(24,9,12,2,115000.00,88000.00,0.00,230000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(25,9,24,1,335000.00,265000.00,0.00,335000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(26,10,9,2,635000.00,540000.00,0.00,1270000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(27,10,20,2,55000.00,38000.00,0.00,110000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(28,10,18,3,62000.00,44000.00,0.00,186000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(29,10,19,2,64000.00,45000.00,0.00,128000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(30,11,5,4,82000.00,62000.00,0.00,328000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(31,11,15,5,27500.00,19000.00,0.00,137500.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(32,11,22,2,295000.00,235000.00,0.00,590000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(33,12,6,3,128000.00,95000.00,0.00,384000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(34,12,11,25,8500.00,6000.00,0.00,212500.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(35,12,27,4,17500.00,11000.00,0.00,70000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(36,13,25,1,2150000.00,1750000.00,0.00,2150000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(37,13,17,2,74000.00,54000.00,0.00,148000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(38,14,24,2,335000.00,265000.00,0.00,670000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(39,14,23,2,310000.00,245000.00,0.00,620000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(40,14,1,6,32000.00,24000.00,0.00,192000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(41,15,21,2,415000.00,320000.00,0.00,830000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(42,15,17,2,74000.00,54000.00,0.00,148000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(43,15,4,6,65000.00,48000.00,0.00,390000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(44,16,22,3,295000.00,235000.00,0.00,885000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(45,16,12,2,115000.00,88000.00,0.00,230000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(46,16,28,4,12000.00,7500.00,0.00,48000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(47,17,3,6,58000.00,45000.00,0.00,348000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(48,17,2,6,42000.00,31000.00,0.00,252000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(49,17,26,6,15000.00,9500.00,0.00,90000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(50,17,24,1,335000.00,265000.00,0.00,335000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(51,18,8,2,375000.00,315000.00,0.00,750000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(52,18,14,6,21000.00,14000.00,0.00,126000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(53,18,15,4,27500.00,19000.00,0.00,110000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(54,18,29,3,22000.00,14000.00,0.00,66000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(55,19,25,1,2150000.00,1750000.00,0.00,2150000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(56,19,13,2,45000.00,28000.00,0.00,90000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(57,19,17,2,74000.00,54000.00,0.00,148000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(58,20,22,2,295000.00,235000.00,0.00,590000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(59,20,23,2,310000.00,245000.00,0.00,620000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(60,20,2,5,42000.00,31000.00,0.00,210000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(61,21,2,8,42000.00,31000.00,0.00,336000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(62,21,4,6,65000.00,48000.00,0.00,390000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(63,21,19,3,64000.00,45000.00,0.00,192000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(64,21,24,1,335000.00,265000.00,0.00,335000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(65,22,23,3,310000.00,245000.00,0.00,930000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(66,22,12,3,115000.00,88000.00,0.00,345000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(67,22,7,2,72000.00,52000.00,0.00,144000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(68,23,1,8,32000.00,24000.00,0.00,256000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(69,23,14,4,21000.00,14000.00,0.00,84000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(70,23,28,4,12000.00,7500.00,0.00,48000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(71,23,22,1,295000.00,235000.00,0.00,295000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(72,24,24,2,335000.00,265000.00,0.00,670000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(73,24,17,2,74000.00,54000.00,0.00,148000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(74,24,7,2,72000.00,52000.00,0.00,144000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(75,25,9,1,635000.00,540000.00,0.00,635000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(76,25,19,2,64000.00,45000.00,0.00,128000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36'),(77,25,25,1,2150000.00,1750000.00,0.00,2150000.00,'2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `detail_penjualan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diskon`
--

DROP TABLE IF EXISTS `diskon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diskon`
--

LOCK TABLES `diskon` WRITE;
/*!40000 ALTER TABLE `diskon` DISABLE KEYS */;
INSERT INTO `diskon` VALUES (1,'Promo Pelanggan Akhir Tahun 5%','persen',5.00,1,'2026-11-18','2027-01-02','2026-12-03 05:10:35','2026-12-03 05:10:35');
/*!40000 ALTER TABLE `diskon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_barang`
--

DROP TABLE IF EXISTS `kategori_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `contoh_tipe` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_barang_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_barang`
--

LOCK TABLES `kategori_barang` WRITE;
/*!40000 ALTER TABLE `kategori_barang` DISABLE KEYS */;
INSERT INTO `kategori_barang` VALUES (1,'Lampu & Penerangan','LED Bulb, LED Tube / TL, Downlight, Lampu Sorot, Lampu Emergency','Berbagai jenis lampu rumah, kantor, dan penerangan luar ruangan.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(2,'Kabel & Konduktor','Kabel NYM, Kabel NYA, Kabel NYY, Kabel Serabut NYYHY, Kabel Roll, Kabel HDMI','Kabel instalasi listrik bangunan, kabel ekstensi, dan kabel audio/video.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(3,'Saklar & Stop Kontak','Saklar Tunggal, Saklar Ganda, Stop Kontak Dinding, Stop Kontak Terminal','Saklar tanam/tempel dan stop kontak arde untuk instalasi rumah.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(4,'MCB & Panel Listrik','MCB 1 Phase, Box MCB, Sekring / Fuse, Stabilizer / AVR','Pengaman arus listrik, pembatas daya, dan pelindung tegangan.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(5,'Elektronik Rumah Tangga','TV LED, Kipas Angin, Setrika Listrik, Magic Com, Blender, Dispenser','Peralatan elektronik harian untuk kebutuhan rumah tangga.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35'),(6,'Aksesoris & Alat Listrik','Fitting Lampu, Steker / Colokan, Isolasi Listrik, Tespen, Baterai','Komponen pendukung dan alat bantu pemasangan kelistrikan.',1,'2026-12-03 05:10:35','2026-12-03 05:10:35');
/*!40000 ALTER TABLE `kategori_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_11_30_160729_create_barang_table',1),(5,'2025_11_30_160737_create_supplier_table',1),(6,'2025_11_30_160746_create_barang_masuk_table',1),(7,'2025_11_30_160758_create_detail_barang_masuk_table',1),(8,'2025_11_30_160809_create_penjualan_table',1),(9,'2025_11_30_160826_create_detail_penjualan_table',1),(10,'2025_11_30_160837_create_diskon_table',1),(11,'2026_12_02_000001_create_kategori_barang_table',2),(12,'2026_12_02_000002_add_kategori_detail_to_barang_table',2),(13,'2026_12_03_000001_add_garansi_and_hpp_columns',3),(14,'2026_12_03_000002_create_retur_barang_table',3),(15,'2026_12_03_000003_create_penyesuaian_stok_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'Admin','admin@gmail.com',NULL,'$2y$12$Ysj/4u3XKCq647w2aF65Kuxe5RHdRV87hSHRGtNhd6Q8P1gmEoOqm','admin',1,'vGWy36DEuaZEMaUFxSFvieVGkaPAU5gRidOfWWAOw3mInlbbY5Cr7Gm4SEVm','2026-12-03 05:10:35','2026-12-03 05:29:59'),(2,'kasir','kasir@gmail.com',NULL,'$2y$12$Er5vJHsv1eANphaCL4R8N.a/q8QzOyYWzv.ntuPN.Cj8BoWhaQ0ja','kasir',1,'ALJD7voQx27jxqvw7yqyzRFfXnyAyG1tXDVmv7sMWQPK5OtHcnLyUQQIHpKX','2026-12-03 05:10:35','2026-12-03 05:29:42'),(3,'Fufa','fufa@gmail.com',NULL,'$2y$12$Er5vJHsv1eANphaCL4R8N.a/q8QzOyYWzv.ntuPN.Cj8BoWhaQ0ja','kasir',1,NULL,'2026-12-03 05:10:35','2026-12-03 05:10:35');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penjualan`
--

DROP TABLE IF EXISTS `penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penjualan`
--

LOCK TABLES `penjualan` WRITE;
/*!40000 ALTER TABLE `penjualan` DISABLE KEYS */;
INSERT INTO `penjualan` VALUES (1,2,'2026-11-16 09:15:00','TRX-20261116-001',330000.00,0.00,350000.00,20000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(2,3,'2026-11-17 11:40:00','TRX-20261117-002',1048000.00,0.00,1048000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(3,2,'2026-11-18 14:20:00','TRX-20261118-003',738000.00,36900.00,750000.00,48900.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(4,3,'2026-11-19 10:05:00','TRX-20261119-004',763000.00,0.00,800000.00,37000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(5,2,'2026-11-20 10:20:00','TRX-20261120-005',2240000.00,0.00,2240000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(6,3,'2026-11-20 16:30:00','TRX-20261120-006',842000.00,0.00,850000.00,8000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(7,2,'2026-11-21 11:10:00','TRX-20261121-007',550000.00,0.00,550000.00,0.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(8,3,'2026-11-21 15:40:00','TRX-20261121-008',984000.00,0.00,984000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(9,2,'2026-11-22 13:45:00','TRX-20261122-009',1185000.00,0.00,1200000.00,15000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(10,3,'2026-11-23 09:50:00','TRX-20261123-010',1694000.00,84700.00,1609300.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(11,2,'2026-11-24 14:15:00','TRX-20261124-011',1055500.00,0.00,1100000.00,44500.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(12,3,'2026-11-25 10:35:00','TRX-20261125-012',666500.00,0.00,700000.00,33500.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(13,2,'2026-11-25 16:15:00','TRX-20261125-013',2298000.00,0.00,2298000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(14,3,'2026-11-26 11:10:00','TRX-20261126-014',1482000.00,0.00,1482000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(15,2,'2026-11-27 11:25:00','TRX-20261127-015',1368000.00,0.00,1400000.00,32000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(16,3,'2026-11-28 16:05:00','TRX-20261128-016',1163000.00,58150.00,1150000.00,45150.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(17,2,'2026-11-29 09:45:00','TRX-20261129-017',1025000.00,0.00,1025000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(18,3,'2026-11-30 13:55:00','TRX-20261130-018',1052000.00,0.00,1100000.00,48000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(19,2,'2026-12-01 10:30:00','TRX-20261201-019',2388000.00,0.00,2388000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(20,3,'2026-12-01 15:50:00','TRX-20261201-020',1420000.00,0.00,1450000.00,30000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(21,2,'2026-12-02 10:15:00','TRX-20261202-021',1253000.00,0.00,1300000.00,47000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(22,3,'2026-12-02 16:40:00','TRX-20261202-022',1419000.00,70950.00,1348050.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(23,2,'2026-12-03 08:30:00','TRX-20261203-023',683000.00,0.00,700000.00,17000.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(24,3,'2026-12-03 09:45:00','TRX-20261203-024',962000.00,0.00,962000.00,0.00,'non_tunai','2026-12-03 05:10:36','2026-12-03 05:10:36'),(25,2,'2026-12-03 10:35:00','TRX-20261203-025',2913000.00,145650.00,2800000.00,32650.00,'tunai','2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `penjualan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyesuaian_stok`
--

DROP TABLE IF EXISTS `penyesuaian_stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `penyesuaian_stok` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `barang_id` bigint(20) unsigned NOT NULL,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `stok_sistem` int(11) NOT NULL,
  `stok_fisik` int(11) NOT NULL,
  `selisih` int(11) NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penyesuaian_stok_barang_id_foreign` (`barang_id`),
  KEY `penyesuaian_stok_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `penyesuaian_stok_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penyesuaian_stok_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyesuaian_stok`
--

LOCK TABLES `penyesuaian_stok` WRITE;
/*!40000 ALTER TABLE `penyesuaian_stok` DISABLE KEYS */;
INSERT INTO `penyesuaian_stok` VALUES (1,1,1,'2026-11-27 17:10:00',40,38,-2,'Barang Rusak / Pecah','2 pcs lampu pecah saat bongkar muat kardus di gudang.','2026-12-03 05:10:36','2026-12-03 05:10:36'),(2,10,1,'2026-12-01 16:45:00',117,120,3,'Salah Hitung / Stok Opname','Hasil ukur ulang fisik gulungan kabel NYA 1.5mm di rak.','2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `penyesuaian_stok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retur_barang`
--

DROP TABLE IF EXISTS `retur_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `retur_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `penjualan_id` bigint(20) unsigned NOT NULL,
  `barang_id` bigint(20) unsigned NOT NULL,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `tindakan` enum('tukar_baru','kembali_uang') NOT NULL DEFAULT 'tukar_baru',
  `kondisi_barang` enum('rusak','layak_jual') NOT NULL DEFAULT 'rusak',
  `nominal_kembali` decimal(12,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `retur_barang_penjualan_id_foreign` (`penjualan_id`),
  KEY `retur_barang_barang_id_foreign` (`barang_id`),
  KEY `retur_barang_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `retur_barang_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  CONSTRAINT `retur_barang_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `retur_barang_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retur_barang`
--

LOCK TABLES `retur_barang` WRITE;
/*!40000 ALTER TABLE `retur_barang` DISABLE KEYS */;
INSERT INTO `retur_barang` VALUES (1,7,2,1,'2026-11-29 11:20:00',1,'Klaim Garansi - Lampu Mati / Redup','tukar_baru','rusak',0.00,'Ditukar unit baru, masih dalam garansi 1 tahun Philips.','2026-12-03 05:10:36','2026-12-03 05:10:36'),(2,19,13,1,'2026-12-02 14:15:00',1,'Salah Beli / Tidak Cocok','kembali_uang','layak_jual',45000.00,'Kemasan masih utuh tersegel, barang dikembalikan ke rak stok.','2026-12-03 05:10:36','2026-12-03 05:10:36');
/*!40000 ALTER TABLE `retur_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('hDaX0BLWk8678hcOgC29kV7UpACwISVxunBR2Zxc',1,'127.0.0.1','Symfony','YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJuQjl6VUFySzdNZjBEbDZoYW1Lb1JwelpHUlprZ25jeWI0OEY2alVxIjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZDUwODYxMjE2MTBkZjM0MDZlMmJiMzU1ZmE0MmRkMDNkYjYzYWQzNjlhYTQ2MWU0NzdlYTk2MzliYjVhYjA1NCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3QvbGFwb3Jhbi9leHBvcnQiO3M6NToicm91dGUiO3M6MTQ6ImxhcG9yYW4uZXhwb3J0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796302669),('U8S0ms8ZFrwJJxGwS7xNadXUUbDRGWoqM5EWO0LV',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSGtBZHNFT09tS29ZT1VWU0FtTTNqSXRvZUVZeVpPUDVOZjBFR21QcyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC8/cGVyaW9kZT0xNCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI3NWMwODY2N2ZjOGMyZDcwNGM4NmIxNWZmN2U5YWI1Yzc3OTBmMjQ5NDQxM2NkZTc0Y2EzNGNjYzFjOTA0NTA0Ijt9',1796301347);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier`
--

LOCK TABLES `supplier` WRITE;
/*!40000 ALTER TABLE `supplier` DISABLE KEYS */;
INSERT INTO `supplier` VALUES (1,'PT Sumber Cahaya Elektrindo','031-5552100','sales@sumbercahaya.co.id','Hendra Wijaya','Jl. Basuki Rahmat No. 84, Surabaya','Distributor resmi lampu LED, downlight, dan peralatan penerangan.','2026-12-03 05:10:35','2026-12-03 05:10:35'),(2,'CV Kabel Nusantara Jaya','031-8941122','order@kabelnusantara.co.id','Budi Santoso','Kawasan Industri Rungkut Blok C-12, Sidoarjo','Pemasok kabel NYM, NYA, NYYHY, kabel roll, dan aksesoris instalasi.','2026-12-03 05:10:35','2026-12-03 05:10:35'),(3,'PT Karya Teknik Mandiri','021-6240880','mitra@karyateknik.id','Agus Pratama','Komplek Glodok Jaya Lt. 2 No. 18, Jakarta Barat','Distributor saklar, stop kontak, MCB, box panel, dan stabilizer.','2026-12-03 05:10:35','2026-12-03 05:10:35'),(4,'UD Sinar Elektronik Kediri','0354-681442','gudang@sinarelektro.id','Dewi Kartika','Jl. Dhoho No. 112, Kota Kediri','Grosir elektronik rumah tangga: kipas angin, setrika, magic com, TV LED.','2026-12-03 05:10:35','2026-12-03 05:10:35');
/*!40000 ALTER TABLE `supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'toko_elektronik'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 20:03:11
