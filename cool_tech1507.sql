-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: cool_tech
-- ------------------------------------------------------
-- Server version	8.0.42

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
-- Table structure for table `article`
--

DROP TABLE IF EXISTS `article`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article` (
  `id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text,
  `created_at` datetime(3) DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id_idx` (`category_id`),
  CONSTRAINT `fk_category_id` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article`
--

LOCK TABLES `article` WRITE;
/*!40000 ALTER TABLE `article` DISABLE KEYS */;
INSERT INTO `article` VALUES (20,'Google\'s New Software Update','Google has recently rolled out a significant update to its software suite, specifically tailored to enhance user experience in South Africa. This update introduces a range of new features and improvements designed to meet the unique needs and preferences of South African users. Among the key enhancements are localized content recommendations, improved support for regional languages, and optimized performance for local internet speeds. Additionally, the update includes new tools aimed at boosting productivity and collaboration, making it easier for users to work together seamlessly, regardless of their location. With a focus on accessibility and user-friendly design, Google aims to provide a more intuitive and efficient experience for all users in the region. This initiative reflects Google\'s ongoing commitment to delivering high-quality, region-specific solutions that cater to the diverse needs of its global user base.','2025-07-07 14:09:28.020',12),(21,'High-Performance Computing Trends','As South Africa pushes towards becoming a hub for scientific research and innovation, high-performance computing plays a pivotal role in achieving this ambitious goal. High-performance computing (HPC) provides the necessary infrastructure to support complex simulations, large-scale data analysis, and advanced computational tasks that are critical for cutting-edge research. By leveraging HPC, researchers and scientists in South Africa can tackle some of the most pressing challenges in fields such as climate modeling, genomics, and materials science. This technological capability not only accelerates the pace of discovery but also enhances the accuracy and depth of research outcomes. Furthermore, HPC fosters collaboration among academic institutions, government agencies, and private sector partners, creating a synergistic environment that drives innovation. As the country continues to invest in and expand its HPC resources, it solidifies its position as a leader in scientific advancement on the African continent and beyond. This commitment to technological excellence underscores South Africa\'s dedication to fostering a knowledge-based economy and achieving sustainable development through scientific innovation.','2025-07-07 14:09:28.020',13),(22,'The Future of Technology','Looking towards the future, South Africa stands on the brink of a technological renaissance that promises to redefine its socio-economic landscape. This burgeoning era of innovation is driven by a combination of increased investment in technology infrastructure, a growing emphasis on STEM education, and a vibrant startup ecosystem. As digital transformation accelerates across various sectors, from agriculture to healthcare, the nation is poised to harness the power of emerging technologies such as artificial intelligence, blockchain, and the Internet of Things. These advancements are expected to enhance productivity, create new job opportunities, and foster inclusive growth. Moreover, partnerships between the public and private sectors are crucial in nurturing this technological revival, ensuring that advancements are both sustainable and equitable. With a strategic focus on leveraging technology to address unique local challenges, South Africa is not only positioning itself as a leader on the continent but also as a significant player on the global stage. This renaissance marks a pivotal moment in the country\'s history, offering a pathway to a more prosperous and innovative future.','2025-07-07 14:09:28.020',14),(23,'Innovations in Hardware','The South African tech industry is witnessing a surge in hardware innovations designed to meet the unique needs of its population, marking a significant shift in the technological landscape of the country. This wave of innovation is driven by a growing recognition of the diverse challenges and opportunities present within South Africa, ranging from rugged terrains to vibrant urban centers. Local tech companies and startups are increasingly focusing on developing hardware solutions that are not only robust and affordable but also tailored to address specific local issues such as energy efficiency, connectivity in remote areas, and accessibility. These innovations include solar-powered devices to combat energy shortages, durable mobile hardware suited for the local climate, and affordable computing solutions aimed at bridging the digital divide. Furthermore, collaborations between academic institutions and industry players are fostering a culture of research and development, pushing the boundaries of what is possible in hardware design. As these technologies continue to evolve and gain traction, they are setting a new standard for innovation in emerging markets, positioning South Africa as a leader in creating impactful, locally-relevant tech solutions. This momentum in hardware innovation underscores the country\'s potential to become a hub for technology that truly resonates with and transforms the lives of its people.','2025-07-07 14:09:28.020',13),(24,'Getting Started with Machine Learning','Machine learning continues to gain traction in South Africa as a transformative tool across various sectors, signaling a new era of innovation and efficiency. This surge in adoption is driven by the technology\'s ability to provide insights, automate processes, and enhance decision-making in fields ranging from healthcare and finance to agriculture and education. In healthcare, machine learning algorithms are being utilized to improve diagnostic accuracy and predict disease outbreaks, thereby enhancing patient care and public health responses. In the financial sector, these technologies are employed to detect fraudulent activities and personalize customer experiences, leading to increased security and customer satisfaction. Meanwhile, agriculture benefits from machine learning through precision farming techniques that optimize resource use and boost crop yields. Educational institutions are also leveraging machine learning to offer personalized learning experiences, thereby addressing diverse learning needs and improving educational outcomes. As South Africa continues to embrace and integrate machine learning into its socio-economic fabric, the potential for innovation and growth becomes increasingly evident. This widespread adoption underscores the country\'s commitment to harnessing cutting-edge technologies to solve local challenges and drive progress, positioning South Africa as a forward-thinking player in the global tech landscape.','2025-07-07 14:09:28.020',15),(25,'Exploring the Latest Features in Ubuntu 22.04','Ubuntu 22.04 has introduced a range of new features aimed at enhancing user experience and system performance. This article delves into the latest updates, including improved security measures, a revamped user interface, and new productivity tools that cater to both developers and general users.','2025-07-07 14:09:28.020',12),(26,'A Comprehensive Review of the Latest Gaming Laptops','The gaming laptop market has seen significant advancements in 2023, with manufacturers pushing the boundaries of performance and design. This review covers the top gaming laptops available, focusing on their processing power, graphics capabilities, and innovative cooling solutions.','2025-07-07 14:09:28.020',13),(27,'The Role of AI in Shaping Future Technologies','Artificial Intelligence is no longer a futuristic concept but a present-day reality influencing various sectors. This opinion piece explores the ethical considerations, potential benefits, and challenges posed by AI as it becomes increasingly integrated into our daily lives.','2025-07-07 14:09:28.020',14),(28,'Step-by-Step Guide to Building Your First Mobile App','Developing a mobile app can seem daunting, but with the right tools and guidance, it can be a rewarding experience. This tutorial provides a comprehensive guide to building your first mobile app, covering everything from setting up your development environment to publishing your app.','2025-07-07 14:09:28.020',15),(29,'The Impact of Quantum Computing on Modern Cryptography','Quantum computing promises to revolutionize various fields, including cryptography. This article discusses the potential impacts of quantum computing on current cryptographic methods, exploring both the opportunities and threats it presents.','2025-07-07 14:09:28.020',14);
/*!40000 ALTER TABLE `article` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `article_tag`
--

DROP TABLE IF EXISTS `article_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article_tag` (
  `article_id` int DEFAULT NULL,
  `tag_id` int DEFAULT NULL,
  KEY `fk_article_id` (`article_id`),
  KEY `fk_tag_id` (`tag_id`),
  CONSTRAINT `fk_article_id` FOREIGN KEY (`article_id`) REFERENCES `article` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tag_id` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_tag`
--

LOCK TABLES `article_tag` WRITE;
/*!40000 ALTER TABLE `article_tag` DISABLE KEYS */;
/*!40000 ALTER TABLE `article_tag` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (12,'Software Reviews','software-reviews\r'),(13,'Hardware Reviews','hardware-reviews\r'),(14,'Opinion Pieces','opinion-pieces\r'),(15,'Tutorials','tutorials\r'),(16,'AI','ai');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('vW4RgDFhoTac4tntBU4WJyUgRlLRkMTErhO2zzG5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWGZNZmlROWhEN3NObzVDZFZUMERZN1pDVXN1NmE3NkNZd0Q0clU0YiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=',1752579342);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `email_verified_at` datetime(3) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime(3) DEFAULT NULL,
  `updated_at` datetime(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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

-- Dump completed on 2025-07-15 18:23:17
