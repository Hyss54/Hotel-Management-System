-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: hotel_management
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `event` varchar(255) NOT NULL,
  `auditable_type` varchar(255) DEFAULT NULL,
  `auditable_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `url` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,'created','App\\Models\\User',1,NULL,'{\"email\":\"admin@goldplushotel.com\",\"name\":\"System Administrator\",\"department_id\":6,\"is_active\":true,\"phone\":\"+256700000000\",\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":1}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(2,NULL,'created','App\\Models\\RoomType',1,NULL,'{\"name\":\"Executive Deluxe\",\"description\":\"Our premium suite with all-inclusive amenities\",\"price_per_night\":\"250.00\",\"max_guests\":4,\"amenities\":[\"King Bed\",\"Jacuzzi\",\"Mini Bar\",\"City View\",\"AC\",\"WiFi\",\"Smart TV\",\"Lounge\"],\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":1}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(3,NULL,'created','App\\Models\\RoomType',2,NULL,'{\"name\":\"Deluxe\",\"description\":\"Spacious and elegant room with premium comfort\",\"price_per_night\":\"150.00\",\"max_guests\":3,\"amenities\":[\"Queen Bed\",\"Bathtub\",\"Mini Fridge\",\"AC\",\"WiFi\",\"Smart TV\"],\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":2}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(4,NULL,'created','App\\Models\\RoomType',3,NULL,'{\"name\":\"Standard\",\"description\":\"Comfortable and affordable accommodation\",\"price_per_night\":\"80.00\",\"max_guests\":2,\"amenities\":[\"Double Bed\",\"Shower\",\"AC\",\"WiFi\",\"TV\"],\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":3}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(5,NULL,'created','App\\Models\\Room',1,NULL,'{\"room_number\":\"101\",\"room_type_id\":3,\"floor\":1,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":1}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(6,NULL,'created','App\\Models\\Room',2,NULL,'{\"room_number\":\"102\",\"room_type_id\":3,\"floor\":1,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":2}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(7,NULL,'created','App\\Models\\Room',3,NULL,'{\"room_number\":\"103\",\"room_type_id\":3,\"floor\":1,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":3}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(8,NULL,'created','App\\Models\\Room',4,NULL,'{\"room_number\":\"104\",\"room_type_id\":3,\"floor\":1,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":4}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(9,NULL,'created','App\\Models\\Room',5,NULL,'{\"room_number\":\"105\",\"room_type_id\":3,\"floor\":1,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":5}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(10,NULL,'created','App\\Models\\Room',6,NULL,'{\"room_number\":\"201\",\"room_type_id\":2,\"floor\":2,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":6}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(11,NULL,'created','App\\Models\\Room',7,NULL,'{\"room_number\":\"202\",\"room_type_id\":2,\"floor\":2,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":7}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(12,NULL,'created','App\\Models\\Room',8,NULL,'{\"room_number\":\"203\",\"room_type_id\":2,\"floor\":2,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":8}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(13,NULL,'created','App\\Models\\Room',9,NULL,'{\"room_number\":\"204\",\"room_type_id\":2,\"floor\":2,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":9}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(14,NULL,'created','App\\Models\\Room',10,NULL,'{\"room_number\":\"205\",\"room_type_id\":2,\"floor\":2,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":10}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(15,NULL,'created','App\\Models\\Room',11,NULL,'{\"room_number\":\"301\",\"room_type_id\":1,\"floor\":3,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":11}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(16,NULL,'created','App\\Models\\Room',12,NULL,'{\"room_number\":\"302\",\"room_type_id\":1,\"floor\":3,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":12}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(17,NULL,'created','App\\Models\\Room',13,NULL,'{\"room_number\":\"303\",\"room_type_id\":1,\"floor\":3,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":13}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(18,NULL,'created','App\\Models\\Room',14,NULL,'{\"room_number\":\"304\",\"room_type_id\":1,\"floor\":3,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":14}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12'),(19,NULL,'created','App\\Models\\Room',15,NULL,'{\"room_number\":\"305\",\"room_type_id\":1,\"floor\":3,\"updated_at\":\"2026-09-30T01:02:12.000000Z\",\"created_at\":\"2026-09-30T01:02:12.000000Z\",\"id\":15}','http://localhost','127.0.0.1','Symfony','2026-09-30 08:02:12','2026-09-30 08:02:12');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bar_items`
--

DROP TABLE IF EXISTS `bar_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bar_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bar_items_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bar_items`
--

LOCK TABLES `bar_items` WRITE;
/*!40000 ALTER TABLE `bar_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `bar_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bar_order_items`
--

DROP TABLE IF EXISTS `bar_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bar_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bar_order_id` bigint(20) unsigned NOT NULL,
  `bar_item_id` bigint(20) unsigned DEFAULT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bar_order_items_bar_order_id_foreign` (`bar_order_id`),
  KEY `bar_order_items_bar_item_id_foreign` (`bar_item_id`),
  CONSTRAINT `bar_order_items_bar_item_id_foreign` FOREIGN KEY (`bar_item_id`) REFERENCES `bar_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bar_order_items_bar_order_id_foreign` FOREIGN KEY (`bar_order_id`) REFERENCES `bar_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bar_order_items`
--

LOCK TABLES `bar_order_items` WRITE;
/*!40000 ALTER TABLE `bar_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `bar_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bar_orders`
--

DROP TABLE IF EXISTS `bar_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bar_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','served','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bar_orders_order_number_unique` (`order_number`),
  KEY `bar_orders_booking_id_foreign` (`booking_id`),
  KEY `bar_orders_customer_id_foreign` (`customer_id`),
  KEY `bar_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `bar_orders_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bar_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bar_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bar_orders`
--

LOCK TABLES `bar_orders` WRITE;
/*!40000 ALTER TABLE `bar_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `bar_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bills`
--

DROP TABLE IF EXISTS `bills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bills` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bill_number` varchar(255) NOT NULL,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `room_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `kitchen_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `laundry_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bar_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `other_charges` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','issued','partial','paid','cancelled') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bills_bill_number_unique` (`bill_number`),
  KEY `bills_booking_id_foreign` (`booking_id`),
  KEY `bills_customer_id_foreign` (`customer_id`),
  KEY `bills_created_by_foreign` (`created_by`),
  CONSTRAINT `bills_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bills_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bills_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bills`
--

LOCK TABLES `bills` WRITE;
/*!40000 ALTER TABLE `bills` DISABLE KEYS */;
/*!40000 ALTER TABLE `bills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `checked_out_at` timestamp NULL DEFAULT NULL,
  `nights` int(11) NOT NULL DEFAULT 1,
  `room_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `adults` int(11) NOT NULL DEFAULT 1,
  `children` int(11) NOT NULL DEFAULT 0,
  `status` enum('reserved','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'reserved',
  `special_requests` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_number_unique` (`booking_number`),
  KEY `bookings_customer_id_foreign` (`customer_id`),
  KEY `bookings_room_id_foreign` (`room_id`),
  KEY `bookings_created_by_foreign` (`created_by`),
  CONSTRAINT `bookings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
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
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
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
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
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
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('individual','organization') NOT NULL DEFAULT 'individual',
  `organization_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `id_number` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_organization_id_foreign` (`organization_id`),
  CONSTRAINT `customers_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Front Desk',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11'),(2,'Kitchen',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11'),(3,'Laundry',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11'),(4,'Housekeeping',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11'),(5,'Bar',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11'),(6,'Management',NULL,1,'2026-09-30 08:02:11','2026-09-30 08:02:11');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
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
-- Table structure for table `housekeeping_tasks`
--

DROP TABLE IF EXISTS `housekeeping_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `housekeeping_tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `task_type` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeeping_tasks_room_id_foreign` (`room_id`),
  KEY `housekeeping_tasks_assigned_to_foreign` (`assigned_to`),
  KEY `housekeeping_tasks_created_by_foreign` (`created_by`),
  CONSTRAINT `housekeeping_tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `housekeeping_tasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `housekeeping_tasks_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `housekeeping_tasks`
--

LOCK TABLES `housekeeping_tasks` WRITE;
/*!40000 ALTER TABLE `housekeeping_tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `housekeeping_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `incidents`
--

DROP TABLE IF EXISTS `incidents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `incidents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `severity` varchar(255) NOT NULL DEFAULT 'medium',
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `reported_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incidents_booking_id_foreign` (`booking_id`),
  KEY `incidents_room_id_foreign` (`room_id`),
  KEY `incidents_customer_id_foreign` (`customer_id`),
  KEY `incidents_reported_by_foreign` (`reported_by`),
  CONSTRAINT `incidents_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `incidents_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `incidents_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `incidents_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `incidents`
--

LOCK TABLES `incidents` WRITE;
/*!40000 ALTER TABLE `incidents` DISABLE KEYS */;
/*!40000 ALTER TABLE `incidents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_transactions`
--

DROP TABLE IF EXISTS `inventory_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `laundry_item_id` bigint(20) unsigned NOT NULL,
  `from_department_id` bigint(20) unsigned DEFAULT NULL,
  `to_department_id` bigint(20) unsigned DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `transaction_type` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_transactions_laundry_item_id_foreign` (`laundry_item_id`),
  KEY `inventory_transactions_from_department_id_foreign` (`from_department_id`),
  KEY `inventory_transactions_to_department_id_foreign` (`to_department_id`),
  KEY `inventory_transactions_created_by_foreign` (`created_by`),
  CONSTRAINT `inventory_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_transactions_from_department_id_foreign` FOREIGN KEY (`from_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_laundry_item_id_foreign` FOREIGN KEY (`laundry_item_id`) REFERENCES `laundry_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_transactions_to_department_id_foreign` FOREIGN KEY (`to_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_transactions`
--

LOCK TABLES `inventory_transactions` WRITE;
/*!40000 ALTER TABLE `inventory_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_transactions` ENABLE KEYS */;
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
-- Table structure for table `kitchen_order_items`
--

DROP TABLE IF EXISTS `kitchen_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kitchen_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kitchen_order_id` bigint(20) unsigned NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kitchen_order_items_kitchen_order_id_foreign` (`kitchen_order_id`),
  CONSTRAINT `kitchen_order_items_kitchen_order_id_foreign` FOREIGN KEY (`kitchen_order_id`) REFERENCES `kitchen_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kitchen_order_items`
--

LOCK TABLES `kitchen_order_items` WRITE;
/*!40000 ALTER TABLE `kitchen_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `kitchen_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kitchen_orders`
--

DROP TABLE IF EXISTS `kitchen_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kitchen_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','preparing','served','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kitchen_orders_order_number_unique` (`order_number`),
  KEY `kitchen_orders_booking_id_foreign` (`booking_id`),
  KEY `kitchen_orders_customer_id_foreign` (`customer_id`),
  KEY `kitchen_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `kitchen_orders_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kitchen_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kitchen_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kitchen_orders`
--

LOCK TABLES `kitchen_orders` WRITE;
/*!40000 ALTER TABLE `kitchen_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `kitchen_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laundry_items`
--

DROP TABLE IF EXISTS `laundry_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `laundry_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `dirty_quantity` int(11) NOT NULL DEFAULT 0,
  `in_housekeeping_quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `min_stock_level` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laundry_items`
--

LOCK TABLES `laundry_items` WRITE;
/*!40000 ALTER TABLE `laundry_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `laundry_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laundry_order_items`
--

DROP TABLE IF EXISTS `laundry_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `laundry_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `laundry_order_id` bigint(20) unsigned NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laundry_order_items_laundry_order_id_foreign` (`laundry_order_id`),
  CONSTRAINT `laundry_order_items_laundry_order_id_foreign` FOREIGN KEY (`laundry_order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laundry_order_items`
--

LOCK TABLES `laundry_order_items` WRITE;
/*!40000 ALTER TABLE `laundry_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `laundry_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laundry_orders`
--

DROP TABLE IF EXISTS `laundry_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `laundry_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','in_progress','done','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `laundry_orders_order_number_unique` (`order_number`),
  KEY `laundry_orders_booking_id_foreign` (`booking_id`),
  KEY `laundry_orders_customer_id_foreign` (`customer_id`),
  KEY `laundry_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `laundry_orders_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `laundry_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `laundry_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laundry_orders`
--

LOCK TABLES `laundry_orders` WRITE;
/*!40000 ALTER TABLE `laundry_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `laundry_orders` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_03_08_000001_create_departments_table',1),(5,'2026_03_08_000002_add_department_to_users_table',1),(6,'2026_03_08_000003_create_room_types_table',1),(7,'2026_03_08_000004_create_rooms_table',1),(8,'2026_03_08_000005_create_organizations_table',1),(9,'2026_03_08_000006_create_customers_table',1),(10,'2026_03_08_000007_create_bookings_table',1),(11,'2026_03_08_000008_create_kitchen_orders_table',1),(12,'2026_03_08_000009_create_laundry_orders_table',1),(13,'2026_03_08_000010_create_bills_and_payments_table',1),(14,'2026_03_08_163604_create_permission_tables',1),(15,'2026_03_08_195001_create_housekeeping_tasks_table',1),(16,'2026_03_08_200945_add_emergency_fields_to_customers_table',1),(17,'2026_03_08_200953_create_incidents_table',1),(18,'2026_03_08_203152_create_audit_logs_table',1),(19,'2026_03_10_000011_create_bar_orders_table',1),(20,'2026_03_10_000012_add_bar_charge_to_bills_table',1),(21,'2026_03_10_181142_create_bar_items_table',1),(22,'2026_03_10_181214_add_bar_item_id_to_bar_order_items_table',1),(23,'2026_03_10_192848_add_cleaning_statuses_to_rooms_table',1),(24,'2026_03_12_100000_add_expiry_date_to_bar_items_table',1),(25,'2026_03_26_170952_create_laundry_items_table',1),(26,'2026_03_27_104827_add_tracking_columns_to_laundry_items_table',1),(27,'2026_03_27_104827_create_inventory_transactions_table',1),(28,'2026_03_28_141703_fix_laundry_items_columns',1),(29,'2026_03_28_142358_fix_inventory_transactions_columns',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `organizations`
--

DROP TABLE IF EXISTS `organizations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `organizations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `registration_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `organizations`
--

LOCK TABLES `organizations` WRITE;
/*!40000 ALTER TABLE `organizations` DISABLE KEYS */;
/*!40000 ALTER TABLE `organizations` ENABLE KEYS */;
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bill_id` bigint(20) unsigned NOT NULL,
  `received_by` bigint(20) unsigned DEFAULT NULL,
  `reference` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('cash','mobile_money','card','bank_transfer') NOT NULL DEFAULT 'cash',
  `transaction_id` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paid_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_reference_unique` (`reference`),
  KEY `payments_bill_id_foreign` (`bill_id`),
  KEY `payments_received_by_foreign` (`received_by`),
  CONSTRAINT `payments_bill_id_foreign` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view-dashboard','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(2,'manage-bookings','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(3,'view-bookings','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(4,'manage-customers','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(5,'view-customers','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(6,'manage-rooms','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(7,'view-rooms','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(8,'update-room-status','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(9,'manage-kitchen-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(10,'view-kitchen-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(11,'manage-laundry-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(12,'view-laundry-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(13,'generate-bills','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(14,'view-bills','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(15,'manage-payments','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(16,'view-reports','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(17,'view-department-reports','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(18,'manage-users','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(19,'manage-departments','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(20,'manage-roles','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(21,'view-audit-logs','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(22,'manage-bar-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(23,'view-bar-orders','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(24,'manage-bar-items','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(25,'view-bar-items','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(26,'manage-incidents','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(27,'view-incidents','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(28,'manage-housekeeping-tasks','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(29,'view-housekeeping-tasks','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(30,'update-housekeeping-status','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(31,'manage-laundry-items','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(32,'view-laundry-items','web','2026-09-30 08:02:11','2026-09-30 08:02:11');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(2,1),(2,2),(3,1),(3,2),(3,6),(4,1),(4,2),(5,1),(5,2),(5,3),(5,4),(5,6),(6,1),(7,1),(7,2),(7,5),(7,6),(8,1),(8,2),(8,5),(9,1),(9,3),(10,1),(10,2),(10,3),(10,6),(11,1),(11,4),(12,1),(12,2),(12,4),(12,6),(13,1),(13,2),(14,1),(14,2),(14,6),(15,1),(15,2),(16,1),(16,2),(16,6),(17,1),(17,3),(17,4),(17,6),(18,1),(19,1),(20,1),(21,1),(21,6),(22,1),(22,2),(22,7),(23,1),(23,2),(23,7),(24,1),(25,1),(25,2),(25,7),(26,1),(26,2),(27,1),(27,2),(27,6),(28,1),(28,2),(29,1),(29,2),(29,5),(29,6),(30,1),(30,2),(30,5),(31,1),(32,1),(32,4),(32,6);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(2,'front_desk','web','2026-09-30 08:02:11','2026-09-30 08:02:11'),(3,'kitchen','web','2026-09-30 08:02:12','2026-09-30 08:02:12'),(4,'laundry','web','2026-09-30 08:02:12','2026-09-30 08:02:12'),(5,'housekeeping','web','2026-09-30 08:02:12','2026-09-30 08:02:12'),(6,'management','web','2026-09-30 08:02:12','2026-09-30 08:02:12'),(7,'bar','web','2026-09-30 08:02:12','2026-09-30 08:02:12');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_types`
--

DROP TABLE IF EXISTS `room_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `max_guests` int(11) NOT NULL DEFAULT 2,
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_types`
--

LOCK TABLES `room_types` WRITE;
/*!40000 ALTER TABLE `room_types` DISABLE KEYS */;
INSERT INTO `room_types` VALUES (1,'Executive Deluxe','Our premium suite with all-inclusive amenities',250.00,4,'[\"King Bed\",\"Jacuzzi\",\"Mini Bar\",\"City View\",\"AC\",\"WiFi\",\"Smart TV\",\"Lounge\"]',1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(2,'Deluxe','Spacious and elegant room with premium comfort',150.00,3,'[\"Queen Bed\",\"Bathtub\",\"Mini Fridge\",\"AC\",\"WiFi\",\"Smart TV\"]',1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(3,'Standard','Comfortable and affordable accommodation',80.00,2,'[\"Double Bed\",\"Shower\",\"AC\",\"WiFi\",\"TV\"]',1,'2026-09-30 08:02:12','2026-09-30 08:02:12');
/*!40000 ALTER TABLE `room_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(255) NOT NULL,
  `room_type_id` bigint(20) unsigned NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `status` enum('available','occupied','maintenance','reserved','dirty','cleaning') DEFAULT 'available',
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_room_number_unique` (`room_number`),
  KEY `rooms_room_type_id_foreign` (`room_type_id`),
  CONSTRAINT `rooms_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (1,'101',3,1,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(2,'102',3,1,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(3,'103',3,1,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(4,'104',3,1,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(5,'105',3,1,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(6,'201',2,2,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(7,'202',2,2,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(8,'203',2,2,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(9,'204',2,2,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(10,'205',2,2,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(11,'301',1,3,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(12,'302',1,3,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(13,'303',1,3,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(14,'304',1,3,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12'),(15,'305',1,3,'available',NULL,1,'2026-09-30 08:02:12','2026-09-30 08:02:12');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `phone` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_department_id_foreign` (`department_id`),
  CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Administrator','admin@goldplushotel.com',NULL,'$2y$12$QvPKKTyYf1ulAUkOtFDzfen31RSUKJbnPvyVkGeEPfWI3wPU3CSn2',NULL,'2026-09-30 08:02:12','2026-09-30 08:02:12',6,1,'+256700000000');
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

-- Dump completed on 2026-09-29 18:02:13
