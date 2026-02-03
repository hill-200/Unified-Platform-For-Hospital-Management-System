-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: localhost    Database: hmisphp
-- ------------------------------------------------------
-- Server version	8.0.41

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
-- Table structure for table `his_accounts`
--

DROP TABLE IF EXISTS `his_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_accounts` (
  `acc_id` int NOT NULL AUTO_INCREMENT,
  `acc_name` varchar(200) DEFAULT NULL,
  `acc_desc` text,
  `acc_type` varchar(200) DEFAULT NULL,
  `acc_number` varchar(200) DEFAULT NULL,
  `acc_amount` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`acc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_accounts`
--

LOCK TABLES `his_accounts` WRITE;
/*!40000 ALTER TABLE `his_accounts` DISABLE KEYS */;
INSERT INTO `his_accounts` VALUES (1,'Individual Retirement Account','<p>IRA&rsquo;s are simply an account where you stash your money for retirement. The concept is pretty simple, your account balance is not taxed UNTIL you withdraw, at which point you pay the taxes there. This allows you to grow your account with interest without taxes taking away from the balance. The net result is you earn more money.</p>','Payable Account','518703294','25000'),(2,'Equity Bank','<p>Find <em>bank account</em> stock <em>images</em> in HD and millions of other royalty-free stock photos, illustrations and vectors in the Shutterstock collection. Thousands of new</p>','Receivable Account','753680912','12566'),(3,'Test Account Name','<p>This is a demo test</p>','Payable Account','620157843','1100');
/*!40000 ALTER TABLE `his_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_admin`
--

DROP TABLE IF EXISTS `his_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_admin` (
  `ad_id` int NOT NULL AUTO_INCREMENT,
  `ad_fname` varchar(200) DEFAULT NULL,
  `ad_lname` varchar(200) DEFAULT NULL,
  `ad_email` varchar(200) DEFAULT NULL,
  `ad_pwd` varchar(200) DEFAULT NULL,
  `ad_dpic` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`ad_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_admin`
--

LOCK TABLES `his_admin` WRITE;
/*!40000 ALTER TABLE `his_admin` DISABLE KEYS */;
INSERT INTO `his_admin` VALUES (1,'System','Administrator','admin@mail.com','4c7f5919e957f354d57243d37f223cf31e9e7181','doc-icon.png');
/*!40000 ALTER TABLE `his_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_assets`
--

DROP TABLE IF EXISTS `his_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_assets` (
  `asst_id` int NOT NULL AUTO_INCREMENT,
  `asst_name` varchar(200) DEFAULT NULL,
  `asst_desc` longtext,
  `asst_vendor` varchar(200) DEFAULT NULL,
  `asst_status` varchar(200) DEFAULT NULL,
  `asst_dept` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`asst_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_assets`
--

LOCK TABLES `his_assets` WRITE;
/*!40000 ALTER TABLE `his_assets` DISABLE KEYS */;
/*!40000 ALTER TABLE `his_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_billings`
--

DROP TABLE IF EXISTS `his_billings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_billings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pat_id` int NOT NULL,
  `pat_number` varchar(200) NOT NULL,
  `bill_number` varchar(200) NOT NULL,
  `payment_mode` enum('Insurance','Cash','Mobile Money','Bank') NOT NULL,
  `insurance_scheme` varchar(200) DEFAULT NULL,
  `insurance_id` varchar(200) DEFAULT NULL,
  `insurance_company` varchar(200) DEFAULT NULL,
  `status` enum('Draft','Pending','Partially Paid','Completed','Cancelled') DEFAULT 'Draft',
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `amount_paid` decimal(10,2) DEFAULT '0.00',
  `balance_due` decimal(10,2) DEFAULT '0.00',
  `bill_items` json NOT NULL,
  `process_stage` enum('Registration','Triage','Consultation','Lab','Pharmacy','Billed') DEFAULT 'Registration',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bill_number` (`bill_number`),
  KEY `pat_id` (`pat_id`),
  CONSTRAINT `his_billings_ibfk_1` FOREIGN KEY (`pat_id`) REFERENCES `his_patients` (`pat_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_billings`
--

LOCK TABLES `his_billings` WRITE;
/*!40000 ALTER TABLE `his_billings` DISABLE KEYS */;
INSERT INTO `his_billings` VALUES (2,13,'46M8W','8SGVK','Insurance','Safaricom','qwerty12','NHIF','Draft',34000.00,10000.00,24000.00,'[{\"category\": \"Laboratory\", \"quantity\": 1, \"item_code\": \"LAB-078\", \"created_at\": \"2025-10-09 09:29:29\", \"unit_price\": 1500, \"description\": \"Laboratory Test Fee\", \"total_price\": 1500, \"service_date\": \"2025-10-09\"}]','Registration','2025-10-09 05:26:05','2025-10-09 06:29:29');
/*!40000 ALTER TABLE `his_billings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_docs`
--

DROP TABLE IF EXISTS `his_docs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_docs` (
  `doc_id` int NOT NULL AUTO_INCREMENT,
  `doc_fname` varchar(200) DEFAULT NULL,
  `doc_lname` varchar(200) DEFAULT NULL,
  `doc_email` varchar(200) DEFAULT NULL,
  `doc_pwd` varchar(200) DEFAULT NULL,
  `doc_dept` varchar(200) DEFAULT NULL,
  `doc_number` varchar(200) DEFAULT NULL,
  `doc_dpic` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`doc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_docs`
--

LOCK TABLES `his_docs` WRITE;
/*!40000 ALTER TABLE `his_docs` DISABLE KEYS */;
INSERT INTO `his_docs` VALUES (5,'Aletha','White','aletha@mail.com','dce0b27ba675df41e9cc07af80ec59c475810824','Laboratory','BKTWQ','defaultimg.jpg'),(6,'Bryan','Arreola','bryan@mail.com','55c3b5386c486feb662a0785f340938f518d547f','Surgery | Theatre','YDS7L','user-default-2-min.png'),(12,'Jessica','Spencer','jessica@mail.com','dce0b27ba675df41e9cc07af80ec59c475810824','Accounting','5VIFT','usric.png');
/*!40000 ALTER TABLE `his_docs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_equipments`
--

DROP TABLE IF EXISTS `his_equipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_equipments` (
  `eqp_id` int NOT NULL AUTO_INCREMENT,
  `eqp_code` varchar(200) DEFAULT NULL,
  `eqp_name` varchar(200) DEFAULT NULL,
  `eqp_vendor` varchar(200) DEFAULT NULL,
  `eqp_desc` longtext,
  `eqp_dept` varchar(200) DEFAULT NULL,
  `eqp_status` varchar(200) DEFAULT NULL,
  `eqp_qty` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`eqp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_equipments`
--

LOCK TABLES `his_equipments` WRITE;
/*!40000 ALTER TABLE `his_equipments` DISABLE KEYS */;
INSERT INTO `his_equipments` VALUES (2,'178640239','TestTubes','Casio','<p>Testtubes are used to perform lab tests--</p>','Laboratory','Functioning','700000'),(3,'052367981','Surgical Robot','Nexus','<p>Surgical Robots aid in surgey process.</p>','Surgical | Theatre','Functioning','100');
/*!40000 ALTER TABLE `his_equipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_laboratory`
--

DROP TABLE IF EXISTS `his_laboratory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_laboratory` (
  `lab_id` int NOT NULL AUTO_INCREMENT,
  `lab_pat_name` varchar(200) DEFAULT NULL,
  `lab_pat_ailment` varchar(200) DEFAULT NULL,
  `lab_pat_number` varchar(200) DEFAULT NULL,
  `lab_pat_tests` longtext,
  `lab_pat_results` longtext,
  `lab_number` varchar(200) DEFAULT NULL,
  `lab_date_rec` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`lab_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_laboratory`
--

LOCK TABLES `his_laboratory` WRITE;
/*!40000 ALTER TABLE `his_laboratory` DISABLE KEYS */;
INSERT INTO `his_laboratory` VALUES (1,'Lorem Ipsum ','Flu','7EW0L','<ul><li><a href=\"https://www.medicalnewstoday.com/articles/179211.php\">Non-steroidal anti-inflammatory drugs</a> (NSAIDs) such as <a href=\"https://www.medicalnewstoday.com/articles/161255.php\">aspirin</a> or ibuprofen can help bring a fever down. These are available to purchase over-the-counter or <a target=\"_blank\" href=\"https://amzn.to/2qp3d0b\">online</a>. However, a mild fever may be helping combat the bacterium or virus that is causing the infection. It may not be ideal to bring it down.</li><li>If the fever has been caused by a bacterial infection, the doctor may prescribe an <a href=\"https://www.medicalnewstoday.com/articles/10278.php\">antibiotic</a>.</li><li>If a fever has been caused by a cold, which is caused by a viral infection, NSAIDs may be used to relieve uncomfortable symptoms. Antibiotics have no effect against viruses and will not be prescribed by your doctor for a viral infection.</li></ul>','<ul><li>If the fever has been caused by a bacterial infection, the doctor may prescribe an <a href=\"https://www.medicalnewstoday.com/articles/10278.php\">antibiotic</a>.</li><li>If a fever has been caused by a cold, which is caused by a viral infection, NSAIDs may be used to relieve uncomfortable symptoms. Antibiotics have no effect against viruses and will not be prescribed by your doctor for a viral infection.</li></ul>','K67PL','2020-01-12 13:32:07'),(2,'Mart Developers','Fever','6P8HJ','<ul><li>Body temperature</li><li>Blood</li><li>Stool</li><li>Urine</li></ul>','<ul><li>Body Temperature 67 Degree Celcious(Abnormal)</li><li>Blood - Malaria Bacterial Tested Postive</li><li>Stool - Mucus tested postive</li><li>Urine -Urea Level were 20% higher than normal</li></ul><p><strong>Fever Tested Positive</strong></p>','9DMN5','2020-01-12 13:41:07'),(3,'John Doe','Malaria','RAV6C','<p><strong>Pain areas: </strong>in the abdomen or muscles</p><p><strong>Whole body: </strong>chills, fatigue, fever, night sweats, shivering, or sweating</p><p><strong>Gastrointestinal: </strong>diarrhoea, nausea, or vomiting</p><p><strong>Also common: </strong>fast heart rate, headache, mental confusion, or pallor</p>','<p><strong>Pain areas: </strong>in the abdomen or muscles -Tested Positive</p><p><strong>Whole body: </strong>chills, fatigue, fever, night sweats, shivering, or sweating - Tested Positive</p><p><strong>Gastrointestinal: </strong>diarrhoea, nausea, or vomiting - Tested Positive</p><p>&nbsp;</p>','90ZNX','2020-01-13 12:31:48'),(4,'Cynthia Connolly','Demo Test','3Z14K','<p>demo demo demo demo</p>','<p>54545</p>','G0VZU','2022-10-20 17:48:05'),(5,'Christine Moore','Demo Test','4TLG0','<ol><li>Test One</li><li>Test Two</li><li>Test Three</li><li>Test Four</li><li>Test Five</li></ol>','<ol><li>Result One</li><li>Result Two</li><li>Result Three</li></ol>','RA4UM','2022-10-22 11:01:11');
/*!40000 ALTER TABLE `his_laboratory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_medical_records`
--

DROP TABLE IF EXISTS `his_medical_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_medical_records` (
  `mdr_id` int NOT NULL AUTO_INCREMENT,
  `mdr_number` varchar(200) DEFAULT NULL,
  `mdr_pat_name` varchar(200) DEFAULT NULL,
  `mdr_pat_adr` varchar(200) DEFAULT NULL,
  `mdr_pat_age` varchar(200) DEFAULT NULL,
  `mdr_pat_ailment` varchar(200) DEFAULT NULL,
  `mdr_pat_number` varchar(200) DEFAULT NULL,
  `mdr_pat_prescr` longtext,
  `mdr_date_rec` timestamp(4) NOT NULL DEFAULT CURRENT_TIMESTAMP(4) ON UPDATE CURRENT_TIMESTAMP(4),
  `mdr_doctor_notes` text,
  `mdr_diagnosis` text,
  `mdr_tests_prescribed` json DEFAULT NULL,
  `mdr_prescription_1` text,
  `mdr_prescription_2` text,
  `mdr_prescription_3` text,
  `mdr_prescription_4` text,
  `mdr_prescription_5` text,
  `mdr_prescription_6` text,
  `mdr_prescription_7` text,
  `mdr_doctor_id` int DEFAULT NULL,
  `mdr_doctor_type` enum('admin','doctor') DEFAULT 'doctor',
  PRIMARY KEY (`mdr_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_medical_records`
--

LOCK TABLES `his_medical_records` WRITE;
/*!40000 ALTER TABLE `his_medical_records` DISABLE KEYS */;
INSERT INTO `his_medical_records` VALUES (2,'MIA9P','Cynthia Connolly','9 Hill Haven Drive','22','Demo Test','3Z14K',NULL,'2022-10-18 17:07:46.7306',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'doctor'),(4,'ZLN0Q','Lawrence Bischof','82 Bryan Street','32','Demo Test','ISL1E','<ol><li>sample</li><li>sampl</li><li>sample</li><li>sample</li></ol>','2022-10-20 17:22:15.7034',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'doctor'),(5,'8H9BP','Hillary Ikwara','Kisii Campus','23','Groin Pains','2WXMA',NULL,'2025-10-11 05:50:32.8064','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','[\"blood_test\", \"urine_test\", \"x_ray\", \"ultrasound\"]','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay','The patient has suffered a severe pneumonia and I recommend immediate treatment. Hahaha!  I want something just like this! ColdPlay',1,'admin'),(6,'3LFAY','Michael White','60 Radford Street','30','Demo Test','DCRI8',NULL,'2025-10-11 07:00:09.0667','Hospital Management System','Hospital Management System','[\"blood_test\", \"ultrasound\", \"ecg\", \"blood_pressure\", \"sugar_test\", \"other\"]','Hospital Management System','Hospital Management System','Hospital Management System','Hospital Management System','Hospital Management System','Hospital Management System','Hospital Management System',NULL,'admin'),(7,'WQGF2','Christine Moore','117 Bleecker Street','28','Demo Test','4TLG0',NULL,'2025-10-11 07:04:40.3268','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','[\"blood_test\", \"urine_test\", \"x_ray\", \"ultrasound\", \"ct_scan\", \"mri\", \"ecg\", \"endoscopy\", \"biopsy\", \"blood_pressure\", \"sugar_test\", \"other\"]','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time','Doctor Examination and Diagnosis Second Time',6,'doctor');
/*!40000 ALTER TABLE `his_medical_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_patient_transfers`
--

DROP TABLE IF EXISTS `his_patient_transfers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_patient_transfers` (
  `t_id` int NOT NULL AUTO_INCREMENT,
  `t_hospital` varchar(200) DEFAULT NULL,
  `t_date` varchar(200) DEFAULT NULL,
  `t_pat_name` varchar(200) DEFAULT NULL,
  `t_pat_number` varchar(200) DEFAULT NULL,
  `t_status` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`t_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_patient_transfers`
--

LOCK TABLES `his_patient_transfers` WRITE;
/*!40000 ALTER TABLE `his_patient_transfers` DISABLE KEYS */;
INSERT INTO `his_patient_transfers` VALUES (1,'Kenyatta National Hospital','2020-01-11','Mart Developers','9KXPM','Success');
/*!40000 ALTER TABLE `his_patient_transfers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_patients`
--

DROP TABLE IF EXISTS `his_patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_patients` (
  `pat_id` int NOT NULL AUTO_INCREMENT,
  `pat_fname` varchar(200) DEFAULT NULL,
  `pat_lname` varchar(200) DEFAULT NULL,
  `pat_dob` varchar(200) DEFAULT NULL,
  `pat_age` varchar(200) DEFAULT NULL,
  `pat_number` varchar(200) DEFAULT NULL,
  `pat_addr` varchar(200) DEFAULT NULL,
  `pat_phone` varchar(200) DEFAULT NULL,
  `pat_type` varchar(200) DEFAULT NULL,
  `pat_date_joined` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `pat_ailment` varchar(200) DEFAULT NULL,
  `pat_discharge_status` varchar(200) DEFAULT NULL,
  `pat_occupation` varchar(200) DEFAULT NULL,
  `guard_fname` varchar(200) DEFAULT NULL,
  `guard_lname` varchar(200) DEFAULT NULL,
  `guard_id` varchar(200) DEFAULT NULL,
  `guard_phone` varchar(200) DEFAULT NULL,
  `kin_phone` varchar(200) DEFAULT NULL,
  `kin_id` varchar(200) DEFAULT NULL,
  `kin_fname` varchar(200) DEFAULT NULL,
  `kin_lname` varchar(200) DEFAULT NULL,
  `pat_gender` varchar(200) DEFAULT NULL,
  `pat_IDCard` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`pat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_patients`
--

LOCK TABLES `his_patients` WRITE;
/*!40000 ALTER TABLE `his_patients` DISABLE KEYS */;
INSERT INTO `his_patients` VALUES (8,'Michael','White','02/02/1992','30','DCRI8','60 Radford Street','1458887854','InPatient','2025-10-08 08:02:26.496419','Demo Test',NULL,'Teacher','Kevin','Wambua','36784556','0789345623','0734561232','40567896','Elvis','Wanjala',NULL,NULL),(9,'Lawrence','Bischof','01/19/1990','32','ISL1E','82 Bryan Street','7412225698','InPatient','2025-10-08 08:04:16.759758','Demo Test',NULL,'Civil Engineer','Alvin','Kisika','36889546','0749745633','0732565236','40547896','Allan','Okello',NULL,NULL),(10,'Cynthia','Connolly','10/11/2000','22','3Z14K','9 Hill Haven Drive','1478885458','InPatient','2025-10-08 08:06:32.708059','Demo Test',NULL,'Accountant','Oscar','Bakubwa','37879546','0745775833','0732523436','41577846','Brian','Imwene',NULL,NULL),(11,'Helen','Macdougall','01/01/1980','42','KU8W4','28 Holly Street','1458889655','OutPatient','2025-10-08 08:08:26.467248','Test Test',NULL,'Truck Driver','Peter','Odong','36979576','0725383435','0723973246','39547826','Willard','Torach',NULL,NULL),(12,'Christine','Moore','11/06/1994','28','4TLG0','117 Bleecker Street','7412569698','InPatient','2025-10-08 08:10:57.906477','Demo Test',NULL,'Police Commander','Waver','Kamau','35947676','0736394546','0734104346','42547856','Biden','Kaluma',NULL,NULL),(13,'Hillary','Ikwara','02/05/2002','23','46M8W','Kisii Campus','0111658348','InPatient','2025-10-09 04:41:56.339410','Groin Pains',NULL,'Computer Science','Florence','Akiru','34567898','0725646381','0768564532','40456789','Esther','Kiboi','Male','41408474'),(14,'Hillary','Ikwara','02/05/2002','23','2WXMA','Kisii Campus','0111658348','OutPatient','2025-10-10 05:42:22.309398','Groin Pains',NULL,'Computer Science','Hillary','Ikwara','34567898','0725646381','0768564532','40456789','Hillary','Ikwara','Male','41408474');
/*!40000 ALTER TABLE `his_patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_payrolls`
--

DROP TABLE IF EXISTS `his_payrolls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_payrolls` (
  `pay_id` int NOT NULL AUTO_INCREMENT,
  `pay_number` varchar(200) DEFAULT NULL,
  `pay_doc_name` varchar(200) DEFAULT NULL,
  `pay_doc_number` varchar(200) DEFAULT NULL,
  `pay_doc_email` varchar(200) DEFAULT NULL,
  `pay_emp_salary` varchar(200) DEFAULT NULL,
  `pay_date_generated` timestamp(4) NOT NULL DEFAULT CURRENT_TIMESTAMP(4) ON UPDATE CURRENT_TIMESTAMP(4),
  `pay_status` varchar(200) DEFAULT NULL,
  `pay_descr` longtext,
  PRIMARY KEY (`pay_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_payrolls`
--

LOCK TABLES `his_payrolls` WRITE;
/*!40000 ALTER TABLE `his_payrolls` DISABLE KEYS */;
INSERT INTO `his_payrolls` VALUES (2,'HUT1B','Henry Doe','N8TI0','henryd@hms.org','7555','2022-10-20 17:14:18.3708','Paid','<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras dapibus. Vivamus elementum semper nisi. Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a,</p>'),(3,'T294L','Bryan Arreola','YDS7L','bryan@mail.com','15500','2022-10-20 17:14:50.5588',NULL,'<p>demo demo demo demo demo</p>'),(4,'3UOXY','Jessica Spencer','5VIFT','jessica@mail.com','4150','2022-10-22 11:04:36.9626',NULL,'<p>This is a demo payroll description for test!!</p>');
/*!40000 ALTER TABLE `his_payrolls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_pharmaceuticals`
--

DROP TABLE IF EXISTS `his_pharmaceuticals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_pharmaceuticals` (
  `phar_id` int NOT NULL AUTO_INCREMENT,
  `phar_name` varchar(200) DEFAULT NULL,
  `phar_bcode` varchar(200) DEFAULT NULL,
  `phar_desc` longtext,
  `phar_qty` varchar(200) DEFAULT NULL,
  `phar_cat` varchar(200) DEFAULT NULL,
  `phar_vendor` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`phar_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_pharmaceuticals`
--

LOCK TABLES `his_pharmaceuticals` WRITE;
/*!40000 ALTER TABLE `his_pharmaceuticals` DISABLE KEYS */;
INSERT INTO `his_pharmaceuticals` VALUES (1,'Paracetamol','134057629','<ul><li><strong>Paracetamol</strong>, also known as <strong>acetaminophen</strong> and <strong>APAP</strong>, is a medication used to treat <a href=\"https://en.wikipedia.org/wiki/Pain\">pain</a> and <a href=\"https://en.wikipedia.org/wiki/Fever\">fever</a>. It is typically used for mild to moderate pain relief. There is mixed evidence for its use to relieve fever in children.&nbsp; It is often sold in combination with other medications, such as in many <a href=\"https://en.wikipedia.org/wiki/Cold_medication\">cold medications</a> Paracetamol is also used for severe pain, such as <a href=\"https://en.wikipedia.org/wiki/Cancer_pain\">cancer pain</a> and pain after surgery, in combination with <a href=\"https://en.wikipedia.org/wiki/Opioid_analgesic\">opioid pain medication</a>. It is typically used either by mouth or <a href=\"https://en.wikipedia.org/wiki/Rectally\">rectally</a>, but is also available by <a href=\"https://en.wikipedia.org/wiki/Intravenous\">injection into a vein</a>. Effects last between two and four hours.</li><li>Paracetamol is generally safe at recommended doses.The recommended maximum daily dose for an adult is three to four grams. Higher doses may lead to toxicity, including <a href=\"https://en.wikipedia.org/wiki/Liver_failure\">liver failure</a> Serious skin rashes may rarely occur. It appears to be safe during <a href=\"https://en.wikipedia.org/wiki/Pregnancy\">pregnancy</a> and when <a href=\"https://en.wikipedia.org/wiki/Breastfeeding\">breastfeeding</a>.In those with liver disease, it may still be used, but in lower doses. It is classified as a mild <a href=\"https://en.wikipedia.org/wiki/Analgesic\">analgesic</a>. It does not have significant <a href=\"https://en.wikipedia.org/wiki/Anti-inflammatory\">anti-inflammatory</a> activity. How it works is not entirely clear.</li><li>Paracetamol was first made in 1877. It is the most commonly used medication for pain and fever in both the United States and Europe. It is on the <a href=\"https://en.wikipedia.org/wiki/World_Health_Organization%27s_List_of_Essential_Medicines\">World Health Organization&#39;s List of Essential Medicines</a>, the safest and most effective medicines needed in a <a href=\"https://en.wikipedia.org/wiki/Health_system\">health system</a>.<a href=\"https://en.wikipedia.org/wiki/Paracetamol#cite_note-WHO21st-24\">[24]</a> Paracetamol is available as a <a href=\"https://en.wikipedia.org/wiki/Generic_medication\">generic medication</a> with trade names including <a href=\"https://en.wikipedia.org/wiki/Tylenol_(brand)\">Tylenol</a> and <a href=\"https://en.wikipedia.org/wiki/Panadol_(brand)\">Panadol</a>, among others.The wholesale price in the <a href=\"https://en.wikipedia.org/wiki/Developing_world\">developing world</a> is less than US$0.01 per dose. In the United States, it costs about US$0.04 per dose. In 2019, it was the 17th most prescribed medication in the United States, with more than 29&nbsp;million prescriptions.</li></ul>','500','Antipyretics','Dawa Limited Kenya'),(2,'Aspirin','452760813','<ul><li><strong>Aspirin</strong>, also known as <strong>acetylsalicylic acid</strong> (<strong>ASA</strong>), is a <a href=\"https://en.wikipedia.org/wiki/Medication\">medication</a> used to reduce <a href=\"https://en.wikipedia.org/wiki/Pain\">pain</a>, <a href=\"https://en.wikipedia.org/wiki/Fever\">fever</a>, or <a href=\"https://en.wikipedia.org/wiki/Inflammation\">inflammation</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Specific inflammatory conditions which aspirin is used to treat include <a href=\"https://en.wikipedia.org/wiki/Kawasaki_disease\">Kawasaki disease</a>, <a href=\"https://en.wikipedia.org/wiki/Pericarditis\">pericarditis</a>, and <a href=\"https://en.wikipedia.org/wiki/Rheumatic_fever\">rheumatic fever</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Aspirin given shortly after a <a href=\"https://en.wikipedia.org/wiki/Myocardial_infarction\">heart attack</a> decreases the risk of death.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Aspirin is also used long-term to help prevent further heart attacks, <a href=\"https://en.wikipedia.org/wiki/Ischaemic_stroke\">ischaemic strokes</a>, and <a href=\"https://en.wikipedia.org/wiki/Thrombus\">blood clots</a> in people at high risk.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> It may also decrease the risk of certain types of <a href=\"https://en.wikipedia.org/wiki/Cancer\">cancer</a>, particularly <a href=\"https://en.wikipedia.org/wiki/Colorectal_cancer\">colorectal cancer</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-6\">[6]</a> For pain or fever, effects typically begin within 30 minutes.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Aspirin is a <a href=\"https://en.wikipedia.org/wiki/Nonsteroidal_anti-inflammatory_drug\">nonsteroidal anti-inflammatory drug</a> (NSAID) and works similarly to other NSAIDs but also suppresses the normal functioning of <a href=\"https://en.wikipedia.org/wiki/Platelet\">platelets</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a></li><li>One common <a href=\"https://en.wikipedia.org/wiki/Adverse_effect\">adverse effect</a> is an <a href=\"https://en.wikipedia.org/wiki/Upset_stomach\">upset stomach</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> More significant side effects include <a href=\"https://en.wikipedia.org/wiki/Stomach_ulcer\">stomach ulcers</a>, <a href=\"https://en.wikipedia.org/wiki/Stomach_bleeding\">stomach bleeding</a>, and worsening <a href=\"https://en.wikipedia.org/wiki/Asthma\">asthma</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Bleeding risk is greater among those who are older, drink <a href=\"https://en.wikipedia.org/wiki/Alcohol_(drug)\">alcohol</a>, take other NSAIDs, or are on other <a href=\"https://en.wikipedia.org/wiki/Anticoagulants\">blood thinners</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> Aspirin is not recommended in the last part of <a href=\"https://en.wikipedia.org/wiki/Pregnancy\">pregnancy</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> It is not generally recommended in children with <a href=\"https://en.wikipedia.org/wiki/Infection\">infections</a> because of the risk of <a href=\"https://en.wikipedia.org/wiki/Reye_syndrome\">Reye syndrome</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a> High doses may result in <a href=\"https://en.wikipedia.org/wiki/Tinnitus\">ringing in the ears</a>.<a href=\"https://en.wikipedia.org/wiki/Aspirin#cite_note-AHSF2016-5\">[5]</a></li></ul>','500','Analgesics','Cosmos Kenya Limited'),(3,'Test Pharma','465931288','<p>This is a demo test.&nbsp;This is a demo test.&nbsp;This is a demo test.</p>','36','Antibiotics','Cosmos Pharmaceutical Limited');
/*!40000 ALTER TABLE `his_pharmaceuticals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_pharmaceuticals_categories`
--

DROP TABLE IF EXISTS `his_pharmaceuticals_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_pharmaceuticals_categories` (
  `pharm_cat_id` int NOT NULL AUTO_INCREMENT,
  `pharm_cat_name` varchar(200) DEFAULT NULL,
  `pharm_cat_vendor` varchar(200) DEFAULT NULL,
  `pharm_cat_desc` longtext,
  PRIMARY KEY (`pharm_cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_pharmaceuticals_categories`
--

LOCK TABLES `his_pharmaceuticals_categories` WRITE;
/*!40000 ALTER TABLE `his_pharmaceuticals_categories` DISABLE KEYS */;
INSERT INTO `his_pharmaceuticals_categories` VALUES (1,'Antipyretics','Cosmos Kenya Limited','<ul><li>An <strong>antipyretic</strong> (<a href=\"https://en.wikipedia.org/wiki/Help:IPA/English\">/ËŒ&aelig;ntipaÉªËˆrÉ›tÉªk/</a>, from <em>anti-</em> &#39;against&#39; and <em><a href=\"https://en.wiktionary.org/wiki/pyretic\">pyretic</a></em> &#39;feverish&#39;) is a substance that reduces <a href=\"https://en.wikipedia.org/wiki/Fever\">fever</a>. Antipyretics cause the <a href=\"https://en.wikipedia.org/wiki/Hypothalamus\">hypothalamus</a> to override a <a href=\"https://en.wikipedia.org/wiki/Prostaglandin\">prostaglandin</a>-induced increase in <a href=\"https://en.wikipedia.org/wiki/Thermoregulation\">temperature</a>. The body then works to lower the temperature, which results in a reduction in fever.</li><li>Most antipyretic medications have other purposes. The most common antipyretics in the United States are <a href=\"https://en.wikipedia.org/wiki/Ibuprofen\">ibuprofen</a> and <a href=\"https://en.wikipedia.org/wiki/Aspirin\">aspirin</a>, which are <a href=\"https://en.wikipedia.org/wiki/Nonsteroidal_anti-inflammatory_drugs\">nonsteroidal anti-inflammatory drugs</a> (NSAIDs) used primarily as <a href=\"https://en.wikipedia.org/wiki/Analgesics\">analgesics</a> (pain relievers), but which also have antipyretic properties; and <a href=\"https://en.wikipedia.org/wiki/Acetaminophen\">acetaminophen</a> (paracetamol), an analgesic with weak anti-inflammatory properties.<a href=\"https://en.wikipedia.org/wiki/Antipyretic#cite_note-2\">[2]</a></li></ul>'),(2,'Analgesics','Dawa Limited Kenya','<ul><li><p>An <strong>analgesic</strong> or <strong>painkiller</strong> is any member of the group of <a href=\"https://en.wikipedia.org/wiki/Pharmaceutical_drug\">drugs</a> used to achieve analgesia, relief from <a href=\"https://en.wikipedia.org/wiki/Pain\">pain</a>.</p><p>Analgesic drugs act in various ways on the <a href=\"https://en.wikipedia.org/wiki/Peripheral_nervous_system\">peripheral</a> and <a href=\"https://en.wikipedia.org/wiki/Central_nervous_system\">central</a> nervous systems. They are distinct from <a href=\"https://en.wikipedia.org/wiki/Anesthetic\">anesthetics</a>, which temporarily affect, and in some instances completely eliminate, <a href=\"https://en.wikipedia.org/wiki/Sense\">sensation</a>. Analgesics include <a href=\"https://en.wikipedia.org/wiki/Paracetamol\">paracetamol</a> (known in North America as <a href=\"https://en.wikipedia.org/wiki/Acetaminophen\">acetaminophen</a> or simply APAP), the <a href=\"https://en.wikipedia.org/wiki/Nonsteroidal_anti-inflammatory_drug\">nonsteroidal anti-inflammatory drugs</a> (NSAIDs) such as the <a href=\"https://en.wikipedia.org/wiki/Salicylate\">salicylates</a>, and <a href=\"https://en.wikipedia.org/wiki/Opioid\">opioid</a> drugs such as <a href=\"https://en.wikipedia.org/wiki/Morphine\">morphine</a> and <a href=\"https://en.wikipedia.org/wiki/Oxycodone\">oxycodone</a>.</p></li></ul>'),(3,'Antibiotics','Cosmos Kenya Limited','<p>Antibiotics</p>');
/*!40000 ALTER TABLE `his_pharmaceuticals_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_prescriptions`
--

DROP TABLE IF EXISTS `his_prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_prescriptions` (
  `pres_id` int NOT NULL AUTO_INCREMENT,
  `pres_pat_name` varchar(200) DEFAULT NULL,
  `pres_pat_age` varchar(200) DEFAULT NULL,
  `pres_pat_number` varchar(200) DEFAULT NULL,
  `pres_number` varchar(200) DEFAULT NULL,
  `pres_pat_addr` varchar(200) DEFAULT NULL,
  `pres_pat_type` varchar(200) DEFAULT NULL,
  `pres_date` timestamp(4) NOT NULL DEFAULT CURRENT_TIMESTAMP(4) ON UPDATE CURRENT_TIMESTAMP(4),
  `pres_pat_ailment` varchar(200) DEFAULT NULL,
  `pres_ins` longtext,
  PRIMARY KEY (`pres_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_prescriptions`
--

LOCK TABLES `his_prescriptions` WRITE;
/*!40000 ALTER TABLE `his_prescriptions` DISABLE KEYS */;
INSERT INTO `his_prescriptions` VALUES (3,'Mart Developers','23','6P8HJ','J9DC6','127001 LocalHost','InPatient','2020-01-11 12:32:39.6963','Fever','<ul><li><a href=\"https://www.medicalnewstoday.com/articles/179211.php\">Non-steroidal anti-inflammatory drugs</a> (NSAIDs) such as <a href=\"https://www.medicalnewstoday.com/articles/161255.php\">aspirin</a> or ibuprofen can help bring a fever down. These are available to purchase over-the-counter or <a target=\"_blank\" href=\"https://amzn.to/2qp3d0b\">online</a>. However, a mild fever may be helping combat the bacterium or virus that is causing the infection. It may not be ideal to bring it down.</li><li>If the fever has been caused by a bacterial infection, the doctor may prescribe an <a href=\"https://www.medicalnewstoday.com/articles/10278.php\">antibiotic</a>.</li><li>If a fever has been caused by a cold, which is caused by a viral infection, NSAIDs may be used to relieve uncomfortable symptoms. Antibiotics have no effect against viruses and will not be prescribed by your doctor for a viral infection.</li></ul>'),(4,'John Doe','30','RAV6C','HZQ8J','12 900 NYE','OutPatient','2020-01-11 13:08:46.7368','Malaria','<ul><li>Combination of atovaquone and proguanil (Malarone)</li><li>Quinine sulfate (Qualaquin) with doxycycline (Vibramycin, Monodox, others)</li><li>Mefloquine.</li><li>Primaquine phosphate.</li></ul>'),(5,'Lorem Ipsum','10','7EW0L','HQC3D','12 9001 Machakos','OutPatient','2020-01-13 12:19:30.3702','Flu','<ul><li><a href=\"https://www.google.com/search?client=firefox-b-e&amp;sxsrf=ACYBGNRW3vlJoag6iJInWVOTtTG_HUTedA:1578917913108&amp;q=flu+decongestant&amp;stick=H4sIAAAAAAAAAOMQFeLQz9U3SK5MTlbiBLGMktNzcnYxMRosYhVIyylVSElNzs9LTy0uScwrAQBMMnd5LgAAAA&amp;sa=X&amp;ved=2ahUKEwjRhNzKx4DnAhUcBGMBHYs1A24Q0EAwFnoECAwQHw\">Decongestant</a></li><li>Relieves nasal congestion, swelling and runny nose.</li><li><a href=\"https://www.google.com/search?client=firefox-b-e&amp;sxsrf=ACYBGNRW3vlJoag6iJInWVOTtTG_HUTedA:1578917913108&amp;q=flu+cough+medicine&amp;stick=H4sIAAAAAAAAAOMQFeLQz9U3SK5MTlbiBLEM89IsLHYxMRosYhVKyylVSM4vTc9QyE1NyUzOzEsFAA_gu9IwAAAA&amp;sa=X&amp;ved=2ahUKEwjRhNzKx4DnAhUcBGMBHYs1A24Q0EAwFnoECAwQIA\">Cough medicine</a></li><li>Blocks the cough reflex. Some may thin and loosen mucus, making it easier to clear from the airways.</li><li><a href=\"https://www.google.com/search?client=firefox-b-e&amp;sxsrf=ACYBGNRW3vlJoag6iJInWVOTtTG_HUTedA:1578917913108&amp;q=flu+nonsteroidal+anti-inflammatory+drug&amp;stick=H4sIAAAAAAAAAOMQFeLQz9U3SK5MTlYCs0yzCit3MTEaLGJVT8spVcjLzysuSS3Kz0xJzFFIzCvJ1M3MS8tJzM1NLMkvqlRIKSpNBwByUiYhRAAAAA&amp;sa=X&amp;ved=2ahUKEwjRhNzKx4DnAhUcBGMBHYs1A24Q0EAwFnoECAwQIQ\">Nonsteroidal anti-inflammatory drug</a></li><li>Relieves pain, decreases inflammation and reduces fever.</li><li><a href=\"https://www.google.com/search?client=firefox-b-e&amp;sxsrf=ACYBGNRW3vlJoag6iJInWVOTtTG_HUTedA:1578917913108&amp;q=flu+analgesic&amp;stick=H4sIAAAAAAAAAOMQFeLQz9U3SK5MTlZiB7EqDSx3MTEaLGLlTcspVUjMS8xJTy3OTAYAbecS9ikAAAA&amp;sa=X&amp;ved=2ahUKEwjRhNzKx4DnAhUcBGMBHYs1A24Q0EAwFnoECAwQIg\">Analgesic</a></li><li>Relieves pain.</li><li><a href=\"https://www.google.com/search?client=firefox-b-e&amp;sxsrf=ACYBGNRW3vlJoag6iJInWVOTtTG_HUTedA:1578917913108&amp;q=flu+antiviral+drug&amp;stick=H4sIAAAAAAAAAOMQFeLQz9U3SK5MTlYCs1KMC0x2MTEaLGIVSsspVUjMK8ksyyxKzFFIKSpNBwDBFxlOLwAAAA&amp;sa=X&amp;ved=2ahUKEwjRhNzKx4DnAhUcBGMBHYs1A24Q0EAwFnoECAwQIw\">Antiviral drug</a></li><li>Reduces viruses&#39; ability to replicate.</li></ul>'),(6,'Christine Moore','28','4TLG0','09Y2P','117 Bleecker Street','InPatient','2022-10-22 10:57:10.7496','Demo Test','<ol><li>This is a demo prescription.</li><li>This is a second demo prescription.</li><li>And this one&#39;s third!</li></ol>');
/*!40000 ALTER TABLE `his_prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_pwdresets`
--

DROP TABLE IF EXISTS `his_pwdresets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_pwdresets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_pwdresets`
--

LOCK TABLES `his_pwdresets` WRITE;
/*!40000 ALTER TABLE `his_pwdresets` DISABLE KEYS */;
/*!40000 ALTER TABLE `his_pwdresets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_surgery`
--

DROP TABLE IF EXISTS `his_surgery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_surgery` (
  `s_id` int NOT NULL AUTO_INCREMENT,
  `s_number` varchar(200) DEFAULT NULL,
  `s_doc` varchar(200) DEFAULT NULL,
  `s_pat_number` varchar(200) DEFAULT NULL,
  `s_pat_name` varchar(200) DEFAULT NULL,
  `s_pat_ailment` varchar(200) DEFAULT NULL,
  `s_pat_date` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `s_pat_status` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`s_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_surgery`
--

LOCK TABLES `his_surgery` WRITE;
/*!40000 ALTER TABLE `his_surgery` DISABLE KEYS */;
INSERT INTO `his_surgery` VALUES (2,'8KQWD','Martin Mbithi','RAV6C','John Doe','Malaria','2020-01-13 08:50:10.649889','Successful'),(3,'7K18R','Bryan Arreola','3Z14K','Cynthia Connolly','Demo Test','2022-10-18 17:26:44.053571','Successful'),(4,'ECF62','Bryan Arreola','4TLG0','Christine Moore','Demo Test','2022-10-22 11:03:33.765255','Successful');
/*!40000 ALTER TABLE `his_surgery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_vendor`
--

DROP TABLE IF EXISTS `his_vendor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_vendor` (
  `v_id` int NOT NULL AUTO_INCREMENT,
  `v_number` varchar(200) DEFAULT NULL,
  `v_name` varchar(200) DEFAULT NULL,
  `v_adr` varchar(200) DEFAULT NULL,
  `v_mobile` varchar(200) DEFAULT NULL,
  `v_email` varchar(200) DEFAULT NULL,
  `v_phone` varchar(200) DEFAULT NULL,
  `v_desc` longtext,
  PRIMARY KEY (`v_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_vendor`
--

LOCK TABLES `his_vendor` WRITE;
/*!40000 ALTER TABLE `his_vendor` DISABLE KEYS */;
INSERT INTO `his_vendor` VALUES (1,'6ISKC','Cosmos Pharmaceutical Limited','P.O. Box 41433, GPO 00100 Nairobi, Kenya','','info@cosmospharmaceuticallimited.com','+254(20)550700-9','<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras dapibus. Vivamus elementum semper nisi. Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum. Aenean imperdiet. Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc, blandit vel, luctus pulvinar, hendrerit id, lorem. Maecenas nec odio et ante tincidunt tempus. Donec vitae sapien ut libero venenatis faucibus. Nullam quis ante. Etiam sit amet orci eget eros faucibus tincidunt. Duis leo. Sed fringilla mauris sit amet nibh. Donec sodales sagittis magna. Sed consequat, leo eget bibendum sodales, augue velit cursus nunc,</p>');
/*!40000 ALTER TABLE `his_vendor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `his_vitals`
--

DROP TABLE IF EXISTS `his_vitals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `his_vitals` (
  `vit_id` int NOT NULL AUTO_INCREMENT,
  `vit_number` varchar(200) DEFAULT NULL,
  `vit_pat_number` varchar(200) DEFAULT NULL,
  `vit_bodytemp` varchar(200) DEFAULT NULL,
  `vit_heartpulse` varchar(200) DEFAULT NULL,
  `vit_resprate` varchar(200) DEFAULT NULL,
  `vit_bloodpress` varchar(200) DEFAULT NULL,
  `vit_daterec` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `vit_pat_id` int DEFAULT NULL,
  PRIMARY KEY (`vit_id`),
  KEY `vit_pat_id` (`vit_pat_id`),
  CONSTRAINT `his_vitals_ibfk_1` FOREIGN KEY (`vit_pat_id`) REFERENCES `his_patients` (`pat_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `his_vitals`
--

LOCK TABLES `his_vitals` WRITE;
/*!40000 ALTER TABLE `his_vitals` DISABLE KEYS */;
INSERT INTO `his_vitals` VALUES (3,'1KB9V','3Z14K','38','77','12','90/60','2022-10-18 17:10:16.904915',NULL),(4,'ELYOM','BKTWQ','38','88','12','110/80','2022-10-18 01:49:55.814783',NULL),(5,'AL0J8','YDS7L','36','72','15','90/60','2022-10-18 17:42:17.500662',NULL),(6,'MS2OJ','4TLG0','37','70','15','120/80','2022-10-22 11:01:52.148658',NULL),(7,'3OV86','46M8W','36.5','72','20','120/80','2025-10-09 09:26:11.360943',13);
/*!40000 ALTER TABLE `his_vitals` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-11 10:54:00
