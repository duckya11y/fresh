CREATE DATABASE  IF NOT EXISTS `fresh` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `fresh`;
-- MySQL dump 10.13  Distrib 8.4.9, for Linux (x86_64)
--
-- Host: localhost    Database: fresh
-- ------------------------------------------------------
-- Server version	8.0.44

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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `session_user_id` int DEFAULT NULL,
  `session_key` varchar(50) DEFAULT NULL,
  `session_start` datetime DEFAULT NULL,
  `session_end` datetime DEFAULT NULL,
  PRIMARY KEY (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES (1,1,'d9a7a77b35ed783e484180cb39cec399','2026-05-27 10:46:59','2026-06-27 10:46:59'),(2,1,'68d44ad86acdf316b361c8405c6ce686','2026-05-27 10:58:45','2026-06-27 10:58:45'),(3,1,'fae67cd16cb3809da72006286e527214','2026-05-27 10:59:00','2026-06-27 10:59:00'),(4,1,'8b928283842636759f8c44c32b9873ef','2026-05-27 10:59:20','2026-06-27 10:59:20'),(5,1,'562ec1a9ab0a6ff91d2c23c2ef93c8d8','2026-05-27 12:03:35','2026-06-27 12:03:35'),(6,1,'918c54106ecb16e3e1e36990c9dbccac','2026-05-27 12:03:36','2026-06-27 12:03:36'),(7,1,'5182578e817be6fe497e9fa9b8b08723','2026-05-27 12:03:36','2026-06-27 12:03:36'),(8,1,'5a0c3a498c676918038ed755725cb37a','2026-05-27 12:03:36','2026-06-27 12:03:36'),(9,1,'41a8ddc468436c08a69c9e4edcd6060c','2026-05-27 12:04:00','2026-06-27 12:04:00'),(10,1,'17391f9e8a5bf01a6ce9f3e4a940a1c5','2026-05-27 12:04:39','2026-06-27 12:04:39'),(11,1,'0daff9dd04bcf5e9c680866c9c7248cd','2026-05-27 13:10:12','2026-06-27 13:10:12'),(12,1,'5ed05060cc5e6ee89ec4285262b2a03b','2026-05-27 13:15:08','2026-06-27 13:15:08'),(13,2,'f44c549db9bd004bce690a162aa5a7c1','2026-05-27 14:02:36','2026-06-27 14:02:36'),(14,2,'7077ae9b54a859d2012ba273d5254a2f','2026-05-27 14:58:20','2026-06-27 14:58:20'),(15,2,'12067cb269663a684fc603a8c5236bdb','2026-05-27 15:04:57','2026-06-27 15:04:57'),(16,2,'091d9d2e90117658a3cc91e772e715e6','2026-05-27 15:22:59','2026-06-27 15:22:59');
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `task_id` int NOT NULL AUTO_INCREMENT,
  `task_title` varchar(50) DEFAULT NULL,
  `task_description` varchar(255) DEFAULT NULL,
  `task_priority` tinyint DEFAULT NULL,
  `task_status` enum('not_started','in_progress','finished') DEFAULT NULL,
  PRIMARY KEY (`task_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES (1,'titel2','asdasdaasdadsadsadas',0,'not_started'),(4,'Taak','Taak',0,'in_progress');
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_admin` tinyint DEFAULT '0',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_email` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'test@test.com','Wachtwoord',1),(2,'kaas@kaas.com','$2y$10$EQe4PXzocexiU6aSpqH3YO0U4tg/BxhBKa3YyExtViAPQ4CWu0UDe',0);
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

-- Dump completed on 2026-05-27 15:30:45
