-- MySQL dump 10.13  Distrib 8.0.44, for Linux (aarch64)
--
-- Host: localhost    Database: cms_kalite_tr_db
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'title',
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('PUBLISHED','DRAFT','UNPUBLISHED') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `announcements_title_unique` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (1,1,'2024 Yılı Kurum İç Değerlendirme Raporu (KİDR) Yayınlandı.','kidr-2024','2024 Yılı Kurum İç Değerlendirme Raporu (KİDR) Yayınlandı ve Güncellendi.',NULL,'2025-04-29','<p>2024 Yılı Kurum İ&ccedil; Değerlendirme Raporu (KİDR) Yayınlandı. Raporu g&ouml;rmek i&ccedil;in l&uuml;tfen <a href=\"https://kalite.agu.edu.tr/uploads/kalite/k_2024/2024-KIDR_revize.pdf\">tıklayınız</a>.</p>\r\n','PUBLISHED','2020-08-19 13:24:49','2025-05-12 07:53:57',NULL),(2,1,'2024 Yılı Birim Kalite Değerlendirmeleri Tamamlandı.','kalite-deg-2024','2024 Yılı Birim Kalite Değerlendirmeleri Tamamlandı.',NULL,'2024-12-24','<p>Kalite&nbsp;Koordinat&ouml;rl&uuml;ğ&uuml; Ekibi olarak &Uuml;niversitemizde&nbsp;2024 yılında Fak&uuml;lte ve Diğer Birimleri yerinde ziyaret ederek Kalite S&uuml;re&ccedil;lerini İyileştirmek kapsamında&nbsp;y&uuml;r&uuml;t&uuml;len,&nbsp;kalite s&uuml;re&ccedil;lerini değerlendirdiğimiz birimlerin raporu, geri bildirim raporu ve son değerlendirme raporları yayınladı. Bu raporları incelemek i&ccedil;in l&uuml;tfen <a href=\"https://kalite.agu.edu.tr/birim-kalite-degerlendirmeleri\">tıklayınız</a>.</p>\r\n','PUBLISHED','2020-08-19 13:24:49','2025-03-20 10:51:55',NULL);
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `article_tag`
--

DROP TABLE IF EXISTS `article_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article_tag` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `article_id` int unsigned NOT NULL,
  `tag_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_tag`
--

LOCK TABLES `article_tag` WRITE;
/*!40000 ALTER TABLE `article_tag` DISABLE KEYS */;
/*!40000 ALTER TABLE `article_tag` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('PUBLISHED','DRAFT') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `date` date NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'title',
  `description` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'description',
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('PUBLISHED','DRAFT','UNPUBLISHED') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `banners_title_unique` (`title`),
  UNIQUE KEY `banners_description_unique` (`description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cards`
--

DROP TABLE IF EXISTS `cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'title',
  `description` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'description',
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `video` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `position` enum('LEFT','RIGHT') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'LEFT',
  `status` enum('PUBLISHED','DRAFT','UNPUBLISHED') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cards_title_unique` (`title`),
  UNIQUE KEY `cards_description_unique` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cards`
--

LOCK TABLES `cards` WRITE;
/*!40000 ALTER TABLE `cards` DISABLE KEYS */;
INSERT INTO `cards` VALUES (1,'Kalite Koordinatörlüğü Bülteni','Kalite Koordinatörlüğü Bültenimizin ikinci sayısı yayınlandı. \r\n\r\nAbdullah Gül Üniversitesi (AGÜ) Kalite Koordinatörlüğü, kalite süreçlerini iyileştirme amacıyla eğitimler, fakülte ziyaretleri ve toplantılar düzenledi...',NULL,'https://kalite.agu.edu.tr/bultenler','uploads/cards/BÜLTENN.jpg',NULL,'LEFT','PUBLISHED','2020-08-19 13:24:49','2026-01-20 13:43:03',NULL),(2,'Kalite El Kitabı','Kalite El Kitabımız güncellendi. \r\n',NULL,'https://kalite.agu.edu.tr/Kalite%20El%20Kitabı','uploads/cards/Kalite_el_kitabi.png',NULL,'RIGHT','PUBLISHED','2020-08-19 13:24:49','2025-04-21 11:06:49',NULL);
/*!40000 ALTER TABLE `cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT '0',
  `lft` int unsigned DEFAULT NULL,
  `rgt` int unsigned DEFAULT NULL,
  `depth` int unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,0,NULL,NULL,NULL,'Eğitim','egitim','2020-08-19 13:24:49','2020-08-19 13:24:49',NULL),(2,0,NULL,NULL,NULL,'Başarı','basari','2020-08-19 13:24:49','2020-08-19 13:24:49',NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'title',
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `begin_date` date NOT NULL,
  `end_date` date NOT NULL,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('PUBLISHED','DRAFT','UNPUBLISHED') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_title_unique` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (2,1,'Kalite Yönetim Sistemi ve PUKÖ Döngüsü Eğitimi','kalite-yönetim-sistemi-ve-puko-dongusu-egitimi','Kalite Koordinatörlüğü birimimiz tarafından Üniversitemiz birimlerine yönelik olarak Kalite Yönetim Sistemi ve PUKÖ Döngüsü Eğitimi verilmiştir.','uploads/events/kidr.jpg','2024-06-03','2040-01-01','<p>Kalite Koordinat&ouml;rl&uuml;ğ&uuml; birimimiz tarafından &Uuml;niversitemiz birimlerine y&ouml;nelik olarak Kalite Y&ouml;netim Sistemi ve PUK&Ouml; D&ouml;ng&uuml;s&uuml; Eğitimi verilmiştir.</p>\r\n\r\n<p>Verilen eğitimin sunum dosyasına aşağıdaki linkten erişilebilir.</p>\r\n\r\n<p><a href=\"http://www.agu.edu.tr/userfiles//bilgisayar/Computer%20Engineering%20Department/KAL%C4%B0TE/03_07_2024_Kalite_Egitim.pdf\">03.07.2024 Tarihli&nbsp;Kalite Y&ouml;netim Sistemi ve PUK&Ouml; D&ouml;ng&uuml;s&uuml; Eğitimi</a></p>\r\n','Abdullah Gül Üniversitesi Konferans Salonu','PUBLISHED','2020-08-19 13:24:49','2025-04-10 12:47:34',NULL),(3,1,'Kurumsal Akreditasyon Ara Değerlendirme Süreci Hazırlık Toplantısı','KAP-hazirlik-2025','Üniversitemiz Genişletilmiş Kalite Komisyonu ile Kurumsal Akreditasyon Ara Değerlendirme Süreci Hazırlık Toplantısı Gerçekleştirilmiştir.','uploads/events/kap_hazirlik_toplantisi.png','2025-04-22','2025-04-22','<p>&Uuml;niversitemiz Genişletilmiş Kalite Komisyonu ile&nbsp;22.04.2025&nbsp;Salı g&uuml;n&uuml; saat 14:30&#39;da&nbsp;Kurumsal Akreditasyon Ara Değerlendirme S&uuml;reci Hazırlık Toplantısı Ger&ccedil;ekleştirilmiştir.</p>\r\n\r\n<p><img alt=\"\" src=\"http://kalite-tr.agu.edu.tr/uploads/events/kap_hazirlik_toplantisi.png\" style=\"height:504px; width:1000px\" /></p>\r\n','MS Teams','PUBLISHED','2025-04-24 07:04:40','2025-04-24 12:26:04',NULL),(4,1,'Kurum İç Değerlendirme Raporu ve YÖKAK Akreditasyon Süreçleri Eğitimi','kidr-ve-kap-hazirlik','Üniversitemiz Akademik ve İdari Personeline Yönelik \"Kurum İç Değerlendirme Raporu ve YÖKAK Akreditasyon Süreçleri\" Konulu Eğitim Verilmiştir.','uploads/events/kap_hazirlik_toplantisi.png','2025-04-24','2025-04-24','<p>&Uuml;niversitemiz Akademik ve İdari Personeline Y&ouml;nelik 22.04.2025 Perşembe G&uuml;n&uuml; Saat 14:00&#39;da &quot;Kurum İ&ccedil; Değerlendirme Raporu ve Y&Ouml;KAK Akreditasyon S&uuml;re&ccedil;leri&quot; Konulu Eğitim Verilmiştir.</p>\r\n\r\n<p><img alt=\"\" src=\"http://kalite-tr.agu.edu.tr/uploads/events/kap-hazirlik-egitimi.jpg\" style=\"height:462px; width:1000px\" /></p>\r\n','AGÜ Rektörlük Konferans Salonu','PUBLISHED','2025-04-24 07:06:57','2025-04-24 12:28:57',NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `connection` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `icon_id` int unsigned NOT NULL DEFAULT '2',
  `color` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'white',
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'title',
  `description` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sort` int unsigned NOT NULL DEFAULT '0',
  `status` enum('PUBLISHED','DRAFT','UNPUBLISHED') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `features_title_unique` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

LOCK TABLES `features` WRITE;
/*!40000 ALTER TABLE `features` DISABLE KEYS */;
INSERT INTO `features` VALUES (1,9,'white','Planla','Kalite güvencesi için ilk adım planlamadır. Hedef kitle ve çalışanların beklentileri belirlenir, kalite politikaları ve hedefler oluşturulur, süreç adımları planlanır.',NULL,'https://kalite.agu.edu.tr/planlama',1,'PUBLISHED','2020-08-19 13:24:49','2025-03-20 10:04:34',NULL),(2,7,'green','Uygula','Planlama aşamasında belirlenen kalite güvencesi süreçleri ve mekanizmaları hayata geçirilir. Bu, belirlenen politikaların, hedeflerin ve planlanan adımların uygulanması anlamına gelir.\r\n',NULL,'https://kalite.agu.edu.tr/uygulama',2,'PUBLISHED','2020-08-19 13:24:49','2025-03-20 10:10:02',NULL),(3,6,'blue','Kontrol Et','Süreçlerin ve sonuçların hedeflere uygunluğu değerlendirilir. Performans izlenir, müşteri şikayetleri ve kusurlar kontrol edilir. İç Değerlendirme Raporları performans göstergelerini açıklamalıdır.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n',NULL,'https://kalite.agu.edu.tr/kontroletme',3,'PUBLISHED','2020-08-19 13:24:49','2025-03-20 10:12:12',NULL),(4,2,'yellow','Önlem Al','Uygunsuzluklar ve iyileştirme alanları belirlenir, önlemler alınır. Kalite yönetimi hata ve kusurları önlemeyi amaçlar, sürekli iyileştirme ön plandadır.',NULL,'https://kalite.agu.edu.tr/onlemalma',4,'PUBLISHED','2020-08-19 13:24:49','2025-03-20 10:15:41',NULL);
/*!40000 ALTER TABLE `features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `icons`
--

DROP TABLE IF EXISTS `icons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `icons` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `icons`
--

LOCK TABLES `icons` WRITE;
/*!40000 ALTER TABLE `icons` DISABLE KEYS */;
INSERT INTO `icons` VALUES (1,'Money Bag','flaticon-money-bag-with-dollar-symbol','2020-08-19 13:24:49','2020-08-19 13:24:49'),(2,'Bar Chart','flaticon-bar-chart','2020-08-19 13:24:49','2020-08-19 13:24:49'),(3,'Line Chart','flaticon-line-chart','2020-08-19 13:24:49','2020-08-19 13:24:49'),(4,'Box','flaticon-box','2020-08-19 13:24:49','2020-08-19 13:24:49'),(5,'Open','flaticon-open','2020-08-19 13:24:49','2020-08-19 13:24:49'),(6,'Settings','flaticon-settings','2020-08-19 13:24:49','2020-08-19 13:24:49'),(7,'Target','flaticon-target','2020-08-19 13:24:49','2020-08-19 13:24:49'),(8,'Medal','flaticon-medal','2020-08-19 13:24:49','2020-08-19 13:24:49'),(9,'Globe','flaticon-globe','2020-08-19 13:24:49','2020-08-19 13:24:49'),(10,'Graduation','flaticon-graduation','2020-08-19 13:24:49','2020-08-19 13:24:49'),(11,'kalite1','fa-fas fa-cog','2025-03-20 09:31:46','2025-03-20 09:31:46');
/*!40000 ALTER TABLE `icons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `languages`
--

DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `flag` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `abbr` varchar(3) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `script` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `native` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `active` tinyint unsigned NOT NULL DEFAULT '1',
  `default` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `languages`
--

LOCK TABLES `languages` WRITE;
/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `page_id` int unsigned DEFAULT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `lft` int unsigned DEFAULT NULL,
  `rgt` int unsigned DEFAULT NULL,
  `depth` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (3,'Ekibimiz','internal_link','kalite-ekibimiz',1,4,3,4,2,'2020-08-19 13:24:49','2026-04-27 10:57:55',NULL),(4,'Kurumsal','page_link',NULL,1,NULL,2,49,1,'2024-07-04 13:14:05','2026-04-27 10:57:55',NULL),(5,'Kurumun Kalite Politikaları','page_link',NULL,9,18,61,62,2,'2024-07-04 13:15:02','2026-04-27 10:57:55',NULL),(6,'Kalite Güvence Sistemi PUKÖ Döngüleri','page_link',NULL,10,18,63,64,2,'2024-07-04 13:24:23','2026-04-27 10:57:55',NULL),(7,'Kalite Komisyonu','page_link',NULL,11,4,35,36,2,'2024-07-04 13:26:16','2026-04-27 10:57:55',NULL),(8,'Arama Konferansları','page_link',NULL,12,4,47,48,2,'2024-07-05 06:31:03','2026-04-27 10:57:55',NULL),(10,'Kalite El Kitabı','page_link',NULL,14,4,37,38,2,'2024-07-05 06:36:14','2026-04-27 10:57:55',NULL),(11,'Sıkça Sorulan Sorular','page_link',NULL,77,4,31,32,2,'2024-07-05 06:39:18','2026-04-27 10:57:55',NULL),(12,'Yenilikçi Üniversite Tasarımı - AGÜ Modeli','page_link',NULL,16,4,45,46,2,'2024-07-05 06:40:56','2026-04-27 10:57:55',NULL),(13,'AGÜ Stratejik Planları','page_link',NULL,17,4,41,42,2,'2024-07-05 06:42:56','2026-04-27 10:57:55',NULL),(14,'Eğitimler','page_link',NULL,18,4,23,24,2,'2024-07-05 06:45:04','2026-04-27 10:57:55',NULL),(15,'Sertifikalar','page_link',NULL,19,4,29,30,2,'2024-07-05 07:11:50','2026-04-27 10:57:55',NULL),(16,'Dilek, Şikayet ve Öneriler','external_link','https://feedback.agu.edu.tr/',NULL,4,33,34,2,'2024-07-05 07:18:10','2026-04-27 10:57:55',NULL),(18,'Kalite Güvencesi Sistemi','internal_link','#',8,NULL,60,107,1,'2024-07-05 07:59:20','2026-04-27 10:57:55',NULL),(19,'İç Değerlendirmeler','page_link',NULL,21,18,65,66,2,'2024-07-05 08:00:32','2026-04-27 10:57:55',NULL),(20,'Dış Değerlendirmeler','page_link',NULL,22,18,67,68,2,'2024-07-05 08:01:39','2026-04-27 10:57:55',NULL),(21,'BİDR Hazırlama Kılavuzu ve Şablonu','page_link',NULL,23,18,103,104,2,'2024-07-05 08:05:59','2026-04-27 10:57:55',NULL),(22,'KİDR Hazırlama Kılavuzu ve Şablonu','page_link',NULL,24,18,105,106,2,'2024-07-05 08:17:04','2026-04-27 10:57:55',NULL),(23,'İç Paydaş (Akademik ve İdari Personel) Memnuniyet','page_link',NULL,25,42,117,118,2,'2024-07-05 08:20:36','2026-04-27 10:57:55',NULL),(24,'Yeni Mezun Memnuniyet Anketi Raporu','page_link',NULL,26,42,113,114,2,'2024-07-05 08:22:38','2026-04-27 10:57:55',NULL),(25,'Dış Paydaş Memnuniyet Anket Raporu','page_link',NULL,27,42,119,120,2,'2024-07-05 08:23:35','2026-04-27 10:57:55',NULL),(26,'KAP Hazırlık Çalışmaları 2022','page_link',NULL,28,68,100,101,3,'2024-07-05 08:24:31','2026-04-27 10:57:55',NULL),(27,'Mevzuat','page_link',NULL,1,NULL,50,59,1,'2024-07-05 08:24:53','2026-04-27 10:57:55',NULL),(28,'YÖK Mevzuatı','page_link',NULL,29,27,51,52,2,'2024-07-05 08:26:30','2026-04-27 10:57:55',NULL),(29,'AGÜ Kalite Güvencesi Yönergesi ve Uygulama Esasları','page_link',NULL,30,27,53,54,2,'2024-07-05 08:28:41','2026-04-27 10:57:55',NULL),(30,'TYYÇ AGÜ Lisans Program Yeterlilikleri','page_link',NULL,31,27,55,56,2,'2024-07-05 09:02:23','2026-04-27 10:57:55',NULL),(31,'TYYÇ AGÜ Lisansüstü Program Yeterlilikleri','page_link',NULL,32,27,57,58,2,'2024-07-05 09:04:14','2026-04-27 10:57:55',NULL),(32,'Komisyonlar Kurullar','page_link',NULL,8,4,17,22,2,'2024-07-05 09:04:58','2026-04-27 10:57:55',NULL),(33,'Komisyonlar','page_link',NULL,33,32,18,19,3,'2024-07-05 09:06:00','2026-04-27 10:57:55',NULL),(37,'Öğrenci Memnuniyet Anketi','page_link',NULL,37,42,111,112,2,'2024-10-11 12:42:48','2026-04-27 10:57:55',NULL),(38,'Mezun Anketi Memnuniyet Raporu','page_link',NULL,38,42,115,116,2,'2024-10-11 20:11:39','2026-04-27 10:57:55',NULL),(42,'Anketler','internal_link','#',NULL,NULL,108,123,1,'2025-05-16 08:23:47','2026-04-27 10:57:55',NULL),(43,'Senato Kararlarına Dayalı İyileştirmeler','page_link',NULL,39,18,71,96,2,'2024-10-17 18:12:36','2026-04-27 10:57:55',NULL),(46,'Liderlik Yönetişim ve Kalite','internal_link','yonetisim-liderlik-ve-kalite',8,43,72,79,3,'2024-11-04 07:08:51','2026-04-27 10:57:55',NULL),(47,'Eğitim ve Öğretim','internal_link','egitim-ve-ogretim',8,43,80,87,3,'2024-11-04 07:13:04','2026-04-27 10:57:55',NULL),(48,'Araştırma ve Geliştirme','internal_link','arastirma-ve-gelistirme',NULL,43,88,93,3,'2024-11-04 07:15:40','2026-04-27 10:57:55',NULL),(49,'Toplumsal Katkı','internal_link','toplumsal-katki',NULL,43,94,95,3,'2024-11-04 07:49:25','2026-04-27 10:57:55',NULL),(50,'Akreditasyonlarımız','external_link','http://www.agu.edu.tr/akreditasyonlarimiz',NULL,4,25,26,2,'2025-01-03 09:39:53','2026-04-27 10:57:55',NULL),(51,'Birim Kalite Değerlendirmeleri','page_link',NULL,44,18,69,70,2,'2025-01-30 12:37:15','2026-04-27 10:57:55',NULL),(55,'Bültenlerimiz','page_link',NULL,52,4,39,40,2,'2025-03-20 07:55:54','2026-04-27 10:57:55',NULL),(59,'Sürekli İyileştirme Ödülleri','page_link',NULL,57,93,125,126,2,'2025-03-26 11:27:55','2026-04-27 10:57:55',NULL),(64,'2024 ve Önceki Yılllarda İyileştirilen Süreçler','page_link',NULL,63,47,85,86,4,'2025-04-15 09:06:01','2026-04-27 10:57:55',NULL),(65,'2025 Yılı İyileştirilen Süreçleri','page_link',NULL,62,47,83,84,4,'2025-04-15 09:09:17','2026-04-27 10:57:55',NULL),(66,'2024 ve Önceki Yıllarda İyileştirilen Süreçler','page_link',NULL,65,46,77,78,4,'2025-04-15 09:17:17','2026-04-27 10:57:55',NULL),(67,'2025 Yılı İyileştirilen Süreçleri','page_link',NULL,64,46,75,76,4,'2025-04-15 09:19:41','2026-04-27 10:57:55',NULL),(68,'KAP Hazırlık Çalışmaları','internal_link','#',28,18,97,102,2,'2025-04-21 11:43:26','2026-04-27 10:57:55',NULL),(69,'KAP Hazırlık Çalışmaları 2025','page_link',NULL,66,68,98,99,3,'2025-04-21 11:45:18','2026-04-27 10:57:55',NULL),(70,'Program Amaç ve Çıktıları Anketi Raporu','page_link',NULL,67,42,109,110,2,'2025-04-29 10:08:10','2026-04-27 10:57:55',NULL),(71,'Ankete Dayalı İyileştirmeler','page_link',NULL,68,42,121,122,2,'2025-05-09 09:13:58','2026-04-27 10:57:55',NULL),(73,'Komisyon Yönergeleri','page_link',NULL,70,32,20,21,3,'2025-05-26 08:40:37','2026-04-27 10:57:55',NULL),(74,'AGÜ Yönetmelik ve Yönergeleri','page_link',NULL,71,4,5,6,2,'2025-05-29 13:41:47','2026-04-27 10:57:55',NULL),(75,'İç Kontrol','page_link',NULL,72,4,7,16,2,'2025-09-26 11:32:19','2026-04-27 10:57:55',NULL),(78,'Görev Tanımları','page_link',NULL,73,75,8,9,3,'2025-10-15 08:06:03','2026-04-27 10:57:55',NULL),(79,'İş Akış Şemaları','page_link',NULL,74,75,10,11,3,'2025-10-15 08:06:18','2026-04-27 10:57:55',NULL),(80,'Hassas Görevler','page_link',NULL,75,75,12,13,3,'2025-10-15 08:06:41','2026-04-27 10:57:55',NULL),(81,'Formlar','page_link',NULL,76,75,14,15,3,'2025-10-15 08:06:52','2026-04-27 10:57:55',NULL),(82,'TYÇ Logosu Kullanım Hakkı Elde Eden Programlarımız','page_link',NULL,78,4,27,28,2,'2025-11-12 09:26:15','2026-04-27 10:57:55',NULL),(83,'2026 Yılı İyileştirilen Süreçler','page_link',NULL,80,48,91,92,4,'2026-02-06 07:57:39','2026-04-27 10:57:55',NULL),(84,'2026 Yılı İyileştirilen Süreçler','page_link',NULL,81,46,73,74,4,'2026-02-06 08:01:39','2026-04-27 10:57:55',NULL),(85,'2025 ve Önceki Yıllarda İyileştirilen Süreçler','page_link',NULL,82,48,89,90,4,'2026-02-06 08:05:45','2026-04-27 10:57:55',NULL),(86,'2026 Yılı İyileştirilen Süreçler','page_link',NULL,83,47,81,82,4,'2026-02-06 08:16:51','2026-04-27 10:57:55',NULL),(87,'Faaliyet Raporu','page_link',NULL,84,89,133,134,2,'2026-02-13 08:53:08','2026-04-27 10:57:55',NULL),(88,'Eylem Planları','page_link',NULL,85,4,43,44,2,'2026-02-13 09:10:14','2026-04-27 10:57:55',NULL),(89,'Raporlar','internal_link','#',90,NULL,132,141,1,'2026-04-10 10:29:06','2026-04-27 10:57:55',NULL),(90,'Web Sitesi Analizi Geri Bildirim Raporu','page_link',NULL,91,89,139,140,2,'2026-04-10 10:41:22','2026-04-27 10:57:55',NULL),(91,'KİDR Geri Bildirim Raporu','page_link',NULL,92,89,135,136,2,'2026-04-10 10:56:46','2026-04-27 10:57:55',NULL),(92,'Eğitim Komisyonu Kararları Geri Bildirim Raporu','page_link',NULL,93,89,137,138,2,'2026-04-10 11:14:42','2026-04-27 10:57:55',NULL),(93,'Ödüller','internal_link','#',NULL,NULL,124,131,1,'2026-04-27 08:44:08','2026-04-27 10:57:55',NULL),(94,'Eğitimde Yenilikçilik Ödülleri','page_link',NULL,94,93,129,130,2,'2026-04-27 08:46:41','2026-04-27 10:57:55',NULL),(95,'Sürekli İyileştirme Ödülleri','page_link',NULL,57,95,127,128,2,'2026-04-27 08:47:15','2026-04-27 11:00:04',NULL);
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (26,'2013_04_09_062329_create_backpack_revisions_table',1),(27,'2014_10_12_000000_create_users_table',1),(28,'2014_10_12_100000_create_password_resets_table',1),(29,'2015_08_04_130507_create_article_tag_table',1),(30,'2015_08_04_130520_create_articles_table',1),(31,'2015_08_04_130551_create_categories_table',1),(32,'2015_08_04_131614_create_settings_table',1),(33,'2015_08_04_131626_create_tags_table',1),(34,'2015_09_07_190535_create_languages_table',1),(35,'2015_09_10_124414_alter_languages_table',1),(36,'2016_05_05_115641_create_menu_items_table',1),(37,'2016_05_25_121918_create_pages_table',1),(38,'2016_07_24_060017_add_slug_to_categories_table',1),(39,'2016_07_24_060101_add_slug_to_tags_table',1),(40,'2017_12_18_075638_create_icons_table',1),(41,'2018_12_12_075319_create_permission_tables',1),(42,'2019_09_13_093251_create_failed_jobs_table',1),(43,'2019_11_15_115251_create_sliders_table',1),(44,'2019_11_15_163109_create_banners_table',1),(45,'2019_11_18_024225_create_events_table',1),(46,'2019_11_18_024240_create_announcements_table',1),(47,'2019_11_18_024316_create_news_table',1),(48,'2019_11_18_025112_create_features_table',1),(49,'2019_11_18_025147_create_cards_table',1),(50,'2019_11_25_155222_create_persons_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb3_unicode_ci,
  `content` longtext COLLATE utf8mb3_unicode_ci,
  `image` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `category_id` bigint unsigned DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `template` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb3_unicode_ci,
  `extras` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `persons`
--

DROP TABLE IF EXISTS `persons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `persons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb3_unicode_ci,
  `master` text COLLATE utf8mb3_unicode_ci,
  `doctorate` text COLLATE utf8mb3_unicode_ci,
  `research` text COLLATE utf8mb3_unicode_ci,
  `email` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `web` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `avesis` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `research_gate` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `persons`
--

LOCK TABLES `persons` WRITE;
/*!40000 ALTER TABLE `persons` DISABLE KEYS */;
/*!40000 ALTER TABLE `persons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `revisions`
--

DROP TABLE IF EXISTS `revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `revisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `revisionable_type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `revisionable_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `key` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `old_value` text COLLATE utf8mb3_unicode_ci,
  `new_value` text COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `revisions_revisionable_id_revisionable_type_index` (`revisionable_id`,`revisionable_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `revisions`
--

LOCK TABLES `revisions` WRITE;
/*!40000 ALTER TABLE `revisions` DISABLE KEYS */;
/*!40000 ALTER TABLE `revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb3_unicode_ci,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb3_unicode_ci,
  `field` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `active` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sliders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `show_title` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb3_unicode_ci,
  `show_description` tinyint(1) NOT NULL DEFAULT '1',
  `text_horizontal_align` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `text_vertical_align` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'PUBLISHED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-30  7:42:01
