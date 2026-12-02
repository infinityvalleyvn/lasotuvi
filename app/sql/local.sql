-- MySQL dump 10.13  Distrib 8.0.35, for macos13 (arm64)
--
-- Host: localhost    Database: local
-- ------------------------------------------------------
-- Server version	8.0.35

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
-- Table structure for table `chart_relations`
--

DROP TABLE IF EXISTS `chart_relations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chart_relations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `chart_id` int unsigned NOT NULL,
  `related_chart_id` int unsigned NOT NULL,
  `relation_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_chart_pair` (`chart_id`,`related_chart_id`),
  KEY `idx_related_chart` (`related_chart_id`),
  CONSTRAINT `fk_rel_chart` FOREIGN KEY (`chart_id`) REFERENCES `charts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rel_target` FOREIGN KEY (`related_chart_id`) REFERENCES `charts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chart_relations`
--

LOCK TABLES `chart_relations` WRITE;
/*!40000 ALTER TABLE `chart_relations` DISABLE KEYS */;
INSERT INTO `chart_relations` VALUES (1,1,2,'Vợ / Chồng','Vợ','2026-12-02 10:07:59');
INSERT INTO `chart_relations` VALUES (2,2,1,'Vợ / Chồng','Chồng','2026-12-02 10:07:59');
/*!40000 ALTER TABLE `chart_relations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `charts`
--

DROP TABLE IF EXISTS `charts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `charts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `gender` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'M',
  `calendar_type` enum('solar','lunar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'solar',
  `birth_year` smallint unsigned NOT NULL,
  `birth_month` tinyint unsigned NOT NULL,
  `birth_day` tinyint unsigned NOT NULL,
  `birth_hour` tinyint unsigned NOT NULL,
  `birth_minute` tinyint unsigned NOT NULL DEFAULT '0',
  `lunar_is_leap` tinyint(1) NOT NULL DEFAULT '0',
  `effective_lunar_year` smallint unsigned NOT NULL DEFAULT '0',
  `effective_lunar_month` tinyint unsigned NOT NULL DEFAULT '0',
  `effective_lunar_day` tinyint unsigned NOT NULL DEFAULT '0',
  `menh_main_stars` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `cuc_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nap_am` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `group_id` int unsigned DEFAULT NULL,
  `tags_json` text COLLATE utf8mb4_unicode_ci,
  `is_favorite` tinyint(1) NOT NULL DEFAULT '0',
  `default_view_year` smallint unsigned NOT NULL DEFAULT '2026',
  `client_summary` mediumtext COLLATE utf8mb4_unicode_ci,
  `private_notes` mediumtext COLLATE utf8mb4_unicode_ci,
  `year_notes_json` longtext COLLATE utf8mb4_unicode_ci,
  `share_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `share_include_summary` tinyint(1) NOT NULL DEFAULT '1',
  `share_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `share_token` (`share_token`),
  KEY `idx_group_id` (`group_id`),
  KEY `idx_favorite` (`is_favorite`),
  KEY `idx_full_name` (`full_name`),
  CONSTRAINT `fk_charts_group` FOREIGN KEY (`group_id`) REFERENCES `groups_catalog` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `charts`
--

LOCK TABLES `charts` WRITE;
/*!40000 ALTER TABLE `charts` DISABLE KEYS */;
INSERT INTO `charts` VALUES (1,'Nguyễn Minh Hoàng','0912345678','M','solar',1990,5,18,9,30,0,1990,4,24,'Thiên Đồng (V), Thái Âm (M)','Hỏa Lục Cục','Lộ Bàng Thổ',1,'[\"Tư vấn 2026\",\"Doanh nhân\",\"Mệnh Thân đồng cung\"]',1,2026,'Tổng quan lá số:\n- Bổn mệnh thuộc tuýp người có nội lực bền bỉ, thích hợp phát triển sự nghiệp độc lập hoặc giữ vai trò điều hành.\n- Năm 2026 lưu ý cân đối dòng tiền đầu năm, thuận lợi mở rộng quan hệ đối tác vào nửa cuối năm.','Khách mở công ty năm 2021 (đại vận thuận). Cần theo dõi thêm cung Phu Thê và vận hạn tháng 4, tháng 8 âm lịch năm 2026.','{\"2026\":\"Tiểu hạn gặp Sao Lưu chiếu, nhắc khách kiểm tra kỹ hợp đồng tài chính vào tháng 4 và tháng 9 âm.\"}',1,1,'43df51d9855f3c62e2fb1091f9210858','2026-12-02 10:07:59','2026-12-02 10:07:59');
INSERT INTO `charts` VALUES (2,'Trần Thảo Vy','0987654321','F','solar',1992,11,8,15,15,0,1992,10,14,'Vũ Khúc (B), Thất Sát (H)','Kim Tứ Cục','Kiếm Phong Kim',2,'[\"Gia đạo\",\"Phú quý\"]',1,2026,'Điểm sáng lá số:\n- Thiên về sự khéo léo, tinh tế, có duyên với công việc tài chính hoặc cố vấn.\n- Gia đạo hài hòa khi biết lắng nghe và chia sẻ nhịp sống chung.','Vợ của anh Nguyễn Minh Hoàng - cặp lá số đối chiếu hợp xung rất rõ ở cung Phu Thê và Tử Tức.','[]',0,1,NULL,'2026-12-02 10:07:59','2026-12-02 10:07:59');
INSERT INTO `charts` VALUES (3,'Mẫu Nghiệm Lý Dạ Tý (30 Tết Giáp Thìn)','','M','solar',2024,2,9,23,30,0,2024,1,1,'Vô Chính Diệu','Hỏa Lục Cục','Phúc Đăng Hỏa',4,'[\"Dạ Tý 23h\",\"Nghiệm lý Thái Thứ Lang\"]',0,2026,'','Mẫu kiểm chứng quy tắc Giờ Dạ Tý (23:30 ngày 09/02/2024 DL - tức 30 Tết Quý Mão): theo Thái Thứ Lang tự động tính sang Giờ Tý mùng 1 Tết Giáp Thìn (10/02/2024).','[]',0,1,NULL,'2026-12-02 10:07:59','2026-12-02 10:07:59');
/*!40000 ALTER TABLE `charts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `groups_catalog`
--

DROP TABLE IF EXISTS `groups_catalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups_catalog` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#8b4513',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `groups_catalog`
--

LOCK TABLES `groups_catalog` WRITE;
/*!40000 ALTER TABLE `groups_catalog` DISABLE KEYS */;
INSERT INTO `groups_catalog` VALUES (1,'Khách hàng','#9a3412',1,'2026-12-02 10:07:59');
INSERT INTO `groups_catalog` VALUES (2,'Gia đình & Người thân','#15803d',2,'2026-12-02 10:07:59');
INSERT INTO `groups_catalog` VALUES (3,'Bạn bè & Đối tác','#1d4ed8',3,'2026-12-02 10:07:59');
INSERT INTO `groups_catalog` VALUES (4,'Mẫu nghiên cứu','#6d28d9',4,'2026-12-02 10:07:59');
/*!40000 ALTER TABLE `groups_catalog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` longtext COLLATE utf8mb4_unicode_ci,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('admin_password_hash','$2y$10$UNaB0kj59YjTvKdBYL5aD.j3Ge2JQQsY2S1Y.djBwqRX3CRB3fSpq','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('admin_username','admin','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('brand_name','Tử Vi Đẩu Số Tân Biên','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('brand_subtitle','Sổ Lá Số Chuyên Nghiệp & Nghiệm Lý','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('default_theme','paper','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('gemini_api_key','','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('gemini_model','gemini-2.5-flash','2026-12-02 10:07:59');
INSERT INTO `settings` VALUES ('initial_seeded','1','2026-12-02 10:07:59');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-02 10:16:24
