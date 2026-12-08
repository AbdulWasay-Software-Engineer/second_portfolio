-- ============================================================
-- Abdul Wasay Portfolio — database schema + seed content
-- Import via phpMyAdmin, or simply open install.php in the browser.
-- The admin account is created by install.php (password is hashed there).
-- ============================================================

CREATE DATABASE IF NOT EXISTS `abdul_portfolio` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `abdul_portfolio`;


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
DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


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
DROP TABLE IF EXISTS `education`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `education` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `degree` varchar(180) NOT NULL,
  `institute` varchar(150) NOT NULL,
  `semester` varchar(60) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `education` WRITE;
/*!40000 ALTER TABLE `education` DISABLE KEYS */;
INSERT INTO `education` VALUES (1,'Advanced Diploma in Software Engineering (ADSE)','Aptech Learning','Semester 4','Currently pursuing software engineering education with a focus on programming, web development, databases, and application development.',0);
/*!40000 ALTER TABLE `education` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `experience`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experience` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `organization` varchar(150) NOT NULL,
  `position` varchar(150) NOT NULL,
  `program` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `experience` WRITE;
/*!40000 ALTER TABLE `experience` DISABLE KEYS */;
INSERT INTO `experience` VALUES (1,'InternDom','Backend Development Intern','1-Month Practical Internship','Selected for a one-month practical internship in Backend Development, focused on developing backend programming skills and building practical projects.','Node.js, Express.js, MongoDB, REST APIs',0);
/*!40000 ALTER TABLE `experience` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_read` (`is_read`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `profile`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profile` (
  `id` tinyint(3) unsigned NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `title` varchar(120) NOT NULL,
  `label` varchar(60) NOT NULL DEFAULT 'HELLO, I AM',
  `intro` text NOT NULL,
  `summary` mediumtext NOT NULL,
  `about_intro` text DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `github` varchar(255) DEFAULT NULL,
  `github_user` varchar(100) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `linkedin_user` varchar(100) DEFAULT NULL,
  `location` varchar(120) DEFAULT NULL,
  `education` varchar(120) DEFAULT NULL,
  `institute` varchar(120) DEFAULT NULL,
  `semester` varchar(60) DEFAULT NULL,
  `specialization` varchar(120) DEFAULT NULL,
  `availability` varchar(160) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `roles` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `profile` WRITE;
/*!40000 ALTER TABLE `profile` DISABLE KEYS */;
INSERT INTO `profile` VALUES (1,'Abdul Wasay','Full Stack Web Developer','HELLO, I\'M','I build modern, responsive, and dynamic web applications using PHP, MySQL, JavaScript, and modern backend technologies.','I am Abdul Wasay, an aspiring Full Stack Web Developer and an ADSE student at Aptech Learning.\n\nI enjoy developing interactive websites, backend systems, database-driven applications, and REST APIs.\n\nI have worked on multiple practical projects that helped me understand real-world development concepts, database management, authentication, and application architecture.\n\nMy focus is on writing clean code, solving problems, and continuously learning new technologies.','I am a passionate Full Stack Web Developer currently pursuing an Advanced Diploma in Software Engineering at Aptech Learning. I enjoy building modern, responsive, and database-driven web applications.','aw3922179@gmail.com','https://github.com/AbdulWasay-Software-Engineer','AbdulWasay-Software-Engineer','https://www.linkedin.com/in/abdul-wasay-ali-390a80441/','Abdul Wasay Ali','Karachi, Pakistan','ADSE','Aptech Learning','Semester 4','Full Stack Web Development','Open to internships & freelance projects','assets/images/profile.png','[\"PHP Developer\",\"MySQL Developer\",\"Backend Developer\",\"Web Application Developer\"]','2026-12-08 02:14:36');
/*!40000 ALTER TABLE `profile` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `tech` varchar(255) NOT NULL,
  `features` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `live_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'Courier Management System','courier-management-system','A courier management application that allows users to manage courier bookings, track shipments, and manage delivery services.','PHP, MySQL, HTML, CSS, JavaScript','Courier booking management\nTracking number generation\nShipment tracking\nStandard, Express, and Overnight services\nAdmin and staff functionality','assets/images/projects/courier.svg',NULL,NULL,1,0,'2026-12-08 02:14:36'),(2,'Learning Management System (LMS)','learning-management-system','A learning management platform that allows users to register, log in, browse courses, enroll in courses, access learning materials, and attempt quizzes.','PHP, MySQL, HTML, CSS, JavaScript','User authentication\nCourse management\nCourse enrollment\nVideo and notes\nQuiz functionality','assets/images/projects/lms.svg',NULL,NULL,1,1,'2026-12-08 02:14:36'),(3,'Wings of Wisdom (NobelVision)','wings-of-wisdom','An educational website providing information about Nobel Prize history, categories, winners, and achievements.','HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome','Responsive interface\nNobel Prize information\nWinners from 2015-2024\nSearch functionality\nCategory filters\nYear filters','assets/images/projects/wings.svg','https://wingsofwisdom-e-project.netlify.app',NULL,1,2,'2026-12-08 02:14:36'),(4,'TaskFlow API','taskflow-api','A RESTful task management API developed as part of practical backend development internship tasks.','Node.js, Express.js, MongoDB, JWT, Multer, Nodemailer','User authentication\nJWT authorization\nRole-based access control\nTask CRUD operations\nPagination and search\nImage uploads\nWelcome email integration\nSecurity middleware\nAPI rate limiting','assets/images/projects/taskflow.svg',NULL,'https://github.com/AbdulWasay-Software-Engineer/taskflow-api',1,3,'2026-12-08 02:14:36');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(80) NOT NULL DEFAULT 'fa-solid fa-code',
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'fa-solid fa-code','Frontend Development','Creating responsive, modern, and user-friendly website interfaces.',0),(2,'fa-solid fa-server','Backend Development','Building dynamic backend functionality using PHP and Node.js.',1),(3,'fa-solid fa-database','Database Development','Designing and managing relational databases using MySQL.',2),(4,'fa-solid fa-plug-circle-bolt','API Development','Developing RESTful APIs using Node.js and Express.js.',3),(5,'fa-solid fa-laptop-code','Web Application Development','Building complete database-driven web applications.',4),(6,'fa-solid fa-screwdriver-wrench','Website Maintenance','Improving, maintaining, and fixing website functionality.',5);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(120) NOT NULL,
  `icon` varchar(80) NOT NULL DEFAULT 'fa-solid fa-code',
  `items` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `skills` WRITE;
/*!40000 ALTER TABLE `skills` DISABLE KEYS */;
INSERT INTO `skills` VALUES (1,'Frontend Development','fa-solid fa-code','HTML5, CSS3, JavaScript, Bootstrap 5, Responsive Web Design, Font Awesome',0),(2,'Backend Development','fa-solid fa-server','PHP, Core PHP, Node.js, Express.js, REST APIs',1),(3,'Database','fa-solid fa-database','MySQL, MongoDB, SQL',2),(4,'Development Tools','fa-solid fa-screwdriver-wrench','Visual Studio Code, Git, GitHub, Postman, XAMPP, MongoDB Atlas',3),(5,'Additional Learning','fa-solid fa-graduation-cap','Laravel',4);
/*!40000 ALTER TABLE `skills` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

