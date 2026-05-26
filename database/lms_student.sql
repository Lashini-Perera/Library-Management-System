-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: lms
-- ------------------------------------------------------
-- Server version	8.0.39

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
-- Table structure for table `student`
--

DROP TABLE IF EXISTS `student`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student` (
  `st_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `index_num` int NOT NULL,
  `class` varchar(45) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phnum` varchar(255) NOT NULL,
  PRIMARY KEY (`st_id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student`
--

LOCK TABLES `student` WRITE;
/*!40000 ALTER TABLE `student` DISABLE KEYS */;
INSERT INTO `student` VALUES (6,'Lashini',396125,'9-A','lashini@gmail.com','$2y$10$FTxTKibojfKIOd1BRK37/uZVnXhP9dHmNMsO6pGMqpLTjbKw80gsG','0757455215'),(7,'chenara',654123,'9-B','chenara@gmail.com','$2y$10$oS19fC4nlTYHeX6.oVpmpuwkoh8OhM3a2vV4ytPo.wux5x77cHrBy','0757455215'),(8,'sara',789654,'10-B','sara@gmail.com','$2y$10$Gst6L/TxjTggRfh125P66uKrNEg2GpQBCvt3GLF8sDi5Yx3Zdj0pi','0112738283'),(11,'samadhi',789369,'10-B','samadh@gmail.com','$2y$10$19Uib6V320cYnNwSOfAT7eVreaEfzUsvEdNJ9zLvk44YTEHVD8Ks6','0789632581'),(12,'sumalka',12354,'13-Maths','sumaka@gmail.com','$2y$10$VOanBQKokitDAn84wUJ2zudx0j/oTNkrQTloO9CawKdLGePCQjRoC','0778965412'),(13,'jagath',456789,'12-b','jagath@gmail.com','$2y$10$/Q1eiV8qdaNoqr4GOA75NehpNU2MFcaKNfuK25OwaCXYxGKfrV/nG','0757455215'),(14,'Imansa',456456,'7-B','imansa@gmail.com','$2y$10$oUQacH8uZldLizNTnf5W2um1fSnXFidQS.rHo3CP9z.7LcNloos2K','0714561230'),(15,'Jim james',123123,'11-D','jim@gmail.com','$2y$10$RCKf6SpMeWlLSAmnHnNKtePMBP2ubGHEgEA/hMUbb5qNFUihcIqPi','0757455215'),(16,'rio',789789,'9-C','rio@gmail.com','$2y$10$mSCzKeJZMydAAlr0gldcaOKMUg7NwfG73ZDlXGG1oPH/mBtLJIDW2','0757455215');
/*!40000 ALTER TABLE `student` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-29 16:11:29
