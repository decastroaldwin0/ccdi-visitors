/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - ccdi_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ccdi_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `ccdi_db`;

/*Table structure for table `examinees` */

DROP TABLE IF EXISTS `examinees`;

CREATE TABLE `examinees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_date` date NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `school_name` varchar(100) DEFAULT NULL,
  `purpose` enum('Exam') DEFAULT 'Exam',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `examinees` */

insert  into `examinees`(`id`,`exam_date`,`last_name`,`first_name`,`contact_number`,`address`,`school_name`,`purpose`) values 
(1,'2025-11-29','Lopez','Daniel','09171230001','123 Main St','High School A','Exam'),
(2,'2025-11-29','Gonzalez','Maria','09171230002','456 Elm St','High School B','Exam'),
(3,'2025-11-29','Perez','David','09171230003','789 Oak St','High School C','Exam'),
(4,'2025-11-29','Sanchez','Laura','09171230004','321 Pine St','High School D','Exam'),
(5,'2025-11-29','Ramirez','James','09171230005','654 Cedar St','High School E','Exam'),
(6,'2025-11-29','Cruz','Emily','09171230006','987 Birch St','High School F','Exam'),
(7,'2025-11-29','Flores','Joshua','09171230007','111 Maple St','High School G','Exam'),
(8,'2025-11-29','Rivera','Hannah','09171230008','222 Spruce St','High School H','Exam'),
(9,'2025-11-29','Gomez','Andrew','09171230009','333 Willow St','High School I','Exam'),
(10,'2025-11-29','Diaz','Grace','09171230010','444 Ash St','High School J','Exam'),
(11,'2025-11-29','Torres','Ryan','09171230011','555 Fir St','High School K','Exam'),
(12,'2025-11-29','Reyes','Samantha','09171230012','666 Redwood St','High School L','Exam'),
(13,'2025-11-29','Ortiz','Evan','09171230013','777 Cypress St','High School M','Exam'),
(14,'2025-11-29','Gutierrez','Chloe','09171230014','888 Palm St','High School N','Exam'),
(15,'2025-11-29','Castillo','Nathan','09171230015','999 Magnolia St','High School O','Exam'),
(16,'2025-11-29','Mendoza','Ella','09171230016','1010 Cherry St','High School P','Exam'),
(17,'2025-11-29','Vargas','Liam','09171230017','1111 Pine St','High School Q','Exam'),
(18,'2025-11-29','Silva','Mia','09171230018','1212 Oak St','High School R','Exam'),
(19,'2025-11-29','Ramos','Noah','09171230019','1313 Elm St','High School S','Exam'),
(20,'2025-11-29','Morales','Ava','09171230020','1414 Cedar St','High School T','Exam'),
(21,'2025-11-30','Santos','Daniel','09171230021','888 Palm St','High School M','Exam'),
(22,'2025-11-30','Reyes','Chloe','09171230022','999 Bamboo St','High School N','Exam'),
(23,'2025-11-30','Cruz','Nathan','09171230023','1010 Acacia St','High School O','Exam'),
(24,'2025-11-30','Gonzales','Ella','09171230024','1111 Mahogany St','High School P','Exam'),
(25,'2025-11-30','Lopez','Noah','09171230025','1212 Narra St','High School Q','Exam'),
(26,'2025-11-30','Ramirez','Luna','09171230026','1313 Yakal St','High School R','Exam'),
(27,'2025-11-30','Torres','Jacob','09171230027','1414 Kamagong St','High School S','Exam'),
(28,'2025-11-30','Domingo','Isla','09171230028','1515 Molave St','High School T','Exam'),
(29,'2025-11-30','Mendoza','Zane','09171230029','1616 Ipil St','High School U','Exam'),
(30,'2025-11-30','Salazar','Nina','09171230030','1717 Banaba St','High School V','Exam'),
(31,'2025-11-30','Aquino','Leo','09171230031','1818 Anahaw St','High School W','Exam'),
(32,'2025-11-30','Padilla','Grace','09171230032','1919 Dita St','High School X','Exam'),
(33,'2025-11-30','Gutierrez','Ethan','09171230033','2020 Santol St','High School Y','Exam'),
(34,'2025-11-30','Flores','Aria','09171230034','2121 Balete St','High School Z','Exam'),
(35,'2025-11-30','Santiago','Ryan','09171230035','2222 Mabolo St','High School AA','Exam');

/*Table structure for table `inquiries` */

DROP TABLE IF EXISTS `inquiries`;

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inquiry_date` date NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `school_office_name` varchar(100) DEFAULT NULL,
  `purpose` enum('Inquiry') DEFAULT 'Inquiry',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `inquiries` */

insert  into `inquiries`(`id`,`inquiry_date`,`last_name`,`first_name`,`contact_number`,`address`,`school_office_name`,`purpose`) values 
(1,'2025-11-29','Hernandez','Sophia','09171230101','123 Maple St','High School A','Inquiry'),
(2,'2025-11-29','Jimenez','Liam','09171230102','456 Pine St','High School B','Inquiry'),
(3,'2025-11-29','Ruiz','Emma','09171230103','789 Oak St','High School C','Inquiry'),
(4,'2025-11-29','Alvarez','Noah','09171230104','321 Cedar St','High School D','Inquiry'),
(5,'2025-11-29','Castro','Olivia','09171230105','654 Birch St','High School E','Inquiry'),
(6,'2025-11-29','Ortega','Mason','09171230106','987 Spruce St','High School F','Inquiry'),
(7,'2025-11-29','Delgado','Ava','09171230107','111 Willow St','High School G','Inquiry'),
(8,'2025-11-29','Romero','Ethan','09171230108','222 Ash St','High School H','Inquiry'),
(9,'2025-11-29','Ortiz','Isabella','09171230109','333 Fir St','High School I','Inquiry'),
(10,'2025-11-29','Medina','Lucas','09171230110','444 Redwood St','High School J','Inquiry'),
(11,'2025-11-29','Vega','Chloe','09171230111','555 Cypress St','High School K','Inquiry'),
(12,'2025-11-29','Soto','James','09171230112','666 Palm St','High School L','Inquiry'),
(13,'2025-11-29','Molina','Emily','09171230113','777 Magnolia St','High School M','Inquiry'),
(14,'2025-11-29','Juarez','Daniel','09171230114','888 Cherry St','High School N','Inquiry'),
(15,'2025-11-29','Herrera','Grace','09171230115','999 Pine St','High School O','Inquiry'),
(16,'2025-11-30','Cruz','Nathan','09171230116','1010 Acacia St','High School P','Inquiry'),
(17,'2025-11-30','Gonzales','Ella','09171230117','1111 Mahogany St','High School Q','Inquiry'),
(18,'2025-11-30','Lopez','Noah','09171230118','1212 Narra St','High School R','Inquiry'),
(19,'2025-11-30','Ramirez','Luna','09171230119','1313 Yakal St','High School S','Inquiry'),
(20,'2025-11-30','Torres','Jacob','09171230120','1414 Kamagong St','High School T','Inquiry'),
(21,'2025-11-30','Domingo','Isla','09171230121','1515 Molave St','High School U','Inquiry'),
(22,'2025-11-30','Mendoza','Zane','09171230122','1616 Ipil St','High School V','Inquiry'),
(23,'2025-11-30','Salazar','Nina','09171230123','1717 Banaba St','High School W','Inquiry');

/*Table structure for table `visitors` */

DROP TABLE IF EXISTS `visitors`;

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `visit_date` date NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `school_office_name` varchar(100) DEFAULT NULL,
  `purpose` enum('Inquiry','Exam','Visit') DEFAULT 'Visit',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `visitors` */

insert  into `visitors`(`id`,`visit_date`,`last_name`,`first_name`,`contact_number`,`address`,`school_office_name`,`purpose`) values 
(1,'2025-11-29','Smith','John','09171234567','123 Main St','High School A','Visit'),
(2,'2025-11-29','Doe','Jane','09181234567','456 Elm St','High School B','Visit'),
(3,'2025-11-29','Brown','Alice','09191234567','789 Oak St','High School C','Visit'),
(4,'2025-11-29','Taylor','Mike','09201234567','321 Pine St','High School D','Visit'),
(5,'2025-11-29','Lee','Sara','09211234567','654 Cedar St','High School E','Visit'),
(6,'2025-11-29','Garcia','Carlos','09221234567','987 Birch St','High School F','Visit'),
(7,'2025-11-29','Martinez','Emma','09231234567','111 Maple St','High School G','Visit'),
(8,'2025-11-29','Wilson','Liam','09241234567','222 Spruce St','High School H','Visit'),
(9,'2025-11-29','Anderson','Olivia','09251234567','333 Willow St','High School I','Visit'),
(10,'2025-11-29','Thomas','Ethan','09261234567','444 Ash St','High School J','Visit'),
(11,'2025-11-29','Jackson','Sophia','09271234567','555 Fir St','High School K','Visit'),
(12,'2025-11-29','White','Mason','09281234567','666 Redwood St','High School L','Visit'),
(13,'2025-11-29','Harris','Isabella','09291234567','777 Cypress St','High School M','Visit'),
(14,'2025-11-29','Martin','Noah','09301234567','888 Palm St','High School N','Visit'),
(15,'2025-11-29','Thompson','Ava','09311234567','999 Magnolia St','High School O','Visit'),
(16,'2025-11-29','Garcia','Lucas','09321234567','1010 Cherry St','High School P','Visit'),
(17,'2025-11-30','Navarro','Lucas','09361345678','1515 Molave St','High School U','Visit'),
(18,'2025-11-30','Delos Santos','Mia','09371345678','1616 Ipil St','High School V','Visit'),
(19,'2025-11-30','Fernandez','Aiden','09381345678','1717 Banaba St','High School W','Visit'),
(20,'2025-11-30','Castro','Grace','09391345678','1818 Anahaw St','High School X','Visit'),
(21,'2025-11-30','Ramos','Leo','09401345678','1919 Dita St','High School Y','Visit'),
(22,'2025-11-30','Villanueva','Sofia','09411345678','2020 Santol St','High School Z','Visit'),
(23,'2025-11-30','Domingo','Ethan','09421345678','2121 Balete St','High School AA','Visit'),
(24,'2025-11-30','Mendoza','Aria','09431345678','2222 Mabolo St','High School AB','Visit'),
(25,'2025-11-30','Salazar','Ryan','09441345678','2323 Dalanghita St','High School AC','Visit'),
(26,'2025-11-30','Aquino','Ella','09451345678','2424 Lanzones St','High School AD','Visit'),
(27,'2025-11-30','Padilla','Noah','09461345678','2525 Guyabano St','High School AE','Visit'),
(28,'2025-11-30','Gutierrez','Isabella','09471345678','2626 Mangosteen St','High School AF','Visit'),
(29,'2025-11-30','Flores','James','09481345678','2727 Durian St','High School AG','Visit'),
(30,'2025-11-30','Santiago','Olivia','09491345678','2828 Rambutan St','High School AH','Visit'),
(31,'2025-11-30','Silva','Benjamin','09501345678','2929 Langka St','High School AI','Visit'),
(32,'2025-11-30','Rivera','Emma','09511345678','3030 Macopa St','High School AJ','Visit'),
(33,'2025-11-30','Chavez','Daniel','09521345678','3131 Camachile St','High School AK','Visit'),
(34,'2025-11-30','Pascual','Sophia','09531345678','3232 Mansanitas St','High School AL','Visit'),
(35,'2025-11-30','Aguilar','Matthew','09541345678','3333 Tisa St','High School AM','Visit'),
(36,'2025-11-30','Vergara','Hannah','09551345678','3434 Atis St','High School AN','Visit');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
