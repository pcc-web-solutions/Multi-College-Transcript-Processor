-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               9.1.0 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for es_mttvc
DROP DATABASE IF EXISTS `es_mttvc`;
CREATE DATABASE IF NOT EXISTS `es_mttvc` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `es_mttvc`;

-- Dumping structure for table es_mttvc.account
DROP TABLE IF EXISTS `account`;
CREATE TABLE IF NOT EXISTS `account` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `acc_id` varchar(3) NOT NULL,
  `acc_name` varchar(50) NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `cat_id` (`acc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.arrear
DROP TABLE IF EXISTS `arrear`;
CREATE TABLE IF NOT EXISTS `arrear` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `term` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `votehead` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `adm` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount` float NOT NULL,
  `date_due` date NOT NULL,
  `state` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `term` (`term`,`year`),
  KEY `votehead` (`votehead`),
  KEY `adm` (`adm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.class
DROP TABLE IF EXISTS `class`;
CREATE TABLE IF NOT EXISTS `class` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `course` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` int NOT NULL,
  `year` year NOT NULL,
  `intake` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `curr_term` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `description` (`description`),
  KEY `course` (`course`),
  KEY `intake` (`intake`),
  CONSTRAINT `class_ibfk_1` FOREIGN KEY (`intake`) REFERENCES `intake` (`abbrev`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.course
DROP TABLE IF EXISTS `course`;
CREATE TABLE IF NOT EXISTS `course` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `department` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `course_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course_level` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `examined_by` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `abbrev` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `terms` int NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `course_code` (`course_code`,`course_level`),
  KEY `course_type` (`course_type`),
  KEY `examined_by` (`examined_by`),
  KEY `course_level` (`course_level`),
  KEY `department` (`department`),
  CONSTRAINT `course_ibfk_1` FOREIGN KEY (`department`) REFERENCES `department` (`dept_code`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `course_ibfk_2` FOREIGN KEY (`course_level`) REFERENCES `course_level` (`description`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `course_ibfk_3` FOREIGN KEY (`course_type`) REFERENCES `course_type` (`code`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `course_ibfk_4` FOREIGN KEY (`examined_by`) REFERENCES `exam_body` (`code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `course` VALUES (1,'300','0301','tep','Level 2','KNEC','Artisan Certificate In Carpentry & Joinery','ACCJ',3,1),(2,'500','ACCT','tep','Level 4','KNEC','Artisan Certificate In Clothing Technology','ACCT',3,1),(3,'700','0202','tep','Level 4','KNEC','Artisan Certificate In Electrical Installation','ACEI',3,1),(4,'200','0402','tep','Level 2','KNEC','Artisan Certificate in Food and Beverage','ACFB',3,1),(5,'300','0304','tep','Level 2','KNEC','Artisan Certificate Masonry','ACM',3,1),(6,'600','0103','tep','Level 4','KNEC','Artisan Certificate In Motor Vehicle Mechanics','ACMVM',3,1),(7,'300','0305','tep','Level 2','KNEC','Artisan Certificate Plumbing','ACP',3,1),(8,'100','AEO','tep','Level 6','CDACC','Agriculture Extension Officer','AEO',3,1),(9,'300','0602','tep','Level 2','KNEC','Artisan Certificate in ICT','AICT',3,1),(10,'400','ARCT','tep','Level 3','CDACC','Architectural Technician','ARCT',3,1),(11,'300','ATD','tep','Level 4','CDACC','Accounting Technician Diploma','ATD',3,1),(12,'300','ATD','tep','Level 6','CDACC','Accounting Technician Diploma','ATD',3,1),(13,'600','AUTO','tep','Level 4','CDACC','Automotive Technician','AUTO',3,1),(14,'600','AUTO','tep','Level 5','CDACC','Automotive Technician','AUTO',3,1),(15,'600','AUTO','tep','Level 6','CDACC','Automotive Technician level 6','AUTO',3,1),(16,'600','AUTODT','tep','Level 5','CDACC','Automotive Technician Dual Training','AUTODT',3,1),(17,'200','BAKTEC','tep','Level 3','CDACC','Baking Technology','BAKTEC',3,1),(18,'200','BAKTEC','tep','Level 5','CDACC','Baking Technology','BAKTEC',3,1),(19,'400','BLT','tep','Level 3','CDACC','Building Technician','BLT',3,1),(20,'400','BLT','tep','Level 5','CDACC','Building Technician','BLT',3,1),(21,'400','BLT','tep','Level 6','CDACC','Building Technician','BLT',3,1),(22,'300','BM','tep','Level 3','CDACC','Business Management','BM',3,1),(23,'300','BM','tep','Level 6','CDACC','Business Management','BM',3,1),(24,'200','BTC','tep','Level 5','CDACC','Baking Technology (Production of Cakes and Pastry Products) Level 5','BTC',3,1),(25,'200','BTH','tep','Level 4','CDACC','Beauty Therapy','BTH',3,1),(26,'200','BTH','tep','Level 5','CDACC','Beauty Therapy','BTH',3,1),(27,'200','BTH','tep','Level 6','CDACC','Beauty Therapy Operations Management','BTH',3,1),(28,'300','1906','tep','Module 1','KNEC','Certificate In Business Management','CBM',3,1),(29,'300','1906','tep','Module 2','KNEC','Certificate In Business Management','CBM',3,1),(30,'300','1819','tep','Module 1','KNEC','Craft Certificate in Catering and Accomodation','CCA',3,1),(31,'300','1819','tep','Module 2','KNEC','Craft Certificate in Catering and Accomodation','CCA',3,1),(32,'400','1301','tep','Module 1','KNEC','Craft Certificate In Carpentry & Joinery','CCCJ',3,1),(33,'400','1301','tep','Module 2','KNEC','Craft Certificate In Carpentry & Joinery','CCCJ',3,1),(34,'200','1802','tep','Module 1','KNEC','Craft Certificate In Food & Beverage','CCFB',3,1),(35,'200','1802','tep','Module 2','KNEC','Craft Certificate In Food & Beverage','CCFB',3,1),(36,'100','1405','tep','Module 1','KNEC','Craft Certificate In General Agriculture','CCGA',3,1),(37,'100','1405','tep','Module 2','KNEC','Craft Certificate In General Agriculture','CCGA',3,1),(38,'100','1308','tep','Module 1','KNEC','Craft Certificate in Land Survey','CCLS',3,1),(39,'100','1308','tep','Module 2','KNEC','Craft Certificate in Land Survey','CCLS',3,1),(40,'300','1304','tep','Module 1','KNEC','Craft Certificate Masonry','CCM',3,1),(41,'300','1304','tep','Module 2','KNEC','Craft Certificate Masonry','CCM',3,1),(42,'300','1305','tep','Module 1','KNEC','Craft Certificate Plumbing','CCP',3,1),(43,'300','1305','tep','Module 2','KNEC','Craft Certificate Plumbing','CCP',3,1),(46,'200','CCTG','tep','Module 1','KNEC','Craft Certificate in Tour Guide Operations','CCTG',3,1),(47,'200','CCTG','tep','Module 2','KNEC','Craft Certificate in Tour Guide Operations','CCTG',3,1),(48,'700','1601','tep','Module 1','KNEC','Craft Certificate In Electrical Engineering(power)','CEEP',3,1),(49,'700','1601','tep','Module 2','KNEC','Craft Certificate In Electrical Engineering(power)','CEEP',3,1),(50,'700','1602','tep','Module 1','KNEC','Craft Certificate In Electrical Engineering(telecommunication)','CEET',3,1),(51,'700','1602','tep','Module 2','KNEC','Craft Certificate In Electrical Engineering(telecommunication)','CEET',3,1),(52,'400','CET','tep','Level 6','CDACC','Civil Engineering Technician','CET',3,1),(55,'300','1908','tep','Module 1','KNEC','Certificate In Human Resource Management','CHRM',3,1),(56,'300','1908','tep','Module 2','KNEC','Certificate In Human Resource Management','CHRM',3,1),(57,'300','1920','btep','Module 1','KNEC','Craft Certificate In Information Communication Technology','CICT',3,1),(58,'300','1920','btep','Module 2','KNEC','Craft Certificate In Information Communication Technology','CICT',3,1),(59,'400','CJ','tep','Level 4','CDACC','Carpentry and Joinery','CJ',3,1),(60,'400','CJ','tep','Level 5','CDACC','Carpentry and Joinery','CJ',3,1),(61,'600','1103','tep','Module 1','KNEC','Craft Certificate In Motor Vehicle Mechanics','CMVM',3,1),(62,'600','1103','tep','Module 2','KNEC','Craft Certificate In Motor Vehicle Mechanics','CMVM',3,1),(63,'300','CPA','btep','Module 1','KNEC','Cpa','CPA',3,1),(64,'300','CPA','btep','Module 2','KNEC','Cpa','CPA',3,1),(65,'300','1903','tep','Module 1','KNEC','Craft Certificate In Supply Chain Management','CSCM',3,1),(66,'300','1903','tep','Module 2','KNEC','Craft Certificate In Supply Chain Management','CSCM',3,1),(67,'300','1904','tep','Module 1','KNEC','Certificate Science Laboratory Technology','CSLT',3,1),(68,'300','1904','tep','Module 2','KNEC','Certificate Science Laboratory Technology','CSLT',3,1),(69,'300','1901','s&g','Module 1','KNEC','Certificate In Secretarial Studies','CSS',3,1),(70,'300','1901','s&g','Module 2','KNEC','Certificate In Secretarial Studies','CSS',3,1),(71,'600','2503','btep','Module 1','KNEC','Diploma In Automotive Engineering','DAE',3,1),(72,'600','2503','btep','Module 2','KNEC','Diploma In Automotive Engineering','DAE',3,1),(73,'600','2503','btep','Module 3','KNEC','Diploma In Automotive Engineering','DAE',3,1),(74,'400','2710','btep','Module 1','KNEC','Diploma In Architecture','DARD',3,1),(75,'400','2710','btep','Module 2','KNEC','Diploma In Architecture','DARD',3,1),(76,'400','2710','btep','Module 3','KNEC','Diploma In Architecture','DARD',3,1),(77,'300','2906','btep','Module 1','KNEC','Diploma Business Management','DBM',3,1),(78,'300','2906','btep','Module 2','KNEC','Diploma Business Management','DBM',3,1),(79,'300','2906','btep','Module 3','KNEC','Diploma Business Management','DBM',3,1),(80,'400','2704','btep','Module 1','KNEC','Diploma In Building Technology','DBT',3,1),(81,'400','2704','btep','Module 2','KNEC','Diploma In Building Technology','DBT',3,1),(82,'400','2704','btep','Module 3','KNEC','Diploma In Building Technology','DBT',3,1),(83,'200','2819','tep','Module 1','KNEC','Diploma in Catering and Accomodation','DCAC',3,1),(84,'200','2819','tep','Module 2','KNEC','Diploma in Catering and Accomodation','DCAC',3,1),(85,'200','2819','tep','Module 3','KNEC','Diploma in Catering and Accomodation','DCAC',3,1),(86,'400','2707','tep','Module 1','KNEC','Diploma In Civil Engineering','DCE',3,1),(87,'400','2707','tep','Module 2','KNEC','Diploma In Civil Engineering','DCE',3,1),(88,'400','2707','tep','Module 3','KNEC','Diploma In Civil Engineering','DCE',3,1),(89,'700','2603','tep','Module 1','KNEC','Diploma In Electrical Engineering (instrumentation)','DEEI',3,1),(90,'700','2603','tep','Module 2','KNEC','Diploma In Electrical Engineering (instrumentation)','DEEI',3,1),(91,'700','2603','tep','Module 3','KNEC','Diploma In Electrical Engineering (instrumentation)','DEEI',3,1),(92,'700','2601','tep','Module 1','KNEC','Diploma In Electrical Engineering (power)','DEEP',3,1),(93,'700','2601','tep','Module 2','KNEC','Diploma In Electrical Engineering (power)','DEEP',3,1),(94,'700','2601','tep','Module 3','KNEC','Diploma In Electrical Engineering (power)','DEEP',3,1),(95,'700','2602','tep','Module 1','KNEC','Diploma In Electrical Engineering Telecommunication','DEET',3,1),(96,'700','2602','tep','Module 2','KNEC','Diploma In Electrical Engineering Telecommunication','DEET',3,1),(97,'700','2602','tep','Module 3','KNEC','Diploma In Electrical Engineering Telecommunication','DEET',3,1),(98,'200','2802','tep','Module 1','KNEC','Diploma In Food & Beverage Production & Services','DFB',3,1),(99,'200','2802','tep','Module 2','KNEC','Diploma In Food & Beverage Production & Services','DFB',3,1),(100,'200','2802','tep','Module 3','KNEC','Diploma In Food & Beverage Production & Services','DFB',3,1),(101,'200','2803','tep','Module 1','KNEC','Diploma Fashion Design And Clothing','DFDC',3,1),(102,'200','2803','tep','Module 2','KNEC','Diploma Fashion Design And Clothing','DFDC',3,1),(103,'200','2803','tep','Module 3','KNEC','Diploma Fashion Design And Clothing','DFDC',3,1),(104,'100','2405','btep','Module 1','KNEC','Diploma In General Agriculture','DGA',3,1),(105,'100','2405','btep','Module 2','KNEC','Diploma In General Agriculture','DGA',3,1),(106,'100','2405','btep','Module 3','KNEC','Diploma In General Agriculture','DGA',3,1),(107,'300','2908','btep','Module 1','KNEC','Diploma Human Resources Management','DHRM',3,1),(108,'300','2908','btep','Module 2','KNEC','Diploma Human Resources Management','DHRM',3,1),(109,'300','2908','btep','Module 3','KNEC','Diploma Human Resources Management','DHRM',3,1),(110,'800','2920','btep','Module 1','KNEC','Diploma Information Communication Technology','DICT',3,1),(111,'800','2920','btep','Module 2','KNEC','Diploma Information Communication Technology','DICT',3,1),(112,'800','2920','btep','Module 3','KNEC','Diploma Information Communication Technology','DICT',3,1),(113,'100','2312','tep','Module 1','KNEC','Diploma in Land Survey','DLS',3,1),(114,'100','2312','tep','Module 2','KNEC','Diploma in Land Survey','DLS',3,1),(115,'100','2312','tep','Module 3','KNEC','Diploma in Land Survey','DLS',3,1),(116,'300','2306','tep','Module 1','KNEC','Diploma in Quantity Survey','DQS',3,1),(117,'300','2306','tep','Module 2','KNEC','Diploma in Quantity Survey','DQS',3,1),(118,'300','2306','tep','Module 3','KNEC','Diploma in Quantity Survey','DQS',3,1),(119,'300','2903','btep','Module 1','KNEC','Diploma In Supply Chain Management','DSCM',3,1),(120,'300','2903','btep','Module 2','KNEC','Diploma In Supply Chain Management','DSCM',3,1),(121,'300','2903','btep','Module 3','KNEC','Diploma In Supply Chain Management','DSCM',3,1),(122,'300','2901','s&g','Module 1','KNEC','Diploma Secretarial Studies','DSS',3,1),(123,'300','2901','s&g','Module 2','KNEC','Diploma Secretarial Studies','DSS',3,1),(124,'300','2901','s&g','Module 3','KNEC','Diploma Secretarial Studies','DSS',3,1),(125,'700','EE','tep','Level 6','CDACC','Electrical Engineering','EE',3,1),(126,'700','EEDT','tep','Level 6','CDACC','Electrical Engineering Dual Training','EEDT',3,1),(127,'700','EI','tep','Level 4','CDACC','Electrical Installation','EI',3,1),(128,'700','EO','tep','Level 5','CDACC','Electrical operations','EO',3,1),(129,'200','FBP','tep','Level 4','CDACC','Food and Beverage Production (Culinary)','FBP',3,1),(130,'200','FBP','tep','Level 5','CDACC','Food and Beverage Production (Culinary)','FBP',3,1),(131,'200','FBP','tep','Level 6','CDACC','Food and Beverage Production (Culinary)','FBP',3,1),(132,'200','FBPDT','tep','Level 4','CDACC','Food and Beverage Production (Culinary) Dual Training','FBPDT',3,1),(133,'500','FD','tep','Level 5','CDACC','Fashion Design','FD',3,1),(134,'500','FDM','tep','Level 6','CDACC','Fashion Design Management','FDM',3,1),(135,'500','FT','tep','Level 4','CDACC','Fashion Technology','FT',3,1),(136,'300','GRM','tep','Level 1','CDACC','Germany','GRM',3,1),(137,'200','HD','tep','Level 3','CDACC','Hairdressing','HD',3,1),(138,'200','HD','tep','Level 4','CDACC','Hairdressing','HD',3,1),(139,'200','HD','tep','Level 5','CDACC','Hairdressing','HD',3,1),(140,'200','HD','tep','Level 6','CDACC','Hairdressing','HD',3,1),(141,'200','HDBT','tep','Level 3','CDACC','Hairdressing and Beauty Therapy','HDBT',3,1),(142,'300','HRM','btep','Level 5','CDACC','Human Resource Management','HRM',3,1),(143,'800','ICT','btep','Level 4','CDACC','Information and Communication Technology','ICT',3,1),(144,'800','ICT','btep','Level 5','CDACC','Information and Communication Technology','ICT',3,1),(145,'800','ICT','btep','Level 6','CDACC','Information and Communication Technology','ICT',3,1),(146,'300','JTI','btep','Level 6','CDACC','Jitume Initiative','JTI',3,1),(147,'300','LS','tep','Level 5','CDACC','Land Survey','LS',3,1),(148,'300','LS','tep','Level 6','CDACC','Land Survey','LS',3,1),(149,'300','MAS','tep','Level 4','CDACC','Masonry','MAS',3,1),(150,'300','OA','btep','Level 5','CDACC','Office Administration','OA',3,1),(151,'300','OA','btep','Level 6','CDACC','Office Administration','OA',3,1),(152,'300','PL','tep','Level 4','CDACC','Plumbing','PL',3,1),(153,'300','PL','tep','Level 5','CDACC','Plumbing','PL',3,1),(154,'300','PLDT','tep','Level 5','CDACC','Plumbing Dual Training','PLDT',3,1),(155,'300','QS','tep','Level 6','CDACC','Quantity Survey','QS',3,1),(156,'100','SARD','tep','Level 5','CDACC','Sustainable Agriculture & Rural Development','SARD',7,1),(157,'200','SCM','btep','Level 5','CDACC','Supply Chain Management','SCM',3,1),(158,'200','SCM','btep','Level 6','CDACC','Supply Chain Management','SCM',3,1),(159,'200','SLT','tep','Level 5','CDACC','Science Laboratory Technician','SLT',3,1),(160,'200','SLT','tep','Level 6','CDACC','Science Laboratory Technology','SLT',3,1),(161,'800','TEL','btep','Level 6','CDACC','Telecommunication Engineering','TEL',3,1),(162,'200','TTM','tep','Level 5','CDACC','Tourism and Travel Management','TTM',3,1),(163,'700','WL','tep','Level 4','CDACC','Welding Artisan','WL',3,1),(164,'300','1902','btep','Module 1','KNEC','Craft Certificate in Sales and Marketing','CSM',3,1),(165,'300','1902','btep','Module 2','KNEC','Craft Certificate in Sales and Marketing','CSM',2,1),(166,'300','2902','btep','Module 1','KNEC','Diploma in Sales and Marketing','DSM',3,1),(167,'300','2902','btep','Module 2','KNEC','Diploma in Sales and Marketing','DSM',2,1),(168,'300','2902','btep','Module 3','KNEC','Diploma in Sales and Marketing','DSM',2,1),(169,'400','2705','tep','Module 1','KNEC','Diploma in Building Technology','DBT',3,1),(170,'400','2705','tep','Module 2','KNEC','Diploma in Building Technology','DBT',2,1),(171,'400','2705','tep','Module 3','KNEC','Diploma in Building Technology','DBT',2,1),(172,'600','1503','btep','Module 1','KNEC','Craft Certificate in Automotive Engineering','CAE',3,1),(173,'600','1503','btep','Module 2','KNEC','Craft Certificate in Automotive Engineering','CAE',2,1),(174,'200','1801','btep','Module 1','KNEC','Craft Certificate in Fashion Design and Clothing Technology','CFDCT',3,1),(175,'200','1801','btep','Module 2','KNEC','Craft Certificate in Fashion Design and Clothing Technology','CFDCT',2,1);

-- Dumping structure for table es_mttvc.course_level
DROP TABLE IF EXISTS `course_level`;
CREATE TABLE IF NOT EXISTS `course_level` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `description` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course_type` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stage` int NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `title` (`description`),
  KEY `type` (`course_type`),
  CONSTRAINT `course_level_ibfk_1` FOREIGN KEY (`course_type`) REFERENCES `course_type` (`code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `course_level` VALUES (13,'Level 1','tep',1),(14,'Level 2','tep',2),(15,'Level 3','tep',3),(16,'Level 4','tep',4),(17,'Level 5','tep',5),(18,'Level 6','tep',6),(19,'Module 1','btep',1),(20,'Module 2','btep',2),(21,'Module 3','btep',3),(22,'Stage 1','s&g',1),(23,'Stage 2','s&g',2),(24,'Stage 3','s&g',3);

-- Dumping structure for table es_mttvc.course_type
DROP TABLE IF EXISTS `course_type`;
CREATE TABLE IF NOT EXISTS `course_type` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `course_type` VALUES (1,'btep','Business Technical Examination Programme'),(2,'s&g','Single and Group'),(3,'tep','Technical Examination Programme');

-- Dumping structure for table es_mttvc.department
DROP TABLE IF EXISTS `department`;
CREATE TABLE IF NOT EXISTS `department` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `dept_code` varchar(5) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  `abbreviation` varchar(20) NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `dept_code` (`dept_code`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.
INSERT INTO `department` VALUES (1,'100','Agriculture and Environmental Studies','A.E.S'),(2,'200','Hospitality and Tourism Management','H.T.M'),(4,'400','Building and Civil Engineering','B.C.E'),(5,'500','Fashion Design and Cosmetology','F.D.C'),(7,'700','Electrical Electronics and Engineering','E.E.E'),(8,'800','Computing and Informatics','C.I'),(12,'600','Mechanical and Automotive Engineering','M.A.E'),(13,'300','Business and Liberal Studies','LIBS'),(15,'900','Applied Science','A.SCI');

-- Dumping structure for table es_mttvc.department_hod
DROP TABLE IF EXISTS `department_hod`;
CREATE TABLE IF NOT EXISTS `department_hod` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `department` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hod_name` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hod_roll` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `hod_name` (`hod_name`),
  KEY `department` (`department`),
  CONSTRAINT `department_hod_ibfk_1` FOREIGN KEY (`hod_name`) REFERENCES `trainer` (`trainer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `department_hod_ibfk_2` FOREIGN KEY (`department`) REFERENCES `department` (`dept_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.designation
DROP TABLE IF EXISTS `designation`;
CREATE TABLE IF NOT EXISTS `designation` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `code` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.employment_term
DROP TABLE IF EXISTS `employment_term`;
CREATE TABLE IF NOT EXISTS `employment_term` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `description` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `employment_term` VALUES (2,'BOM'),(4,'Contract'),(3,'Internship'),(1,'Permanent'),(5,'Volunteer');

-- Dumping structure for table es_mttvc.exam
DROP TABLE IF EXISTS `exam`;
CREATE TABLE IF NOT EXISTS `exam` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `session` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `year` year NOT NULL,
  `exam_code` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `exam_name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `exam_no` int NOT NULL,
  `entry` tinyint(1) NOT NULL DEFAULT '0',
  `analysis` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `session` (`session`,`year`,`exam_code`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.exam_body
DROP TABLE IF EXISTS `exam_body`;
CREATE TABLE IF NOT EXISTS `exam_body` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `curr_id` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `exam_body` VALUES (1,'CDACC','Curriculum Development Assessment and Certification Council'),(2,'KNEC','Kenya National Examination Council'),(3,'NITA','National Industrial Training Authority');

-- Dumping structure for table es_mttvc.exam_session
DROP TABLE IF EXISTS `exam_session`;
CREATE TABLE IF NOT EXISTS `exam_session` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `term` varchar(10) NOT NULL,
  `year` year NOT NULL,
  `exam` varchar(10) NOT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.expense
DROP TABLE IF EXISTS `expense`;
CREATE TABLE IF NOT EXISTS `expense` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `id` varchar(6) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reason` text NOT NULL,
  `amt` double NOT NULL DEFAULT '0',
  `account` varchar(3) NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `id` (`id`),
  KEY `account` (`account`),
  KEY `term` (`term`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.grading
DROP TABLE IF EXISTS `grading`;
CREATE TABLE IF NOT EXISTS `grading` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `curriculum` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `min_mark` double NOT NULL,
  `max_mark` double NOT NULL,
  `grade_value` int NOT NULL,
  `grade` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `initial` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `curriculum` (`curriculum`),
  CONSTRAINT `grading_ibfk_1` FOREIGN KEY (`curriculum`) REFERENCES `exam_body` (`code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `grading` VALUES (1,'CDACC',80,100,1,'Mastery','MSTR'),(2,'CDACC',65,79,2,'Proficient','PROF'),(3,'CDACC',50,64,3,'Competent','CMPT'),(4,'CDACC',0,49,4,'Not Yet Competent','NYC'),(5,'KNEC',80,100,1,'Distinction 1','DIST'),(6,'KNEC',75,79,2,'Distinction 2','DIST'),(7,'KNEC',70,74,3,'Credit 3','CRDT'),(8,'KNEC',60,69,4,'Credit 4','CRDT'),(9,'KNEC',50,59,5,'Pass 5','PASS'),(10,'KNEC',40,49,6,'Pass 6','PASS'),(11,'KNEC',30,39,7,'Fail 7','FAIL'),(12,'KNEC',0,29,8,'Fail 8','FAIL');

-- Dumping structure for table es_mttvc.intake
DROP TABLE IF EXISTS `intake`;
CREATE TABLE IF NOT EXISTS `intake` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `int_name` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `abbrev` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `abbrev` (`abbrev`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `intake` VALUES (1,'January','Jan'),(2,'May','May'),(3,'September','Sep');

-- Dumping structure for table es_mttvc.mark
DROP TABLE IF EXISTS `mark`;
CREATE TABLE IF NOT EXISTS `mark` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `adm` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `term` int NOT NULL,
  `exam` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `session` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `theory` int NOT NULL,
  `practical` int DEFAULT NULL,
  `mark` double NOT NULL,
  `ispublished` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`sn`),
  KEY `adm` (`adm`),
  KEY `level` (`level`),
  KEY `unit` (`unit`),
  KEY `exam` (`exam`),
  KEY `course` (`course`,`level`),
  CONSTRAINT `mark_ibfk_1` FOREIGN KEY (`adm`) REFERENCES `student` (`adm`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mark_ibfk_3` FOREIGN KEY (`level`) REFERENCES `course_level` (`description`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mark_ibfk_4` FOREIGN KEY (`unit`) REFERENCES `unit` (`unit_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.mark_entry_date
DROP TABLE IF EXISTS `mark_entry_date`;
CREATE TABLE IF NOT EXISTS `mark_entry_date` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `year` year NOT NULL,
  `term` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Closed',
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.mark_entry_limit
DROP TABLE IF EXISTS `mark_entry_limit`;
CREATE TABLE IF NOT EXISTS `mark_entry_limit` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `course_type` varchar(10) NOT NULL,
  `course_level` int NOT NULL,
  `paper_type` varchar(20) NOT NULL,
  `min_weigh` int NOT NULL DEFAULT '0',
  `max_weigh` int NOT NULL DEFAULT '100',
  PRIMARY KEY (`sn`),
  KEY `course_type` (`course_type`),
  KEY `paper_type` (`paper_type`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.payment
DROP TABLE IF EXISTS `payment`;
CREATE TABLE IF NOT EXISTS `payment` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `p_id` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `term` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `adm` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `votehead_id` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amt_paid` float NOT NULL,
  `p_date` date NOT NULL,
  `p_method` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `p_id` (`p_id`),
  KEY `adm` (`adm`),
  KEY `votehead_id` (`votehead_id`),
  KEY `term` (`term`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.promotion_request
DROP TABLE IF EXISTS `promotion_request`;
CREATE TABLE IF NOT EXISTS `promotion_request` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `adm` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `term` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `req_date` date NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `adm` (`adm`),
  KEY `level` (`level`),
  KEY `class` (`class`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.report
DROP TABLE IF EXISTS `report`;
CREATE TABLE IF NOT EXISTS `report` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `min_nos` int NOT NULL,
  `max_nos` int NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.rpt_signatory
DROP TABLE IF EXISTS `rpt_signatory`;
CREATE TABLE IF NOT EXISTS `rpt_signatory` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `report` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `designation` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sname` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `report` (`report`),
  KEY `sname` (`sname`),
  KEY `designation` (`designation`),
  CONSTRAINT `rpt_signatory_ibfk_1` FOREIGN KEY (`designation`) REFERENCES `designation` (`code`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rpt_signatory_ibfk_2` FOREIGN KEY (`sname`) REFERENCES `trainer` (`trainer_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.session
DROP TABLE IF EXISTS `session`;
CREATE TABLE IF NOT EXISTS `session` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `term_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `opening_date` date NOT NULL,
  `closing_date` date NOT NULL,
  `term_no` int NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `term_name` (`term_name`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=UTF8MB4_GENERAL_CI;

INSERT INTO `session` VALUES (1,'Jan - March',2024,'2024-01-01','2024-04-30',1,0),(2,'May - July',2024,'2024-05-01','2024-08-31',2,1),(3,'Sep - Nov',2024,'2024-09-01','2024-11-30',3,0);

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.signatory
DROP TABLE IF EXISTS `signatory`;
CREATE TABLE IF NOT EXISTS `signatory` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `designation` varchar(10) NOT NULL,
  `sname` varchar(10) NOT NULL,
  `rankpos` int NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `sname` (`sname`),
  KEY `designation` (`designation`),
  CONSTRAINT `signatory_ibfk_1` FOREIGN KEY (`sname`) REFERENCES `trainer` (`trainer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `signatory_ibfk_2` FOREIGN KEY (`designation`) REFERENCES `designation` (`code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.std_status
DROP TABLE IF EXISTS `std_status`;
CREATE TABLE IF NOT EXISTS `std_status` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `description` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.student
DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `adm` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gender` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date NOT NULL,
  `doa` date NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_no` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_no` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `intake` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `added_by` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `adm` (`adm`),
  KEY `intake` (`intake`),
  KEY `status` (`status`),
  KEY `course` (`course`,`level`) USING BTREE,
  KEY `added_by` (`added_by`),
  KEY `level` (`level`),
  KEY `class` (`class`),
  CONSTRAINT `student_ibfk_2` FOREIGN KEY (`level`) REFERENCES `course_level` (`description`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_ibfk_3` FOREIGN KEY (`intake`) REFERENCES `intake` (`abbrev`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_ibfk_4` FOREIGN KEY (`added_by`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.student_class
DROP TABLE IF EXISTS `student_class`;
CREATE TABLE IF NOT EXISTS `student_class` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `adm` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `course` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `term` int NOT NULL,
  `class` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.system_date
DROP TABLE IF EXISTS `system_date`;
CREATE TABLE IF NOT EXISTS `system_date` (
  `System_date` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.trainer
DROP TABLE IF EXISTS `trainer`;
CREATE TABLE IF NOT EXISTS `trainer` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `department` varchar(10) NOT NULL,
  `trainer_id` varchar(10) NOT NULL,
  `first_name` varchar(25) NOT NULL,
  `last_name` varchar(25) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone_no` varchar(10) NOT NULL,
  `empl_terms` varchar(20) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `trainer_id` (`trainer_id`),
  UNIQUE KEY `phone_no` (`phone_no`),
  UNIQUE KEY `email` (`email`),
  KEY `department` (`department`),
  KEY `empl_terms` (`empl_terms`),
  CONSTRAINT `trainer_ibfk_1` FOREIGN KEY (`department`) REFERENCES `department` (`dept_code`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trainer_ibfk_2` FOREIGN KEY (`empl_terms`) REFERENCES `employment_term` (`description`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.trainer_unit
DROP TABLE IF EXISTS `trainer_unit`;
CREATE TABLE IF NOT EXISTS `trainer_unit` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `trainer` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `class` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `unit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `trainer` (`trainer`),
  KEY `unit` (`unit`),
  KEY `class` (`class`),
  CONSTRAINT `trainer_unit_ibfk_1` FOREIGN KEY (`trainer`) REFERENCES `trainer` (`trainer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trainer_unit_ibfk_2` FOREIGN KEY (`class`) REFERENCES `class` (`description`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trainer_unit_ibfk_3` FOREIGN KEY (`unit`) REFERENCES `unit` (`unit_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.unit
DROP TABLE IF EXISTS `unit`;
CREATE TABLE IF NOT EXISTS `unit` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `course` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `unit_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `unit_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `duration` smallint NOT NULL,
  `crd_factors` float NOT NULL,
  `ass_from` int NOT NULL,
  `ass_to` int NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `unit_code` (`unit_code`),
  KEY `category` (`category`),
  KEY `course_code` (`course`,`level`(20)) USING BTREE,
  KEY `level` (`level`),
  CONSTRAINT `unit_ibfk_1` FOREIGN KEY (`category`) REFERENCES `unit_category` (`description`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `unit_ibfk_2` FOREIGN KEY (`level`) REFERENCES `course_level` (`description`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `unit` VALUES (1,'SARD','Level 5',' AGR/CU/SARD/BC/07/5/A','Occupational Safety and Health Practices','Basic',25,2.5,1,1),(2,'BTH','Level 5',' COS/CU/BT/CR/08/5/A','Industrial attachment ','Core',360,36,5,5),(3,'BTH','Level 6',' COS/CU/BT/CR/09/6','Industrial attachment  ','Core',480,48,5,5),(4,'SARD','Level 5',' GR/CU/SARD/BC/01/5/A','Communication Skills','Basic',25,2.5,1,1),(5,'SARD','Level 5',' GR/CU/SARD/BC/02/5/A','Numeracy Skills','Basic',40,4,1,1),(6,'SARD','Level 5',' GR/CU/SARD/BC/03/5/A','Digital Literacy','Basic',45,4.5,1,1),(7,'SARD','Level 5',' GR/CU/SARD/BC/04/5/A','Entrepreneurial Skills','Basic',70,7,1,1),(8,'SARD','Level 5',' GR/CU/SARD/BC/05/5/A','Employability Skills','Basic',50,5,1,1),(9,'SARD','Level 5',' GR/CU/SARD/BC/06/5/A','Environmental Literacy','Basic',25,2.5,1,1),(10,'0103','Level 4','0103/213','Trade Theory','Core',100,10,1,3),(11,'0103','Level 4','0103/214','Applied Geometry','Core',100,10,1,3),(12,'0103','Level 4','0103/215','Support Subjects','Core',100,10,1,3),(13,'0103','Level 4','0103/315','Trade Practice','Core',100,10,1,3),(14,'0202','Level 4','0202/211','Trade Project','Core',100,10,1,3),(15,'0202','Level 4','0202/212','Course Work Project','Core',100,10,1,3),(16,'0202','Level 4','0202/213','Trade Theory','Core',100,10,1,3),(17,'0202','Level 4','0202/214','Applied Geometry','Core',100,10,1,3),(18,'0202','Level 4','0202/215','Science/Gs/Maths','Core',100,10,1,3),(19,'0301','Level 4','0301/211','Trade Practice','Core',100,10,1,3),(20,'0301','Level 4','0301/212','Maths','Core',100,10,1,3),(21,'0301','Level 4','0301/213','Trade Theory /Science','Core',100,10,1,3),(22,'0301','Level 4','0301/214','Applied Geometry ','Core',100,10,1,3),(23,'0301','Level 4','0301/215','General Studies','Core',100,10,1,3),(24,'0304','Level 4','0304/211','Trade Practice','Core',100,10,1,3),(25,'0304','Level 4','0304/212','Maths','Core',100,10,1,3),(26,'0304','Level 4','0304/213','Trade Theory /Science','Core',100,10,1,3),(27,'0304','Level 4','0304/214','Applied Geometry ','Core',100,10,1,3),(28,'0304','Level 4','0304/215','General Studies','Core',100,10,1,3),(29,'0305','Level 4','0305/211','Trade Practice','Core',100,10,1,3),(30,'0305','Level 4','0305/212','Maths','Core',100,10,1,3),(31,'0305','Level 4','0305/213','Trade Theory /Science','Core',100,10,1,3),(32,'0305','Level 4','0305/214','Applied Geometry ','Core',100,10,1,3),(33,'0305','Level 4','0305/215','General Studies','Core',100,10,1,3),(34,'0402','Level 4','0402/211','Food And Beverage Production','Core',100,10,1,3),(35,'0402','Level 4','0402/212A','Serice Theory','Core',100,10,1,3),(36,'0402','Level 4','0402/212B','Food Production','Core',100,10,1,3),(37,'0402','Level 4','0402/212C','Catering Premises','Core',100,10,1,3),(38,'0402','Level 4','0402/212D','Nutrition','Core',100,10,1,3),(39,'0402','Level 4','0402/212E','Science','Core',100,10,1,3),(40,'0402','Level 4','0402/215A','Physical Science','Core',100,10,1,3),(41,'0402','Level 4','0402/215B','Maths','Core',100,10,1,3),(42,'0402','Level 4','0402/215C','General Studies','Core',100,10,1,3),(43,'0402','Level 4','0402/216','Trade Practice Food And Beverage  Service','Core',100,10,1,3),(44,'0602','Level 4','0602/101','Ict','Core',100,10,1,3),(45,'0602','Level 4','0602/102','Computer Applications','Core',100,10,1,3),(46,'1301','Level 5','1301/311','Mathematics','Core',100,10,1,3),(47,'1301','Level 5','1301/312','Technical Drawing','Core',100,10,1,3),(48,'1301','Level 5','1301/313','Site & Workshop Management','Core',100,10,1,3),(49,'1301','Level 5','1301/314','Trade Theory ','Core',100,10,1,3),(50,'1301','Level 5','1301/315','Trade Practice','Core',100,10,1,3),(51,'1301','Level 5','1301/316','E.P And Trade Project','Core',100,10,1,3),(52,'1304','Level 5','1304/311','Mathematics','Core',100,10,1,3),(53,'1304','Level 5','1304/312','Technical Drawing','Core',100,10,1,3),(54,'1304','Level 5','1304/313','Site & Workshop Management','Core',100,10,1,3),(55,'1304','Level 5','1304/314','Trade Theory','Core',100,10,1,3),(56,'1304','Level 5','1304/315','Trade Practice','Core',100,10,1,3),(57,'1304','Level 5','1304/316','E.P And Trade Project','Core',100,10,1,3),(58,'1305','Level 5','1305/311','Mathematics','Core',100,10,1,3),(59,'1305','Level 5','1305/312','Technical Drawing','Core',100,10,1,3),(60,'1305','Level 5','1305/313','Site & Workshop Management','Core',100,10,1,3),(61,'1305','Level 5','1305/314','Trade Theory','Core',100,10,1,3),(62,'1305','Level 5','1305/315','Trade Practice','Core',100,10,1,3),(63,'1305','Level 5','1305/316','E.P And Trade Project','Core',100,10,1,3),(64,'1405','Module 1','1405/311','Crop Production','Core',100,10,1,3),(65,'1405','Module 1','1405/312','Animal Production','Core',100,10,1,3),(66,'1405','Module 1','1405/313','Agricultural Economics','Core',100,10,1,3),(67,'1405','Module 1','1405/314A','Extension','Core',100,10,1,3),(68,'1405','Module 1','1405/314B','Home Economics','Core',100,10,1,3),(69,'1405','Module 1','1405/315','Agricultura Engineering','Core',100,10,1,3),(70,'1405','Module 1','1405/316A','Entreprenuership','Core',100,10,1,3),(71,'1405','Module 1','1405/316B','Trade','Core',100,10,1,3),(72,'1503','Module 1','1503/101A','Entrepreneurship','Core',100,10,1,3),(73,'1503','Module 1','1503/101B','Information Communication Technology ','Core',100,10,1,3),(74,'1503','Module 1','1503/102A','Applied Science','Core',100,10,1,3),(75,'1503','Module 1','1503/102B','Electrical Principles ','Core',100,10,1,3),(76,'1503','Module 1','1503/102C','Engineering Mathematics I ','Core',100,10,1,3),(77,'1503','Module 1','1503/104','Technical Drawing I ','Core',100,10,1,3),(78,'1503','Module 1','1503/105A','Workshop Technology ','Core',100,10,1,3),(79,'1503','Module 1','1503/105B','Vehicle Technology ','Core',100,10,1,3),(80,'1503','Module 1','1503/105C','Vehicle Body Work','Core',100,10,1,3),(81,'1503','Module 2','1503/201','Communication Skills ','Core',100,10,1,3),(82,'1503','Module 2','1503/202','Workshop Organisation And Management','Core',100,10,1,3),(83,'1503','Module 2','1503/203','Engineering Mathematics Ii','Core',100,10,1,3),(84,'1503','Module 2','1503/204','Technical Drawing Ii ','Core',100,10,1,3),(85,'1503','Module 2','1503/205A','Vehicle Electrical And Electronic Systems','Core',100,10,1,3),(86,'1503','Module 2','1503/205B','Vehicle Engines Technology','Core',100,10,1,3),(87,'1503','Module 2','1503/210','Driving Skills (Not Tested In Knec)','Core',100,10,1,3),(88,'1503','Module 2','1503/211','Life Skills (Not Tested In Knec)','Core',100,10,1,3),(89,'1503','Module 2','1503/212','Business Plan (Not Tested In Knec)','Core',100,10,1,3),(90,'1503','Module 2','1503/213','Trade Project (Not Tested In Knec)','Core',100,10,1,3),(91,'1601','Module 1','1601/101A','Ict','Core',100,10,1,3),(92,'1601','Module 1','1601/101B','Ep','Core',100,10,1,3),(93,'1601','Module 1','1601/102','App Science Principles & Electronics','Core',100,10,1,3),(94,'1601','Module 1','1601/103','Maths','Core',100,10,1,3),(95,'1601','Module 1','1601/104','Technical Drawing','Core',100,10,1,3),(96,'1601','Module 1','1601/105A','Eit','Core',100,10,1,3),(97,'1601','Module 1','1601/105B','Solar','Core',100,10,1,3),(98,'1601','Module 1','1601/106','Practice','Core',100,10,1,3),(99,'1601','Module 2','1601/201','Communication Skills','Core',100,10,1,3),(100,'1601','Module 2','1601/202','Workshop Organization Mgmt','Core',100,10,1,3),(101,'1601','Module 2','1601/203','Mathematics 2','Core',100,10,1,3),(102,'1601','Module 2','1601/204A','Micprocessor 2','Core',100,10,1,3),(103,'1601','Module 2','1601/204B','Principles  2','Core',100,10,1,3),(104,'1601','Module 2','1601/204C','Emfd','Core',100,10,1,3),(105,'1601','Module 2','1601/205','Trade Practice','Core',100,10,1,3),(106,'1601','Module 2','1601/206','Practice','Core',100,10,1,3),(107,'1602','Module 2','1602/201','Communication Skills/Life Skills','Core',100,10,1,3),(108,'1602','Module 2','1602/202','Workshop Organization Mgmt','Core',100,10,1,3),(109,'1602','Module 2','1602/203','Mathematics 2','Core',100,10,1,3),(110,'1602','Module 2','1602/204A','Micprocessor 2','Core',100,10,1,3),(111,'1602','Module 2','1602/204B','Principles  2','Core',100,10,1,3),(112,'1602','Module 2','1602/204C','Emfd','Core',100,10,1,3),(113,'1602','Module 2','1602/205A','Radio Sys + Tv Systems','Core',100,10,1,3),(114,'1602','Module 2','1602/205B','Data Communication','Core',100,10,1,3),(115,'1602','Module 2','1602/206','Practice','Core',100,10,1,3),(116,'1602','Module 2','1602/207','Project','Core',100,10,1,3),(117,'1801','Module 1','1801/101A','Ict','Core',100,10,1,3),(118,'1801','Module 1','1801/101B','Mathematics','Core',100,10,1,3),(119,'1801','Module 1','1801/101C','Entreprenuership','Core',100,10,1,3),(120,'1801','Module 1','1801/102A','Art & Design','Core',100,10,1,3),(121,'1801','Module 1','1801/102B','Fashion Design And Sketching','Core',100,10,1,3),(122,'1801','Module 1','1801/102C','Pattern Drafting','Core',100,10,1,3),(123,'1801','Module 1','1801/103A','Workshop Organisation ','Core',100,10,1,3),(124,'1801','Module 1','1801/103B','General Information','Core',100,10,1,3),(125,'1801','Module 1','1801/104A','Textile Material Knowledge','Core',100,10,1,3),(126,'1801','Module 1','1801/104B','Fabric Colouration Theory','Core',100,10,1,3),(127,'1801','Module 1','1801/105A','Tie And Dye','Core',100,10,1,3),(128,'1801','Module 1','1801/105B','Fabric Printing','Core',100,10,1,3),(129,'1801','Module 2','1801/201','Communication Skills','Core',100,10,1,3),(130,'1801','Module 2','1801/202A','Garment Cutting Theory','Core',100,10,1,3),(131,'1801','Module 2','1801/202B','Marking Theory','Core',100,10,1,3),(132,'1801','Module 2','1801/202C','Pattern Drafting','Core',100,10,1,3),(133,'1801','Module 2','1801/203','Garment Making Practical For Ladies','Core',100,10,1,3),(134,'1801','Module 2','1801/204','Garment Making Practical For Men','Core',100,10,1,3),(135,'1801','Module 2','1801/205','Batik And Embroidery Practical','Core',100,10,1,3),(136,'1802','Module 1','1802/101A','Mathematics','Core',100,10,1,3),(137,'1802','Module 1','1802/101B','Entreprenuership Education','Core',100,10,1,3),(138,'1802','Module 1','1802/101C','Information and Communication Technology','Core',100,10,1,3),(139,'1802','Module 1','1802/102','Food Science And Nutrition Theory','Core',100,10,1,3),(140,'1802','Module 1','1802/103','Food and Beverage Production Theory','Core',100,10,1,3),(141,'1802','Module 1','1802/104','Food and Beverage Production Practical','Core',100,10,1,3),(142,'1802','Module 2','1802/201','Communication Skills','Core',100,10,1,3),(143,'1802','Module 2','1802/202A','Food And Beverage Control ','Core',100,10,1,3),(144,'1802','Module 2','1802/202B','Food And Beverage Catering Premises Theory','Core',100,10,1,3),(145,'1802','Module 2','1802/203','Food And Beverage Service And Sales Theory','Core',100,10,1,3),(146,'1802','Module 2','1802/204','Food And Beverage Service And Sales Practical','Core',100,10,1,3),(147,'1901','Module 1','1901/101','Computerized Document Processing I ','Core',100,10,1,3),(148,'1901','Module 1','1901/102','Shorthand I','Core',100,10,1,3),(149,'1901','Module 1','1901/103','Commerce  ','Core',100,10,1,3),(150,'1901','Module 1','1901/104','Information Communication Technology I  ','Core',100,10,1,3),(151,'1901','Module 1','1901/105','Communication Skills I ','Core',100,10,1,3),(152,'1901','Module 1','1901/106','Secretarial Duties ','Core',100,10,1,3),(153,'1901','Module 1','1901/107','Entrepreneurship Project ','Core',100,10,1,3),(154,'1901','Module 2','1901/201','Computerized Document Processing Ii','Core',100,10,1,3),(155,'1901','Module 2','1901/202','Shorthand Ii','Core',100,10,1,3),(156,'1901','Module 2','1901/203','Communication Skills Ii','Core',100,10,1,3),(157,'1901','Module 2','1901/204','Information Communication Technology','Core',100,10,1,3),(158,'1901','Module 2','1901/205','Economics','Core',100,10,1,3),(159,'1901','Module 2','1901/207','Course Specialization Project','Core',100,10,1,3),(160,'1902','Module 1','1902/101','Principles & Practice Of Selling  ','Core',100,10,1,3),(161,'1902','Module 1','1902/102','Principles & Practice Of Marketing','Core',100,10,1,3),(162,'1902','Module 1','1902/104','Information Communication Technology','Core',100,10,1,3),(163,'1902','Module 1','1902/105','Communication','Core',100,10,1,3),(164,'1902','Module 1','1902/107','Entrepreneurship Project','Core',100,10,1,3),(165,'1902','Module 2','1902/201','Consumer Behaviour','Core',100,10,1,3),(166,'1902','Module 2','1902/202','Marketing Communication  ','Core',100,10,1,3),(167,'1902','Module 2','1902/203','Bookkeeping & Accounting','Core',100,10,1,3),(168,'1902','Module 2','1902/204','Intorduction To Law','Core',100,10,1,3),(169,'1902','Module 2','1902/205','Economics','Core',100,10,1,3),(170,'1902','Module 2','1902/207','Course Specialization Project','Core',100,10,1,3),(171,'1903','Module 1','1903/101','Warehousing Operations And Stock Control','Core',100,10,1,3),(172,'1903','Module 1','1903/102','Business Calculations And Statistics','Core',100,10,1,3),(173,'1903','Module 1','1903/103','Commerce','Core',100,10,1,3),(174,'1903','Module 1','1903/104','Information Communication Technology Practical','Core',100,10,1,3),(175,'1903','Module 1','1903/105','Communication Skills','Core',100,10,1,3),(176,'1903','Module 1','1903/106','Financial Accounting','Core',100,10,1,3),(177,'1903','Module 1','1903/107','Entrepreneurship Business Plan','Core',100,10,1,3),(178,'1903','Module 2','1903/201','Office Organization','Core',100,10,1,3),(179,'1903','Module 2','1903/202','Supply Chain Management And Purchasing Principles','Core',100,10,1,3),(180,'1903','Module 2','1903/203','Business Finance','Core',100,10,1,3),(181,'1903','Module 2','1903/204','Business Law','Core',100,10,1,3),(182,'1903','Module 2','1903/205','Economics','Core',100,10,1,3),(183,'1903','Module 2','1903/207','Course Specialization Project','Core',100,10,1,3),(184,'1904','Module 1','1904/101A','Ict','Core',100,10,1,3),(185,'1904','Module 1','1904/101B','Mathematics','Core',100,10,1,3),(186,'1904','Module 1','1904/101C','Entreprenuership','Core',100,10,1,3),(187,'1904','Module 1','1904/102','Lab & Workshop Practice','Core',100,10,1,3),(188,'1904','Module 1','1904/103','Physics Techniques','Core',100,10,1,3),(189,'1904','Module 1','1904/104','Chemistry Techniques','Core',100,10,1,3),(190,'1904','Module 1','1904/105','Biology Techniques','Core',100,10,1,3),(191,'1904','Module 1','1904/106','Lab Technology Practical','Core',100,10,1,3),(192,'1904','Module 2','1904/201','Communication Skills','Core',100,10,1,3),(193,'1904','Module 2','1904/202','Lab & Workshop Practice','Core',100,10,1,3),(194,'1904','Module 2','1904/203','Physics Techniques','Core',100,10,1,3),(195,'1904','Module 2','1904/204','Chemistry Techniques','Core',100,10,1,3),(196,'1904','Module 2','1904/205','Biology Techniques','Core',100,10,1,3),(197,'1904','Module 2','1904/206','Lab Technology Practical','Core',100,10,1,3),(198,'1906','Module 1','1906/101','Foundamentals Of Management And Environment','Core',100,10,1,3),(199,'1906','Module 1','1906/102','Business Calculations And Statistics','Core',100,10,1,3),(200,'1906','Module 1','1906/103','Commerce','Core',100,10,1,3),(201,'1906','Module 1','1906/104','Information Communication Technology - Theory  ','Core',100,10,1,3),(202,'1906','Module 1','1906/105','Communication Skills','Core',100,10,1,3),(203,'1906','Module 1','1906/106','Financial Accounting','Core',100,10,1,3),(204,'1906','Module 1','1906/107','Entrepreneurship ? Business Plan','Core',100,10,1,3),(205,'1906','Module 2','1906/201','Office Organization','Core',100,10,1,3),(206,'1906','Module 2','1906/202','Human And Public Relations','Core',100,10,1,3),(207,'1906','Module 2','1906/203','Business Finance  ','Core',100,10,1,3),(208,'1906','Module 2','1906/204','Business Law  ','Core',100,10,1,3),(209,'1906','Module 2','1906/205','Economics  ','Core',100,10,1,3),(210,'1906','Module 2','1906/206','Sales And Marketing','Core',100,10,1,3),(211,'1906','Module 2','1906/207','Course Specialization Project','Core',100,10,1,3),(212,'1908','Module 1','1908/101','Elements Of Human Resource Management  ','Core',100,10,1,3),(213,'1908','Module 1','1908/102','Office Administration & Management','Core',100,10,1,3),(214,'1908','Module 1','1908/103','Commerce','Core',100,10,1,3),(215,'1908','Module 1','1908/104','Information Communication Technology','Core',100,10,1,3),(216,'1908','Module 1','1908/105','Communication','Core',100,10,1,3),(217,'1908','Module 1','1908/107','Entrepreneurship Project','Core',100,10,1,3),(218,'1908','Module 2','1908/201','Practice Of Human Resource Management','Core',100,10,1,3),(219,'1908','Module 2','1908/202','Elements Of Labour Law & Industrial Relations  ','Core',100,10,1,3),(220,'1908','Module 2','1908/203','Bookkeeping & Accounts','Core',100,10,1,3),(221,'1908','Module 2','1908/207','Course Specialization Project','Core',100,10,1,3),(222,'1920','Module 1','1920/101','Ict','Core',100,10,1,3),(223,'1920','Module 1','1920/102','Computer Applications 1','Core',100,10,1,3),(224,'1920','Module 1','1920/103','Basic Electronics','Core',100,10,1,3),(225,'1920','Module 1','1920/104','Mathematics','Core',100,10,1,3),(226,'1920','Module 1','1920/105','Communication Skills','Common',100,10,1,3),(227,'1920','Module 1','1920/106','Operating Systems','Core',100,10,1,3),(228,'1920','Module 1','1920/108','Entreprenuership','Common',100,10,1,3),(229,'1920','Module 2','1920/201','Support And Maintenance','Core',100,10,1,3),(230,'1920','Module 2','1920/202','Computer Applications 2','Core',100,10,1,3),(231,'1920','Module 2','1920/203','Structured Programming','Core',100,10,1,3),(232,'1920','Module 2','1920/208','Project','Core',100,10,1,3),(233,'2306','Module 2','2306/201A','Mathematics','Core',100,10,1,3),(234,'2306','Module 2','2306/201B','Survey 2','Core',100,10,1,3),(235,'2306','Module 2','2306/202A','Concrete Technology 2','Core',100,10,1,3),(236,'2306','Module 2','2306/202B','Structures','Core',100,10,1,3),(237,'2306','Module 2','2306/203A','Work Shop Technology','Core',100,10,1,3),(238,'2306','Module 2','2306/203B','Construction Management','Core',100,10,1,3),(239,'2306','Module 2','2306/204A','Estimating And Costing','Core',100,10,1,3),(240,'2306','Module 2','2306/204B','Measurements','Core',100,10,1,3),(241,'2306','Module 2','2306/205A','Cad','Core',100,10,1,3),(242,'2306','Module 2','2306/205B','G.B.C.','Core',100,10,1,3),(243,'2306','Module 2','2306/205C','Drawing','Core',100,10,1,3),(244,'2306','Module 2','2306/205D','Economics','Core',100,10,1,3),(245,'2306','Module 2','2306/205E','Design','Core',100,10,1,3),(246,'2306','Module 2','2306/205F','Financial Accounting','Core',100,10,1,3),(247,'2306','Module 3','2306/301A','B. Econ','Core',100,10,1,3),(248,'2306','Module 3','2306/301B','Mathematics','Core',100,10,1,3),(249,'2306','Module 3','2306/301C','Survey ','Core',100,10,1,3),(250,'2306','Module 3','2306/302A','Structures ','Core',100,10,1,3),(251,'2306','Module 3','2306/302B','Law','Core',100,10,1,3),(252,'2306','Module 3','2306/303','G.B.C.3','Core',100,10,1,3),(253,'2306','Module 3','2306/304A','Measurements','Core',100,10,1,3),(254,'2306','Module 3','2306/304B','Construction Management','Core',100,10,1,3),(255,'2306','Module 3','2306/304C','Estimating And Costing 2','Core',100,10,1,3),(256,'2306','Module 3','2306/305A','Transport','Core',100,10,1,3),(257,'2306','Module 3','2306/305B','Design','Core',100,10,1,3),(258,'2405','Module 1','2405/101A','Crop Production','Core',100,10,1,3),(259,'2405','Module 1','2405/101B','Soil Sciences','Core',100,10,1,3),(260,'2405','Module 1','2405/102','Animal Production','Core',100,10,1,3),(261,'2405','Module 1','2405/103A','Agricultural Economics','Core',100,10,1,3),(262,'2405','Module 1','2405/103B','Extension','Core',100,10,1,3),(263,'2405','Module 1','2405/104','Agriculture Engineering','Core',100,10,1,3),(264,'2405','Module 2','2405/201A','Crop Production','Core',100,10,1,3),(265,'2405','Module 2','2405/201B','Soil Sciences','Core',100,10,1,3),(266,'2405','Module 2','2405/202','Animal Production','Core',100,10,1,3),(267,'2405','Module 2','2405/203A','Agricultural Economics','Core',100,10,1,3),(268,'2405','Module 2','2405/203B','Extension','Core',100,10,1,3),(269,'2405','Module 2','2405/203C','Home Economics','Core',100,10,1,3),(270,'2405','Module 2','2405/204','Agriculture Engineering','Core',100,10,1,3),(271,'2405','Module 3','2405/301','Crop Production','Core',100,10,1,3),(272,'2405','Module 3','2405/302','Animal Production','Core',100,10,1,3),(273,'2405','Module 3','2405/303A','Extension','Core',100,10,1,3),(274,'2405','Module 3','2405/303B','Agricultural Economics','Core',100,10,1,3),(275,'2405','Module 3','2405/304A','Agriculture Engineering','Core',100,10,1,3),(276,'2405','Module 3','2405/304B','Environmental Management','Core',100,10,1,3),(277,'2405','Module 3','2405/307','Project','Core',100,10,1,3),(278,'2503','Module 1','2503/101','Entrepreneurship ','Core',100,10,1,3),(279,'2503','Module 1','2503/102A','Mechanical Science','Core',100,10,1,3),(280,'2503','Module 1','2503/102B','Electrical And Electronics Principles','Core',100,10,1,3),(281,'2503','Module 1','2503/103','Engineering Mathematics I ','Core',100,10,1,3),(282,'2503','Module 1','2503/104','Technical Drawing I ','Core',100,10,1,3),(283,'2503','Module 1','2503/105','Vehicle Technology','Core',100,10,1,3),(284,'2503','Module 1','2503/106A','Materials Technology And   Metallurgy ','Core',100,10,1,3),(285,'2503','Module 1','2503/106B','Workshop Technology','Core',100,10,1,3),(286,'2503','Module 1','2503/110','Communication Skills ','Core',100,10,1,3),(287,'2503','Module 1','2503/111','Information Communication Technology ','Core',100,10,1,3),(288,'2503','Module 1','2503/112','Entrepreneurship ','Core',100,10,1,3),(289,'2503','Module 1','2503/113','Life Skills ','Core',100,10,1,3),(290,'2503','Module 2','2503/201','Industrial Organisation And Management ','Core',100,10,1,3),(291,'2503','Module 2','2503/202A','Strength Of Materials ','Core',100,10,1,3),(292,'2503','Module 2','2503/202B','Mechanics Of Machines ','Core',100,10,1,3),(293,'2503','Module 2','2503/203','Engineering Mathematics Ii ','Core',100,10,1,3),(294,'2503','Module 2','2503/204','Technical Drawing Ii','Core',100,10,1,3),(295,'2503','Module 2','2503/205','Vehicles Bodywork','Core',100,10,1,3),(296,'2503','Module 2','2503/210','Business Plan (Not Tested In Knec)','Core',100,10,1,3),(297,'2503','Module 2','2503/211','Engine Technology (Not Tested In Knec)','Core',100,10,1,3),(298,'2503','Module 3','2503/301','Computer Aided Design','Core',100,10,1,3),(299,'2503','Module 3','2503/302','Control Systems And Instrumentation','Core',100,10,1,3),(300,'2503','Module 3','2503/303','Engineering Mathematics Iii','Core',100,10,1,3),(301,'2503','Module 3','2503/304A','Fluid Mechanics','Core',100,10,1,3),(302,'2503','Module 3','2503/304B','Thermodynamics','Core',100,10,1,3),(303,'2503','Module 3','2503/305','Auto Electrics And Electronics','Core',100,10,1,3),(304,'2503','Module 3','2503/311','Trade Project (Not Tested In Knec)','Core',100,10,1,3),(305,'2601','Module 1','2601/101A','Ict','Core',100,10,1,3),(306,'2601','Module 1','2601/101B','Communication Skills','Core',100,10,1,3),(307,'2601','Module 1','2601/102','Physical Science ','Core',100,10,1,3),(308,'2601','Module 1','2601/103','Maths','Core',100,10,1,3),(309,'2601','Module 1','2601/104A','Technical Drawing','Core',100,10,1,3),(310,'2601','Module 1','2601/104B','Material Process','Core',100,10,1,3),(311,'2601','Module 1','2601/105','Eit','Core',100,10,1,3),(312,'2601','Module 1','2601/105A','Electical Instalation','Core',100,10,1,3),(313,'2601','Module 1','2601/105B','Solar','Core',100,10,1,3),(314,'2601','Module 1','2601/106A','Emfd','Core',100,10,1,3),(315,'2601','Module 1','2601/106B','Analogue Electronics','Core',100,10,1,3),(316,'2601','Module 2','2601/201A','Control','Core',100,10,1,3),(317,'2601','Module 2','2601/201B','Plc','Core',100,10,1,3),(318,'2601','Module 2','2601/202A','Digital Electronics','Core',100,10,1,3),(319,'2601','Module 2','2601/202B','Analogue Electronics','Core',100,10,1,3),(320,'2601','Module 2','2601/203','Mathematics','Core',100,10,1,3),(321,'2601','Module 2','2601/204A','Technical Drawing','Core',100,10,1,3),(322,'2601','Module 2','2601/204B','Circuit Analysis','Core',100,10,1,3),(323,'2601','Module 2','2601/205A','Epgt & T','Core',100,10,1,3),(324,'2601','Module 2','2601/205B','Bsp','Core',100,10,1,3),(325,'2601','Module 3','2601/301','I.O.M & Engineering Conracts','Core',100,10,1,3),(326,'2601','Module 3','2601/302','Microcontroller / Microprocessor','Core',100,10,1,3),(327,'2601','Module 3','2601/304A','Power Electronics','Core',100,10,1,3),(328,'2601','Module 3','2601/304B','Utl','Core',100,10,1,3),(329,'2601','Module 3','2601/305','Electrical Power Systems & Emf','Core',100,10,1,3),(330,'2601','Module 3','2601/306','Project','Core',100,10,1,3),(331,'2602','Module 2','2602/201A','Control','Core',100,10,1,3),(332,'2602','Module 2','2602/201B','Plc','Core',100,10,1,3),(333,'2602','Module 2','2602/202A','Digital Electronics','Core',100,10,1,3),(334,'2602','Module 2','2602/202B','Analogue Electronics','Core',100,10,1,3),(335,'2602','Module 2','2602/203','Mathematics','Core',100,10,1,3),(336,'2602','Module 2','2602/204A','Engineering Drawing','Core',100,10,1,3),(337,'2602','Module 2','2602/204B','Circuit Analysis','Core',100,10,1,3),(338,'2602','Module 2','2602/205A','Telecom Systems','Core',100,10,1,3),(339,'2602','Module 2','2602/205B','Industrial Measurements','Core',100,10,1,3),(340,'2602','Module 3','2602/301','I.O.M & Estimate Tendering','Core',100,10,1,3),(341,'2602','Module 3','2602/302','Microcontroller / Microprocessor','Core',100,10,1,3),(342,'2602','Module 3','2602/303','Mathematics 3','Core',100,10,1,3),(343,'2602','Module 3','2602/304A','Communication Systems','Core',100,10,1,3),(344,'2602','Module 3','2602/304B','Networking & Electromagnetic Fields','Core',100,10,1,3),(345,'2602','Module 3','2602/305','Electrical Power Systems & Emf','Core',100,10,1,3),(346,'2602','Module 3','2602/306','Project','Core',100,10,1,3),(347,'2705','Module 1','2705/101A','Communication Skills','Core',100,10,1,3),(348,'2705','Module 1','2705/101B','Life Skills','Core',100,10,1,3),(349,'2705','Module 1','2705/101C','Ict','Core',100,10,1,3),(350,'2705','Module 1','2705/101D','Entreprenuership','Core',100,10,1,3),(351,'2705','Module 1','2705/102A','Maths','Core',100,10,1,3),(352,'2705','Module 1','2705/102B','Physical Science','Core',100,10,1,3),(353,'2705','Module 1','2705/103A','Construction Materials','Core',100,10,1,3),(354,'2705','Module 1','2705/103B','Geo Technology 1','Core',100,10,1,3),(355,'2705','Module 1','2705/103C','Concrete Technology 1','Core',100,10,1,3),(356,'2705','Module 1','2705/103D','Structures 1','Core',100,10,1,3),(357,'2705','Module 1','2705/104A','Mechanichal (W/Tech)','Core',100,10,1,3),(358,'2705','Module 1','2705/104B','Surveying 1','Core',100,10,1,3),(359,'2705','Module 1','2705/105A','Technical Drawing','Core',100,10,1,3),(360,'2705','Module 1','2705/105B','Plant','Core',100,10,1,3),(361,'2705','Module 1','2705/105C','G..B.C 1','Core',100,10,1,3),(362,'2705','Module 2','2705/201A','Mathematics 2','Core',100,10,1,3),(363,'2705','Module 2','2705/201B','Surveying 2','Core',100,10,1,3),(364,'2705','Module 2','2705/202A','Geo Technology 2','Core',100,10,1,3),(365,'2705','Module 2','2705/202B','Concrete Technology 2','Core',100,10,1,3),(366,'2705','Module 2','2705/202C','Structures 2','Core',100,10,1,3),(367,'2705','Module 2','2705/203A','W/Tech (Electical)','Core',100,10,1,3),(368,'2705','Module 2','2705/203B','Construction Management','Core',100,10,1,3),(369,'2705','Module 2','2705/204A','Measurements','Core',100,10,1,3),(370,'2705','Module 2','2705/204B','Estimating And Costing','Core',100,10,1,3),(371,'2705','Module 2','2705/205A','G.B.C. 2','Core',100,10,1,3),(372,'2705','Module 2','2705/205B','Building Drawing & Cad1','Core',100,10,1,3),(373,'2705','Module 3','2705/301A','Mathematics 3','Core',100,10,1,3),(374,'2705','Module 3','2705/301B','Surveying 3','Core',100,10,1,3),(375,'2705','Module 3','2705/302','Structures 3','Core',100,10,1,3),(376,'2705','Module 3','2705/303A','G.B.C. 3','Core',100,10,1,3),(377,'2705','Module 3','2705/303B','Building Services','Core',100,10,1,3),(378,'2705','Module 3','2705/303C','Building Drawing  & Cad2','Core',100,10,1,3),(379,'2705','Module 3','2705/304A','Construction Management 2','Core',100,10,1,3),(380,'2705','Module 3','2705/304B','Estimating And Costing 2','Core',100,10,1,3),(381,'2707','Module 2','2707/201A','Mathematics 2','Core',100,10,1,3),(382,'2707','Module 2','2707/201B','Survey','Core',100,10,1,3),(383,'2707','Module 2','2707/202A','Structures','Core',100,10,1,3),(384,'2707','Module 2','2707/202B','Concrete Technology','Core',100,10,1,3),(385,'2707','Module 2','2707/202C','Geo Technology','Core',100,10,1,3),(386,'2707','Module 2','2707/203A','W/Tech ','Core',100,10,1,3),(387,'2707','Module 2','2707/203B','Construction Management ','Core',100,10,1,3),(388,'2707','Module 2','2707/204A','Measurements','Core',100,10,1,3),(389,'2707','Module 2','2707/204B','Estimating & Costing','Core',100,10,1,3),(390,'2707','Module 2','2707/205A','Cad','Core',100,10,1,3),(391,'2707','Module 2','2707/205B','G.B.C','Core',100,10,1,3),(392,'2707','Module 2','2707/205C','Design','Core',100,10,1,3),(393,'2707','Module 2','2707/205D','Transport','Core',100,10,1,3),(394,'2707','Module 2','2707/205E','W/ Supply','Core',100,10,1,3),(395,'2710','Module 2','2710/201A','Mathematics','Core',100,10,1,3),(396,'2710','Module 2','2710/201B','Survey','Core',100,10,1,3),(397,'2710','Module 2','2710/202A','Structures ','Core',100,10,1,3),(398,'2710','Module 2','2710/202B','Concrete Technology','Core',100,10,1,3),(399,'2710','Module 2','2710/203A','Geo Technology','Core',100,10,1,3),(400,'2710','Module 2','2710/203B','Work Shop Technology','Core',100,10,1,3),(401,'2710','Module 2','2710/203C','Construction Management','Core',100,10,1,3),(402,'2710','Module 2','2710/204A','History Of Architecture','Core',100,10,1,3),(403,'2710','Module 2','2710/204B','Measurements','Core',100,10,1,3),(404,'2710','Module 2','2710/204C','Estimating And Costing','Core',100,10,1,3),(405,'2710','Module 2','2710/205A','G.B.C.','Core',100,10,1,3),(406,'2710','Module 2','2710/205B','D/Tech/Landscape','Core',100,10,1,3),(407,'2710','Module 2','2710/205C','Cad','Core',100,10,1,3),(408,'2802','Module 1','2802/101A','Ict','Core',100,10,1,3),(409,'2802','Module 1','2802/101B','Communication Skills','Core',100,10,1,3),(410,'2802','Module 1','2802/101C','Entreprenuership','Core',100,10,1,3),(411,'2802','Module 1','2802/102A','Catering Premises','Core',100,10,1,3),(412,'2802','Module 1','2802/102B','Mathematics','Core',100,10,1,3),(413,'2802','Module 1','2802/103','Food A& Beverage Production Theory','Core',100,10,1,3),(414,'2802','Module 1','2802/104','Food And Beverage Service Theory','Core',100,10,1,3),(415,'2802','Module 1','2802/105','Food And Beverage Production Practical','Core',100,10,1,3),(416,'2802','Module 1','2802/106','Food And Beverage Service Practical','Core',100,10,1,3),(417,'2802','Module 2','2802/201A','Hospitality Accounting & Law Theory','Core',100,10,1,3),(418,'2802','Module 2','2802/201B','Hospitality  Law Theory','Core',100,10,1,3),(419,'2802','Module 2','2802/202','Nutrition Diet Therapy & Home Nursing Theory','Core',100,10,1,3),(420,'2802','Module 2','2802/202A','Food Production Management Theory','Core',100,10,1,3),(421,'2802','Module 2','2802/202B','Food Production Management Practice','Core',100,10,1,3),(422,'2802','Module 2','2802/203','Food And Beverage Control Theory','Core',100,10,1,3),(423,'2802','Module 3','2802/301','Human Relations Theory','Core',100,10,1,3),(424,'2802','Module 3','2802/302','Sales And Marketing Theory','Core',100,10,1,3),(425,'2802','Module 3','2802/303','Principles And Practice Of Management','Core',100,10,1,3),(426,'2802','Module 3','2802/304','Food And Beverage Sales & Service Mgmt','Core',100,10,1,3),(427,'2803','Module 1','2803/101A','Ict','Core',100,10,1,3),(428,'2803','Module 1','2803/101B','Entreprenuership','Core',100,10,1,3),(429,'2803','Module 1','2803/101C','Communication Skills','Core',100,10,1,3),(430,'2803','Module 1','2803/102A','Textile Science','Core',100,10,1,3),(431,'2803','Module 1','2803/102B','Cloting Construction 1 Theory','Core',100,10,1,3),(432,'2803','Module 1','2803/103A','Art And Design','Core',100,10,1,3),(433,'2803','Module 1','2803/103B','Fashion Design & Sketching','Core',100,10,1,3),(434,'2803','Module 1','2803/103C','Cutting Technology 1 Theory','Core',100,10,1,3),(435,'2803','Module 1','2803/104','Pattern Construction 1 Practical','Core',100,10,1,3),(436,'2803','Module 1','2803/105','Clothing Construction 1 Practical','Core',100,10,1,3),(437,'2803','Module 2','2803/201A','Industrial Organisation And Management 1','Core',100,10,1,3),(438,'2803','Module 2','2803/201B','Quality Control 1','Core',100,10,1,3),(439,'2803','Module 2','2803/202A','Textile Science 2','Core',100,10,1,3),(440,'2803','Module 2','2803/202B','Clothing Construction 2 Theory','Core',100,10,1,3),(441,'2803','Module 2','2803/203A','Fashion Design & Sketching 2','Core',100,10,1,3),(442,'2803','Module 2','2803/203B','Cutting Technology 2 Theory','Core',100,10,1,3),(443,'2803','Module 2','2803/204','Pattern Construction 2 Practical','Core',100,10,1,3),(444,'2803','Module 2','2803/205','Clothing Construction 2 Practical','Core',100,10,1,3),(445,'2803','Module 3','2803/301A','Industrial Organisation And Management 2','Core',100,10,1,3),(446,'2803','Module 3','2803/301B','Quality Control 2','Core',100,10,1,3),(447,'2803','Module 3','2803/302','Clothing Construction 3 Theory','Core',100,10,1,3),(448,'2803','Module 3','2803/303','Fashion Marketing 1','Core',100,10,1,3),(449,'2803','Module 3','2803/304','Pattern Construction 3 And Grading Practical','Core',100,10,1,3),(450,'2803','Module 3','2803/305','Clothing Construction 3 Practica','Core',100,10,1,3),(451,'2901','Module 1','2901/102','Shorthand (60 Wpm)  ','Core',100,10,1,3),(452,'2901','Module 1','2901/104','Economics','Core',100,10,1,3),(453,'2901','Module 1','2901/106','Computerized Document Processing 1  ','Core',100,10,1,3),(454,'2901','Module 1','2901/107','Secreterial Duties','Core',100,10,1,3),(455,'2901','Module 1','2901/108','Entrepreneurship - Business Plan  ','Core',100,10,1,3),(456,'2901','Module 1','2901/109','Information Communication Technology 1','Core',100,10,1,3),(457,'2901','Module 1','2901/110','Communication 1','Core',100,10,1,3),(458,'2901','Module 2','2901/201','Computerized Document Processing Ii','Core',100,10,1,3),(459,'2901','Module 2','2901/202','Shorthand Ii','Core',100,10,1,3),(460,'2901','Module 2','2901/203','Accounting','Core',100,10,1,3),(461,'2901','Module 2','2901/204','Communication Ii','Core',100,10,1,3),(462,'2901','Module 2','2901/205','Information Communication Technology Ii  ','Core',100,10,1,3),(463,'2901','Module 2','2901/206','Commercial & Administrative Law','Core',100,10,1,3),(464,'2901','Module 3','2901/301','Computerized Document Processing Iii','Core',100,10,1,3),(465,'2901','Module 3','2901/302','Shorthand Iii','Core',100,10,1,3),(466,'2901','Module 3','2901/303','Office Administration & Management  ','Core',100,10,1,3),(467,'2901','Module 3','2901/304','Information Communication Technology Iii  ','Core',100,10,1,3),(468,'2901','Module 3','2901/305','Statistics','Core',100,10,1,3),(469,'2901','Module 3','2901/308','Course Specialization Project','Core',100,10,1,3),(470,'2902','Module 1','2902/101','Principles And Practice Of Selling','Core',100,10,1,3),(471,'2902','Module 1','2902/102','Principles And Practice Of Marketing','Core',100,10,1,3),(472,'2902','Module 1','2902/103','Information Communication Technology  ','Core',100,10,1,3),(473,'2902','Module 1','2902/104','Communication','Core',100,10,1,3),(474,'2902','Module 1','2902/105','Economics  ','Core',100,10,1,3),(475,'2902','Module 1','2902/108','Project','Core',100,10,1,3),(476,'2902','Module 2','2902/201','Sales Management','Core',100,10,1,3),(477,'2902','Module 2','2902/202','Marketing Management','Core',100,10,1,3),(478,'2902','Module 2','2902/203','Legal Aspects In Sales & Marketing','Core',100,10,1,3),(479,'2902','Module 2','2902/204','Quantitative Methods','Core',100,10,1,3),(480,'2902','Module 2','2902/205','Public Relations  ','Core',100,10,1,3),(481,'2902','Module 3','2902/301','International Marketing','Core',100,10,1,3),(482,'2902','Module 3','2902/302','Marketing Planning','Core',100,10,1,3),(483,'2902','Module 3','2902/303','Principles And Practice Of Management','Core',100,10,1,3),(484,'2902','Module 3','2902/304','Financial Aspects Of Marketing','Core',100,10,1,3),(485,'2902','Module 3','2902/305','Strategic Planning In Sales And Marketing  ','Core',100,10,1,3),(486,'2902','Module 3','2902/306','Marketing Research','Core',100,10,1,3),(487,'2902','Module 3','2902/308','Project','Core',100,10,1,3),(488,'2903','Module 1','2903/101','Supply Chain Management And Purchasing Principles','Core',100,10,1,3),(489,'2903','Module 1','2903/102','Financial Accounting','Core',100,10,1,3),(490,'2903','Module 1','2903/103','Information Communication Technology Paper','Core',100,10,1,3),(491,'2903','Module 1','2903/104','Communication Skills','Core',100,10,1,3),(492,'2903','Module 1','2903/105','Economics','Core',100,10,1,3),(493,'2903','Module 1','2903/106','Business Law','Core',100,10,1,3),(494,'2903','Module 1','2903/107','Warehousing Operations And Stock Control  ','Core',100,10,1,3),(495,'2903','Module 1','2903/108','Entrepreneurship ? Business Plan','Core',100,10,1,3),(496,'2903','Module 2','2903/201','Purchasing Management','Core',100,10,1,3),(497,'2903','Module 2','2903/202','Public Procurement And Finance','Core',100,10,1,3),(498,'2903','Module 2','2903/203','Supply Management','Core',100,10,1,3),(499,'2903','Module 2','2903/204','Quantitative Methods','Core',100,10,1,3),(500,'2903','Module 2','2903/205','Principles And Practice Of Marketing','Core',100,10,1,3),(501,'2903','Module 2','2903/206','Cost Accounting','Core',100,10,1,3),(502,'2903','Module 3','2903/301','Purchasing And Supply Strategy','Core',100,10,1,3),(503,'2903','Module 3','2903/302','Operations Management  ','Core',100,10,1,3),(504,'2903','Module 3','2903/303','Principles And Practice Of Management  ','Core',100,10,1,3),(505,'2903','Module 3','2903/304','International Purchasing','Core',100,10,1,3),(506,'2903','Module 3','2903/305','Management Accounting','Core',100,10,1,3),(507,'2903','Module 3','2903/306','Project And Contract Management  ','Core',100,10,1,3),(508,'2903','Module 3','2903/307','Course Specialization Project','Core',100,10,1,3),(509,'2906','Module 1','2906/102','Financial Accounting','Core',100,10,1,3),(510,'2906','Module 1','2906/103','Information Communication Technology Paper','Core',100,10,1,3),(511,'2906','Module 1','2906/104','Communication Skills','Core',100,10,1,3),(512,'2906','Module 1','2906/105','Economics','Core',100,10,1,3),(513,'2906','Module 1','2906/106','Business Law','Core',100,10,1,3),(514,'2906','Module 1','2906/108','Entrepreneurship - Business Plan','Core',100,10,1,3),(515,'2906','Module 2','2906/201','Office Administration And Management','Core',100,10,1,3),(516,'2906','Module 2','2906/202','Marketing Management','Core',100,10,1,3),(517,'2906','Module 2','2906/203','Suppy And Transport Management','Core',100,10,1,3),(518,'2906','Module 2','2906/204','Quantitative Techniques  ','Core',100,10,1,3),(519,'2906','Module 2','2906/205','Commercial And Administrative Law','Core',100,10,1,3),(520,'2906','Module 2','2906/206','Cost Accounting','Core',100,10,1,3),(521,'2906','Module 3','2906/301','Organization Theory And Behaviour','Core',100,10,1,3),(522,'2906','Module 3','2906/302','Labour And Industrial Relations  ','Core',100,10,1,3),(523,'2906','Module 3','2906/303','Principles And Practice Of Management  ','Core',100,10,1,3),(524,'2906','Module 3','2906/304','Managerial Accounting','Core',100,10,1,3),(525,'2906','Module 3','2906/305','Financial Management','Core',100,10,1,3),(526,'2906','Module 3','2906/306','Course Specialization Project','Core',100,10,1,3),(527,'2908','Module 1','2908/101','Foundation Of Human Resource Management','Core',100,10,1,3),(528,'2908','Module 1','2908/102','Office Administration And Management','Core',100,10,1,3),(529,'2908','Module 1','2908/103','Information Communication Technology','Core',100,10,1,3),(530,'2908','Module 1','2908/104','Communication Skills','Core',100,10,1,3),(531,'2908','Module 1','2908/105','Entrepreneurship - Business Plan','Core',100,10,1,3),(532,'2908','Module 2','2908/201','Theory & Practice Of Human Resource Management','Core',100,10,1,3),(533,'2908','Module 2','2908/202','Labour & Industrial Law','Core',100,10,1,3),(534,'2908','Module 2','2908/203','Quantitative Methods','Core',100,10,1,3),(535,'2908','Module 2','2908/204','Public Relations','Core',100,10,1,3),(536,'2920','Module 2','2920/201','Systems Analysis And Design','Core',100,10,1,3),(537,'2920','Module 2','2920/202A','Gis And Ai','Core',100,10,1,3),(538,'2920','Module 2','2920/202B','Quick Books','Core',100,10,1,3),(539,'2920','Module 2','2920/202C','Cad','Core',100,10,1,3),(540,'2920','Module 2','2920/202D','Financial Accounting','Core',100,10,1,3),(541,'2920','Module 2','2920/203','Object Oriented Programming','Core',100,10,1,3),(542,'2920','Module 2','2920/204','Quantitative Methods','Core',100,10,1,3),(543,'2920','Module 2','2920/205','Visual Basic','Core',100,10,1,3),(544,'2920','Module 2','2920/206','Database Design And Development','Core',100,10,1,3),(545,'2920','Module 3','2920/301','Data Communications','Core',100,10,1,3),(546,'2920','Module 3','2920/302','Management Information Systems','Core',100,10,1,3),(547,'2920','Module 3','2920/303','Practice And Principles Of Mgmt','Core',100,10,1,3),(548,'2920','Module 3','2920/304','Internet Based Programming','Core',100,10,1,3),(549,'2920','Module 3','2920/308','Project','Core',100,10,1,3),(550,'AEO','Level 4','AGR/CU/EXT/BC/01/4/A','Communication Skills','Basic',20,2,1,3),(551,'AEO','Level 6','AGR/CU/EXT/BC/01/6/A','Communication skills','Basic',40,4,1,6),(552,'AEO','Level 4','AGR/CU/EXT/BC/02/4/A','Numeracy Skills','Basic',30,3,1,3),(553,'AEO','Level 6','AGR/CU/EXT/BC/02/6/A','Occupational safety and health practices','Basic',50,5,1,6),(554,'AEO','Level 4','AGR/CU/EXT/BC/03/4/A','Digital Literacy','Basic',30,3,1,3),(555,'AEO','Level 6','AGR/CU/EXT/BC/03/6/A','Numeracy skills','Basic',70,7,1,6),(556,'AEO','Level 4','AGR/CU/EXT/BC/04/4/A','Entrepreneurial Skills','Basic',60,6,1,3),(557,'AEO','Level 6','AGR/CU/EXT/BC/04/6/A','Digital literacy','Basic',80,8,1,6),(558,'AEO','Level 4','AGR/CU/EXT/BC/05/4/A','Employability Skills','Basic',30,3,1,3),(559,'AEO','Level 6','AGR/CU/EXT/BC/05/6/A','Entrepreneurial skills','Basic',40,4,1,6),(560,'AEO','Level 4','AGR/CU/EXT/BC/06/4/A','Environmental Literacy','Basic',20,2,1,3),(561,'AEO','Level 6','AGR/CU/EXT/BC/06/6/A','Employability skills','Basic',60,6,1,6),(562,'AEO','Level 4','AGR/CU/EXT/BC/07/4/A','Occupational Safety and Health Practices','Basic',20,2,1,3),(563,'AEO','Level 6','AGR/CU/EXT/BC/07/6/A','Environmental literacy','Basic',40,4,1,6),(564,'AEO','Level 6','AGR/CU/EXT/CC/01/6/A','Agricultural extension and rural sociology','Common',60,6,1,6),(565,'AEO','Level 4','AGR/CU/EXT/CR/01/4/A','Establishing Agricultural Crop','Core',120,12,1,3),(566,'AEO','Level 6','AGR/CU/EXT/CR/01/6/A','Conventional and non-conventional livestock production','Core',85,8.5,1,6),(567,'AEO','Level 4','AGR/CU/EXT/CR/02/4/A','Crop Protection','Core',80,8,1,3),(568,'AEO','Level 6','AGR/CU/EXT/CR/02/6/A','Soil and water resources management','Core',95,9.5,1,6),(569,'AEO','Level 4','AGR/CU/EXT/CR/03/4/A','Crops Harvesting','Core',50,5,1,3),(570,'AEO','Level 6','AGR/CU/EXT/CR/03/6/A','Livestock feeds formulation','Core',90,9,1,6),(571,'AEO','Level 4','AGR/CU/EXT/CR/04/4/A','Livestock Health Maintenance','Core',200,20,1,3),(572,'AEO','Level 6','AGR/CU/EXT/CR/04/6/A','Farm products processing','Core',75,7.5,1,6),(573,'AEO','Level 4','AGR/CU/EXT/CR/05/4/A','Livestock Feeding','Core',80,8,1,3),(574,'AEO','Level 6','AGR/CU/EXT/CR/05/6/A','Crop Protection','Core',110,11,1,6),(575,'AEO','Level 4','AGR/CU/EXT/CR/06/4/A','Livestock Breeding','Core',60,6,1,3),(576,'AEO','Level 6','AGR/CU/EXT/CR/06/6/A','Horticultural crop production','Core',100,10,1,6),(577,'AEO','Level 4','AGR/CU/EXT/CR/07/4/A','Farm Records Keeping','Core',40,4,1,3),(578,'AEO','Level 6','AGR/CU/EXT/CR/07/6/A','Manage farm','Core',75,7.5,1,6),(579,'AEO','Level 4','AGR/CU/EXT/CR/08/4/A','Industrial Attachment','Attachment',300,30,3,3),(580,'AEO','Level 6','AGR/CU/EXT/CR/08/6/A','Industrial Attachment','Attachment',480,48,6,6),(581,'SARD','Level 5','AGR/CU/SARD/CC/01/5/A','Science for SARD','Common',40,4,1,1),(582,'SARD','Level 5','AGR/CU/SARD/CC/02/5/A','Principles of SARD ','Common',120,12,1,1),(583,'SARD','Level 5','AGR/CU/SARD/CC/03/5/A','Principles of Agricultural Engineering ','Common',120,12,1,1),(584,'SARD','Level 5','AGR/CU/SARD/CC/04/5/A','Farm Business Management','Common',80,8,1,1),(585,'SARD','Level 5','AGR/CU/SARD/CC/05/5/A','Climate Change Resilience   Practices','Common',50,5,1,1),(586,'SARD','Level 5','AGR/CU/SARD/CC/06/5/A','Management of Farm Chemical use for SARD','Common',50,5,1,1),(587,'SARD','Level 5','AGR/CU/SARD/CR/01/5/A','Crop Production Management','Core',360,36,1,1),(588,'SARD','Level 5','AGR/CU/SARD/CR/02/5/A','Animal Production Management ','Core',250,25,1,1),(589,'SARD','Level 5','AGR/CU/SARD/CR/03/5/A','Organic Farming','Core',60,6,1,1),(590,'SARD','Level 5','AGR/CU/SARD/CR/04/5/A','Agroforestry ','Core',60,6,1,1),(591,'SARD','Level 5','AGR/CU/SARD/CR/05/5/A','Farm Produce Processing','Core',130,13,1,1),(592,'SARD','Level 5','AGR/CU/SARD/CR/06/5/A','SARD Community Development','Core',120,12,1,1),(593,'SARD','Level 5','AGR/CU/SARD/CR/07/5/A','Management of SARD Projects','Core',40,4,1,1),(594,'SARD','Level 5','AGR/CU/SARD/CR/08/5/A','Industrial attachment ','Core',360,36,5,5),(595,'BTH','Level 4','COS/CU/BT/BC/01/4/A ','Communication Skills ','Basic',20,2,1,1),(596,'BTH','Level 5','COS/CU/BT/BC/01/5/A ','Communication skills ','Basic',25,2.5,1,1),(597,'BTH','Level 6','COS/CU/BT/BC/01/6 ','Communication skills ','Basic',40,4,1,1),(598,'BTH','Level 4','COS/CU/BT/BC/02/4/A ','Numeracy Skills ','Basic',25,2.5,1,1),(599,'BTH','Level 5','COS/CU/BT/BC/02/5/A ','Numeracy skills ','Basic',40,4,1,1),(600,'BTH','Level 6','COS/CU/BT/BC/02/6 ','Numeracy skills ','Basic',60,6,1,1),(601,'BTH','Level 4','COS/CU/BT/BC/03/4/A ','Digital Literacy ','Basic',35,3.5,1,1),(602,'BTH','Level 5','COS/CU/BT/BC/03/5/A','Digital literacy ','Basic',45,4.5,1,1),(603,'BTH','Level 6','COS/CU/BT/BC/03/6 ','Digital literacy ','Basic',60,6,1,1),(604,'BTH','Level 4','COS/CU/BT/BC/04/4/A','Entrepreneurial Skills ','Basic',60,6,1,1),(605,'BTH','Level 5','COS/CU/BT/BC/04/5/A ','Entrepreneurial skills ','Basic',70,7,1,1),(606,'BTH','Level 6','COS/CU/BT/BC/04/6 ','Entrepreneurial skills ','Basic',100,10,1,1),(607,'BTH','Level 4','COS/CU/BT/BC/05/4/A','Employability Skills ','Basic',30,3,1,1),(608,'BTH','Level 5','COS/CU/BT/BC/05/5/A ','Employability skills ','Basic',50,5,1,1),(609,'BTH','Level 6','COS/CU/BT/BC/05/6 ','Employability skills ','Basic',80,8,1,1),(610,'BTH','Level 4','COS/CU/BT/BC/06/4/A ','Environmental Literacy ','Basic',20,2,1,1),(611,'BTH','Level 5','COS/CU/BT/BC/06/5/A ','Environmental literacy ','Basic',25,2.5,1,1),(612,'BTH','Level 6','COS/CU/BT/BC/06/6 ','Environmental literacy ','Basic',40,4,1,1),(613,'BTH','Level 4','COS/CU/BT/BC/07/4/A ','Occupational Safety and Health Practices ','Basic',20,2,1,1),(614,'BTH','Level 5','COS/CU/BT/BC/07/5/A ','Occupational safety and health practices ','Basic',25,2.5,1,1),(615,'BTH','Level 6','COS/CU/BT/BC/07/6 ','Occupational safety and health practices ','Basic',40,4,1,1),(616,'BTH','Level 4','COS/CU/BT/CR/01/4/A ','Manicure and Pedicure Services ','Core',120,12,1,1),(617,'BTH','Level 5','COS/CU/BT/CR/01/5/A ','Nail technology services ','Core',180,18,1,1),(618,'BTH','Level 6','COS/CU/BT/CR/01/6 ','Nail technology operations ','Core',300,30,1,1),(619,'BTH','Level 4','COS/CU/BT/CR/02/4/A ','Hair Removal Services ','Core',120,12,1,1),(620,'BTH','Level 5','COS/CU/BT/CR/02/5/A ','Make-up services ','Core',120,12,1,1),(621,'BTH','Level 6','COS/CU/BT/CR/02/6 ','Make-up operations ','Core',210,21,1,1),(622,'BTH','Level 4','COS/CU/BT/CR/03/4/A ','Make-Up Services  ','Core',120,12,1,1),(623,'BTH','Level 5','COS/CU/BT/CR/03/5/A ','Body massage services ','Core',120,12,1,1),(624,'BTH','Level 6','COS/CU/BT/CR/03/6 ','Body massage and spa operations ','Core',300,30,1,1),(625,'BTH','Level 4','COS/CU/BT/CR/04/4/A ','Body Art Services  ','Core',120,12,1,1),(626,'BTH','Level 5','COS/CU/BT/CR/04/5/A ','Manicure and pedicure services ','Core',180,18,1,1),(627,'BTH','Level 6','COS/CU/BT/CR/04/6 ','Manicure and pedicure operations ','Core',240,24,1,1),(628,'BTH','Level 4','COS/CU/BT/CR/05/4/A','Body Massage Services ','Core',120,12,1,1),(629,'BTH','Level 5','COS/CU/BT/CR/05/5/A ','Facial skin care services ','Core',120,12,1,1),(630,'BTH','Level 6','COS/CU/BT/CR/05/6 ','Facial skin care operations ','Core',210,21,1,1),(631,'BTH','Level 4','COS/CU/BT/CR/06/4/A','Industrial Attachment  ','Core',300,30,5,5),(632,'BTH','Level 5','COS/CU/BT/CR/06/5/A','Body art services ','Core',120,12,1,1),(633,'BTH','Level 6','COS/CU/BT/CR/06/6 ','Body art operations  ','Core',210,21,1,1),(634,'BTH','Level 5','COS/CU/BT/CR/07/5/A ','Hair removal services ','Core',120,12,1,1),(635,'BTH','Level 6','COS/CU/BT/CR/07/6 ','Hair removal operations ','Core',210,21,1,1),(636,'BTH','Level 6','COS/CU/BT/CR/08/6 ','Beauty therapy operations unit management ','Core',240,24,1,1),(637,'2920','Module 1','DICT/101','Introduction to ICT and Ethics','Core',120,12,1,3),(638,'2920','Module 1','DICT/102','Computer Applications I','Core',120,12,1,3),(639,'2920','Module 1','DICT/103','Operating Systems','Core',120,12,1,3),(640,'2920','Module 1','DICT/104','Structured Programming','Core',120,12,1,3),(641,'2920','Module 1','DICT/105','Computational Mathematics','Core',120,12,1,3),(642,'2920','Module 1','DICT/106','Communication Skills','Core',120,12,1,3),(643,'BAKTEC','Level 5','FOP/CU/BT/BC/01/5/A','Communication skills','Basic',25,2.5,1,1),(644,'BAKTEC','Level 5','FOP/CU/BT/BC/02/5/A','Numeracy skills','Basic',40,4,1,1),(645,'BAKTEC','Level 5','FOP/CU/BT/BC/03/5/A','Digital literacy','Basic',45,4.5,1,1),(646,'BAKTEC','Level 5','FOP/CU/BT/BC/04/5/A','Entrepreneurial skills','Basic',70,7,1,1),(647,'BAKTEC','Level 5','FOP/CU/BT/BC/05/5/A','Employability skills','Basic',50,5,1,1),(648,'BAKTEC','Level 5','FOP/CU/BT/BC/06/5/A','Environmental literacy','Basic',25,2.5,1,1),(649,'BAKTEC','Level 5','FOP/CU/BT/BC/07/5/A','Occupational safety and health practices','Basic',25,2.5,1,1),(650,'BAKTEC','Level 5','FOP/CU/BT/CC/01/5/A','Bakery raw materials ','Common',45,4.5,1,1),(651,'BAKTEC','Level 5','FOP/CU/BT/CC/02/5/A','Bakery plant and equipment','Common',45,4.5,1,1),(652,'BAKTEC','Level 5','FOP/CU/BT/CR/01/5/A','Production of yeast products','Core',150,15,1,1),(653,'BAKTEC','Level 5','FOP/CU/BT/CR/02/5/A','Cake production ','Core',130,13,1,1),(654,'BAKTEC','Level 5','FOP/CU/BT/CR/03/5/A','Cake decoration  ','Core',180,18,1,1),(655,'BAKTEC','Level 5','FOP/CU/BT/CR/04/5/A','Pastry products production','Core',120,12,1,1),(656,'BAKTEC','Level 5','FOP/CU/BT/CR/05/5/A','Industrial attachment','Core',360,36,5,5),(657,'FBP','Level 5','HO/CU/FP /BC/01/ 5','Communication skills','Basic',20,2,1,1),(658,'FBP','Level 6','HO/CU/FP/BC/01/6/A','Communication skills','Basic',40,4,1,1),(659,'FBP','Level 6','HO/CU/FP/BC/02/6/A','Numeracy skills','Basic',60,6,1,1),(660,'FBP','Level 6','HO/CU/FP/BC/03/6/A','Digital literacy','Basic',60,6,1,1),(661,'FBP','Level 6','HO/CU/FP/BC/04/6/A','Entrepreneurial skills','Basic',100,10,1,1),(662,'FBP','Level 6','HO/CU/FP/BC/05/6/A','Employability skills','Basic',80,8,1,1),(663,'FBP','Level 6','HO/CU/FP/BC/06/6/A','Environmental literacy','Basic',40,4,1,1),(664,'FBP','Level 6','HO/CU/FP/BC/07/6/A','Occupational safety and health practices','Basic',40,4,1,1),(665,'FBP','Level 5','HO/CU/FP/CR/01/5','Stocks, soups and sauces ','Core',30,3,1,1),(666,'FBP','Level 5','HO/CU/FP/CR/02/5','Cold Starters, Salads and Canapes','Core',40,4,1,1),(667,'FBP','Level 5','HO/CU/FP/CR/03/5','Prepare eggs','Core',10,1,1,1),(668,'FBP','Level 5','HO/CU/FP/CR/04/5','Food accompaniments','Core',80,8,1,1),(669,'FBP','Level 5','HO/CU/FP/CR/05/5','Butchery ','Core',40,4,1,1),(670,'FBP','Level 5','HO/CU/FP/CR/06/5','Cooking meats and sauces','Core',100,10,1,1),(671,'FBP','Level 5','HO/CU/FP/CR/07/5','Salads and salad dressings','Core',20,2,1,1),(672,'FBP','Level 5','HO/CU/FP/CR/08/5','Yeast products and unleavened breads ','Core',40,4,1,1),(673,'FBP','Level 5','HO/CU/FP/CR/09/5','Pastries ','Core',70,7,1,1),(674,'FBP','Level 5','HO/CU/FP/CR/10/5','Cakes and cake decorations ','Core',120,12,1,1),(675,'FBP','Level 5','HO/CU/FP/CR/11/5','Desserts ','Core',40,4,1,1),(676,'FBP','Level 5','HO/CU/FP/CR/12/5','Sandwiches ','Core',20,2,1,1),(677,'FBP','Level 5','HO/CU/FP/CR/13/5','Beverages ','Core',30,3,1,1),(678,'FBP','Level 5','HO/CU/FP/CR/14/5','Industrial Attachment ','Core',360,36,5,5),(679,'FBP','Level 4','HOS/CU/CFP/BC/07/4/A','Occupational safety and health practices','Basic',20,2,1,1),(680,'FBP','Level 4','HOS/CU/FP /BC/02/ 4A','Numeracy skills','Basic',25,2.5,1,1),(681,'FBP','Level 5','HOS/CU/FP /BC/02/ 5','Numeracy skills','Basic',40,4,1,1),(682,'FBP','Level 4','HOS/CU/FP /BC/03/ 4A','Digital literacy','Basic',35,3.5,1,1),(683,'FBP','Level 5','HOS/CU/FP /BC/03/ 5','Digital literacy','Basic',40,4,1,1),(684,'FBP','Level 4','HOS/CU/FP /BC/04/ 4A','Entrepreneurial skills','Basic',60,6,1,1),(685,'FBP','Level 4','HOS/CU/FP /BC/05/ 4A','Employability skills','Basic',30,3,1,1),(686,'FBP','Level 4','HOS/CU/FP /BC/06/ 4A','Environmental literacy','Basic',20,2,1,1),(687,'FBP','Level 4','HOS/CU/FP/BC/01/ 4A','Communication skills','Basic',20,2,1,1),(688,'FBP','Level 5','HOS/CU/FP/BC/04/ 5','Entrepreneurial skills','Basic',80,8,1,1),(689,'FBP','Level 5','HOS/CU/FP/BC/05/ 5','Employability skills','Basic',50,5,1,1),(690,'FBP','Level 5','HOS/CU/FP/BC/06/ 5','Environmental literacy','Basic',30,3,1,1),(691,'FBP','Level 5','HOS/CU/FP/BC/07/ 5','Occupational safety and health practices','Basic',20,2,1,1),(692,'FBP','Level 4','HOS/CU/FP/CR/01/4/A','Preparation of Soups ','Core',30,3,1,1),(693,'FBP','Level 6','HOS/CU/FP/CR/01/6/A','Food accompaniments preparation','Core',200,20,1,1),(694,'FBP','Level 4','HOS/CU/FP/CR/02/4/A','Preparation of Sauces','Core',30,3,1,1),(695,'FBP','Level 6','HOS/CU/FP/CR/02/6/A','Stocks preparation','Core',80,8,1,1),(696,'FBP','Level 4','HOS/CU/FP/CR/03/4/A','Preparation of main dishes','Core',150,15,1,1),(697,'FBP','Level 6','HOS/CU/FP/CR/03/6/A','Soups preparation','Core',80,8,1,1),(698,'FBP','Level 4','HOS/CU/FP/CR/04/4/A','Preparation of cereals, vegetables, fruits, and nuts','Core',150,15,1,1),(699,'FBP','Level 6','HOS/CU/FP/CR/04/6/A','Sauces preparation ','Core',80,8,1,1),(700,'FBP','Level 4','HOS/CU/FP/CR/05/4/A','Preparation of Salads and Salad dressings','Core',60,6,1,1),(701,'FBP','Level 6','HOS/CU/FP/CR/05/6/A','Meats preparation','Core',200,20,1,1),(702,'FBP','Level 4','HOS/CU/FP/CR/06/4/A','Preparation of Beverages','Core',60,6,1,1),(703,'FBP','Level 6','HOS/CU/FP/CR/06/6/A','Salads preparation','Core',80,8,1,1),(704,'FBP','Level 4','HOS/CU/FP/CR/07/4/A','Preparation of Desserts','Core',60,6,1,1),(705,'FBP','Level 6','HOS/CU/FP/CR/07/6/A','Breads preparation ','Core',240,24,1,1),(706,'FBP','Level 4','HOS/CU/FP/CR/08/4/A','Industrial attachment ','Core',300,30,5,5),(707,'FBP','Level 6','HOS/CU/FP/CR/08/6/A','Pastries preparation ','Core',240,24,1,1),(708,'FBP','Level 6','HOS/CU/FP/CR/09/6/A','Desserts preparation','Core',150,15,1,1),(709,'FBP','Level 6','HOS/CU/FP/CR/10/6/A','Beverages preparation','Core',150,15,1,1),(710,'FBP','Level 6','HOS/CU/FP/CR/11/6/A','Industrial Attachment','Core',480,48,5,5),(711,'ICT','Level 5','ICT/CU/IT/CR/1/5','Perform Networking','Core',300,30,1,1),(712,'ICT','Level 6','ICT/CU/IT/CR/1/6','Perform computer Networking','Core',180,18,1,1),(713,'ICT','Level 6','ICT/CU/IT/CR/10/6','Develop Computer Program','Core',300,30,1,1),(714,'ICT','Level 6','ICT/CU/IT/CR/11/6','Develop Mobile Application','Core',350,35,1,1),(715,'ICT','Level 6','ICT/CU/IT/CR/12/6','Perform System Analysis and Design','Core',150,15,1,1),(716,'ICT','Level 6','ICT/CU/IT/CR/13/7','Industrial Attachment','Core',480,48,5,5),(717,'ICT','Level 5','ICT/CU/IT/CR/2/5','Install computer software','Core',200,20,1,1),(718,'ICT','Level 6','ICT/CU/IT/CR/2/6','Install computer software','Core',150,15,1,1),(719,'ICT','Level 5','ICT/CU/IT/CR/3/5','Perform computer repair and maintenance','Core',280,28,1,1),(720,'ICT','Level 6','ICT/CU/IT/CR/3/6','Control ICT Security threats','Core',200,20,1,1),(721,'ICT','Level 5','ICT/CU/IT/CR/4/5','Manage Database System','Core',310,31,1,1),(722,'ICT','Level 6','ICT/CU/IT/CR/4/6','Provide ICT System Support','Core',100,10,1,1),(723,'ICT','Level 5','ICT/CU/IT/CR/5/5','Develop Computer Program','Core',340,34,1,1),(724,'ICT','Level 6','ICT/CU/IT/CR/5/6','Perform Website Design','Core',200,20,1,1),(725,'ICT','Level 5','ICT/CU/IT/CR/6/5','Manage Operating System','Core',210,21,1,1),(726,'ICT','Level 6','ICT/CU/IT/CR/6/6','Perform computer repair and maintenance','Core',100,10,1,1),(727,'ICT','Level 5','ICT/CU/IT/CR/7/5','Industrial Attachment','Core',360,36,5,5),(728,'ICT','Level 6','ICT/CU/IT/CR/7/6','Manage Database Systems','Core',250,25,1,1),(729,'ICT','Level 6','ICT/CU/IT/CR/8/6','Perform Management Information System','Core',150,15,1,1),(730,'ICT','Level 6','ICT/CU/IT/CR/9/6','Perform Graphic Design','Core',200,20,1,1),(731,'ICT','Level 5','IT/CU/ICT/BC/1/5','Demonstrate Communication Skills','Basic',25,2.5,1,1),(732,'ICT','Level 6','IT/CU/ICT/BC/1/6','Communication Skills','Basic',40,4,1,1),(733,'ICT','Level 5','IT/CU/ICT/BC/2/5','Demonstrate Numeracy skills','Basic',40,4,1,1),(734,'ICT','Level 6','IT/CU/ICT/BC/2/6','Numeracy Skills','Basic',60,6,1,1),(735,'ICT','Level 5','IT/CU/ICT/BC/3/5','Demonstrate Digital Literacy','Basic',45,4.5,1,1),(736,'ICT','Level 6','IT/CU/ICT/BC/3/6','Digital Literacy','Basic',60,6,1,1),(737,'ICT','Level 5','IT/CU/ICT/BC/4/5','Demonstrate Entrepreneurial Skills','Basic',70,7,1,1),(738,'ICT','Level 6','IT/CU/ICT/BC/4/6','Entrepreneurial Skills','Basic',100,10,1,1),(739,'ICT','Level 5','IT/CU/ICT/BC/5/5','Demonstrate Employability Skills','Basic',50,5,1,1),(740,'ICT','Level 6','IT/CU/ICT/BC/5/6','Employability Skills','Basic',80,8,1,1),(741,'ICT','Level 5','IT/CU/ICT/BC/6/5','Demonstrate Environmental Literacy','Basic',25,2.5,1,1),(742,'ICT','Level 6','IT/CU/ICT/BC/6/6','Environmental Literacy','Basic',40,4,1,1),(743,'ICT','Level 5','IT/CU/ICT/BC/7/5','Demonstrate occupational Safety and Health Practices','Basic',25,2.5,1,1),(744,'ICT','Level 6','IT/CU/ICT/BC/7/6','Occupational Safety and Health Practices','Basic',40,4,1,1),(745,'ICT','Level 5','IT/CU/ICT/CC/1/5','Demonstrate Basic Electronics','Common',100,10,1,1),(746,'ICT','Level 6','IT/CU/ICT/CC/1/6','Apply Basic Electronics','Common',100,10,1,1),(747,'ICT','Level 4','IT/CU/ICTA/BC/01/4/A','Communication skills','Basic',20,2,1,1),(748,'ICT','Level 4','IT/CU/ICTA/BC/02/4/A','Numeracy skills','Basic',30,3,1,1),(749,'ICT','Level 4','IT/CU/ICTA/BC/03/4/A','Digital literacy','Basic',30,3,1,1),(750,'ICT','Level 4','IT/CU/ICTA/BC/04/4/A','Entrepreneurial skills','Basic',60,6,1,1),(751,'ICT','Level 4','IT/CU/ICTA/BC/05/4/A','Employability skills','Basic',30,3,1,1),(752,'ICT','Level 4','IT/CU/ICTA/BC/06/4/A','Environmental literacy','Basic',20,2,1,1),(753,'ICT','Level 4','IT/CU/ICTA/BC/07/4/A','Occupational safety and health practices','Basic',20,2,1,1),(754,'ICT','Level 4','IT/CU/ICTA/CR/01/4/A','Usage of ICT devices','Core',80,8,1,1),(755,'ICT','Level 4','IT/CU/ICTA/CR/02/4/A','Software Installation','Core',80,8,1,1),(756,'ICT','Level 4','IT/CU/ICTA/CR/03/4/A','Repair and Maintenance','Core',100,10,1,1),(757,'ICT','Level 4','IT/CU/ICTA/CR/04/4/A','Application of Microsoft Office tools','Core',80,8,1,1),(758,'ICT','Level 4','IT/CU/ICTA/CR/05/4/A','Usage of the Internet','Core',80,8,1,1),(759,'ICT','Level 4','IT/CU/ICTA/CR/06/4/A','Industrial Attachment','Core',300,30,5,5);

-- Dumping structure for table es_mttvc.unit_ass_paper_type
DROP TABLE IF EXISTS `unit_ass_paper_type`;
CREATE TABLE IF NOT EXISTS `unit_ass_paper_type` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `course` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `term` int NOT NULL,
  `unit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `theory` tinyint(1) NOT NULL DEFAULT '0',
  `practical` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`sn`),
  KEY `unit` (`unit`),
  KEY `level` (`level`),
  KEY `course` (`course`),
  CONSTRAINT `unit_ass_paper_type_ibfk_2` FOREIGN KEY (`unit`) REFERENCES `unit` (`unit_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.unit_category
DROP TABLE IF EXISTS `unit_category`;
CREATE TABLE IF NOT EXISTS `unit_category` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `description` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.
INSERT INTO `unit_category` VALUES (4,'Attachment'),(2,'Basic'),(3,'Common'),(1,'Core');

-- Dumping structure for table es_mttvc.user
DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `userid` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `displayname` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `profile_image` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `roll` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `db` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `attempts` int NOT NULL DEFAULT '4',
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`sn`),
  UNIQUE KEY `userid` (`userid`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=UTF8MB4_GENERAL_CI;

INSERT INTO `user` VALUES (1,'100','Musee Abiud','abiud','$2y$12$TJzElX3ahnYnsWLKmMqEXenZEz7N/w0EpGB8oAz4cjLrL0MOyKyTi','male.png','admin','es_mttvc',4,1);

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.votehead
DROP TABLE IF EXISTS `votehead`;
CREATE TABLE IF NOT EXISTS `votehead` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `vh_id` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `vh_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `vh_cat` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`sn`),
  UNIQUE KEY `vh_id` (`vh_id`),
  KEY `vh_cat` (`vh_cat`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table es_mttvc.votehead_fee
DROP TABLE IF EXISTS `votehead_fee`;
CREATE TABLE IF NOT EXISTS `votehead_fee` (
  `sn` int NOT NULL AUTO_INCREMENT,
  `term` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `year` year NOT NULL,
  `vh_id` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fee` float NOT NULL,
  PRIMARY KEY (`sn`),
  KEY `vh_id` (`vh_id`),
  KEY `term` (`term`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;