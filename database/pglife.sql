-- ============================================================
-- Student Accommodation Website (PG Life) - MySQL Schema & Seed
-- Compatible with MySQL 5.7+ / 8.0+ & MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS `pglife`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `pglife`;

-- Disable FK checks during clean recreate
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `interested_users`;
DROP TABLE IF EXISTS `property_amenities`;
DROP TABLE IF EXISTS `property_images`;
DROP TABLE IF EXISTS `amenities`;
DROP TABLE IF EXISTS `properties`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. Users Table
-- Required columns: id, name, email, password, phone
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `college_name` VARCHAR(150) DEFAULT NULL,
  `gender` ENUM('male', 'female', 'other') DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Properties Table
-- Required columns: id, name, city, price, gender, rating
-- ------------------------------------------------------------
CREATE TABLE `properties` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `price` INT UNSIGNED NOT NULL COMMENT 'Monthly rent in INR',
  `gender` ENUM('male', 'female', 'unisex') NOT NULL,
  `rating` DECIMAL(2,1) NOT NULL DEFAULT 4.0,
  `rating_clean` DECIMAL(2,1) NOT NULL DEFAULT 4.2,
  `rating_food` DECIMAL(2,1) NOT NULL DEFAULT 4.0,
  `rating_safety` DECIMAL(2,1) NOT NULL DEFAULT 4.5,
  `image` VARCHAR(255) NOT NULL,
  `sharing_types` VARCHAR(100) NOT NULL DEFAULT 'Single / Twin / Triple',
  `is_verified` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_properties_city` (`city`),
  INDEX `idx_properties_price` (`price`),
  INDEX `idx_properties_gender` (`gender`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Amenities Table
-- Required columns: id, name
-- ------------------------------------------------------------
CREATE TABLE `amenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `type` ENUM('Building', 'Common Area', 'Bedroom', 'Washroom') NOT NULL DEFAULT 'Common Area',
  `icon` VARCHAR(60) NOT NULL DEFAULT 'bi-check-circle',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_amenities_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Property Amenities Junction Table
-- Required columns: property_id, amenity_id
-- ------------------------------------------------------------
CREATE TABLE `property_amenities` (
  `property_id` INT UNSIGNED NOT NULL,
  `amenity_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`property_id`, `amenity_id`),
  CONSTRAINT `fk_pa_property`
    FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pa_amenity`
    FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Interested Users (Shortlist) Junction Table
-- Required columns: user_id, property_id
-- ------------------------------------------------------------
CREATE TABLE `interested_users` (
  `user_id` INT UNSIGNED NOT NULL,
  `property_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `property_id`),
  CONSTRAINT `fk_iu_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_iu_property`
    FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Property Images Gallery Table (Normalized 1-to-Many)
-- ------------------------------------------------------------
CREATE TABLE `property_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(120) DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pi_property`
    FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Demo Student Users (password for both: Student@123)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `college_name`, `gender`) VALUES
(1, 'Aarav Sharma', 'aarav@student.edu', '$2y$10$/y5FHqTcLDqDWbPdDJKMS./xNRJP2Vxkv/85GmPq9uZUWrPOIaF0W', '9876543210', 'Delhi University (North Campus)', 'male'),
(2, 'Priya Nair', 'priya@student.edu', '$2y$10$/y5FHqTcLDqDWbPdDJKMS./xNRJP2Vxkv/85GmPq9uZUWrPOIaF0W', '9811223344', 'Christ University Bengaluru', 'female');

-- Amenities
INSERT INTO `amenities` (`id`, `name`, `type`, `icon`) VALUES
(1, 'Power Backup', 'Building', 'bi-lightning-charge'),
(2, 'CCTV Security', 'Building', 'bi-shield-check'),
(3, 'Lift / Elevator', 'Building', 'bi-building'),
(4, '24x7 Warden', 'Building', 'bi-person-badge'),
(5, 'High-Speed WiFi', 'Common Area', 'bi-wifi'),
(6, 'Home-Style Meals', 'Common Area', 'bi-cup-hot'),
(7, 'Washing Machine', 'Common Area', 'bi-droplet'),
(8, 'Study Lounge', 'Common Area', 'bi-book'),
(9, 'Air Conditioning', 'Bedroom', 'bi-snow'),
(10, 'Study Table & Chair', 'Bedroom', 'bi-lamp'),
(11, 'Personal Wardrobe', 'Bedroom', 'bi-door-closed'),
(12, 'Geyser / Hot Water', 'Washroom', 'bi-thermometer-sun');

-- PG Properties (10 curated properties across 5 student cities)
INSERT INTO `properties` (`id`, `name`, `city`, `address`, `description`, `price`, `gender`, `rating`, `rating_clean`, `rating_food`, `rating_safety`, `image`, `sharing_types`, `is_verified`) VALUES
(1, 'Navrang Scholar Residency', 'Delhi', 'Kamla Nagar, Block D, Near North Campus', 'Walkable 5-minute distance from Delhi University North Campus. Features ventilated furnished rooms, nutritious 3-time meals, high-speed fiber WiFi, biometric entry, and quiet study lounge.', 9500, 'male', 4.7, 4.8, 4.5, 4.9, 'assets/img/properties/pg-room-1.jpg', 'Single / Twin Sharing', 1),
(2, 'Saraswati Girls Hostel & PG', 'Delhi', 'Hudson Lane, GTB Nagar, Delhi 110009', 'Safe and vibrant girls PG right next to GTB Nagar Metro Station. Includes 24/7 female warden, CCTV monitoring, AC rooms, attached washrooms, and healthy vegetarian meals.', 10500, 'female', 4.8, 4.9, 4.6, 5.0, 'assets/img/properties/pg-room-2.jpg', 'Twin / Triple Sharing', 1),
(3, 'UrbanNest Co-Living PG', 'Bengaluru', 'Koramangala 4th Block, Near Forum Mall', 'Modern student and intern co-living space in the heart of Koramangala. High-speed dual-band WiFi, ergonomic study desks, community kitchen, rooftop lounge, and laundry service.', 12500, 'unisex', 4.6, 4.7, 4.3, 4.8, 'assets/img/properties/pg-room-3.jpg', 'Single / Twin Sharing', 1),
(4, 'Vidya Bhavan Boys PG', 'Bengaluru', 'BTM Layout 2nd Stage, Near Silk Board', 'Budget-friendly student accommodation with clean twin and triple sharing rooms, South & North Indian mess options, power backup, and regular housekeeping.', 7800, 'male', 4.3, 4.2, 4.4, 4.3, 'assets/img/properties/pg-room-4.jpg', 'Twin / Triple Sharing', 1),
(5, 'Sahyadri Student Homes', 'Pune', 'Viman Nagar, Near Symbiosis Campus', 'Designed specifically for college students with peaceful study zones, spacious balconies, daily room cleaning, home-cooked meals, and biometric security.', 8900, 'unisex', 4.5, 4.6, 4.5, 4.6, 'assets/img/properties/pg-room-1.jpg', 'Single / Twin Sharing', 1),
(6, 'Kaveri Elite Girls PG', 'Pune', 'FC Road, Shivajinagar, Pune 411004', 'Located steps away from Fergusson College and major coaching hubs. Fully furnished rooms with personal wardrobes, study lamps, geysers, and wholesome meals.', 9200, 'female', 4.7, 4.8, 4.5, 4.9, 'assets/img/properties/pg-room-2.jpg', 'Twin / Triple Sharing', 1),
(7, 'SeaBreeze Student Residency', 'Mumbai', 'Vile Parle West, Near NMIMS & Mithibai', 'Prime student PG within walking distance of SVKM colleges. AC bedrooms, dedicated study corners, 24x7 security, fast WiFi, and hygienic dining hall.', 15500, 'unisex', 4.6, 4.7, 4.3, 4.8, 'assets/img/properties/pg-room-3.jpg', 'Twin / Triple Sharing', 1),
(8, 'Powai Lakeview Boys PG', 'Mumbai', 'Hiranandani Gardens, Powai, Mumbai', 'Quiet and well-connected PG ideal for IIT/engineering and management students. Includes high-speed internet, laundry machine, study desks, and power backup.', 13500, 'male', 4.4, 4.5, 4.2, 4.6, 'assets/img/properties/pg-room-4.jpg', 'Single / Twin Sharing', 1),
(9, 'Deccan Pearl Girls PG', 'Hyderabad', 'Madhapur, Near HITEC City Metro', 'Comfortable accommodation for students and tech interns. Offers AC rooms, hot water geysers, South/North Indian meals, CCTV surveillance, and lift access.', 8500, 'female', 4.5, 4.6, 4.4, 4.7, 'assets/img/properties/pg-room-2.jpg', 'Twin / Triple Sharing', 1),
(10, 'Gachibowli Campus Stay', 'Hyderabad', 'Indira Nagar, Gachibowli, Hyderabad', 'Affordable and energetic student stay near IIIT & UoH. Features collaborative study lounge, 200 Mbps WiFi, washing machines, and 24x7 backup.', 7500, 'unisex', 4.2, 4.1, 4.2, 4.4, 'assets/img/properties/pg-room-1.jpg', 'Twin / Triple Sharing', 1);

-- Property Gallery Images
INSERT INTO `property_images` (`property_id`, `image_path`, `caption`) VALUES
(1, 'assets/img/properties/pg-room-1.jpg', 'Furnished Twin Bedroom with Study Desk'),
(1, 'assets/img/properties/pg-common-1.jpg', 'Bright Student Study & Common Lounge'),
(1, 'assets/img/properties/pg-exterior-1.jpg', 'Residency Exterior & Secure Entrance'),
(2, 'assets/img/properties/pg-room-2.jpg', 'Airy Girls PG Bedroom with Wardrobes'),
(2, 'assets/img/properties/pg-common-1.jpg', 'Dining & Common Study Area'),
(2, 'assets/img/properties/pg-exterior-1.jpg', 'Gated Building Facade'),
(3, 'assets/img/properties/pg-room-3.jpg', 'Modern Co-Living Studio Room'),
(3, 'assets/img/properties/pg-common-1.jpg', 'Collaborative Co-Living Lounge'),
(3, 'assets/img/properties/pg-exterior-1.jpg', 'UrbanNest Building View'),
(4, 'assets/img/properties/pg-room-4.jpg', 'Clean Budget Twin Sharing Room'),
(4, 'assets/img/properties/pg-common-1.jpg', 'Common Area & Dining Space'),
(5, 'assets/img/properties/pg-room-1.jpg', 'Sunny Student Bedroom'),
(5, 'assets/img/properties/pg-common-1.jpg', 'Quiet Study Zone'),
(6, 'assets/img/properties/pg-room-2.jpg', 'Comfort Twin Room'),
(6, 'assets/img/properties/pg-exterior-1.jpg', 'FC Road Building Exterior'),
(7, 'assets/img/properties/pg-room-3.jpg', 'Premium AC Twin Room'),
(7, 'assets/img/properties/pg-common-1.jpg', 'Student Lounge'),
(8, 'assets/img/properties/pg-room-4.jpg', 'Powai Study Bedroom'),
(8, 'assets/img/properties/pg-exterior-1.jpg', 'Powai Residency Exterior'),
(9, 'assets/img/properties/pg-room-2.jpg', 'Madhapur AC Bedroom'),
(9, 'assets/img/properties/pg-common-1.jpg', 'Common Area & Kitchen'),
(10, 'assets/img/properties/pg-room-1.jpg', 'Gachibowli Twin Room'),
(10, 'assets/img/properties/pg-common-1.jpg', 'Co-Study Lounge');

-- Property Amenities Mapping
INSERT INTO `property_amenities` (`property_id`, `amenity_id`) VALUES
(1,1),(1,2),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),
(2,1),(2,2),(2,3),(2,4),(2,5),(2,6),(2,7),(2,9),(2,10),(2,11),(2,12),
(3,1),(3,2),(3,3),(3,5),(3,7),(3,8),(3,9),(3,10),(3,11),(3,12),
(4,1),(4,2),(4,5),(4,6),(4,7),(4,10),(4,11),(4,12),
(5,1),(5,2),(5,3),(5,5),(5,6),(5,8),(5,10),(5,11),(5,12),
(6,1),(6,2),(6,4),(6,5),(6,6),(6,7),(6,9),(6,10),(6,11),(6,12),
(7,1),(7,2),(7,3),(7,4),(7,5),(7,6),(7,9),(7,10),(7,11),(7,12),
(8,1),(8,2),(8,3),(8,5),(8,7),(8,8),(8,10),(8,11),(8,12),
(9,1),(9,2),(9,3),(9,4),(9,5),(9,6),(9,9),(9,10),(9,11),(9,12),
(10,1),(10,2),(10,5),(10,7),(10,8),(10,10),(10,11),(10,12);

-- Initial Interested Users (Shortlists)
INSERT INTO `interested_users` (`user_id`, `property_id`) VALUES
(1, 1),
(1, 3),
(1, 5),
(2, 2),
(2, 6);
