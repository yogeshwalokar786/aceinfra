-- Ace Infra Private Limited — Complete MySQL Schema & Seed Data
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (utf8mb4)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Target database: u171790771_ace (select it in phpMyAdmin before importing)

-- --------------------------------------------------------
-- Laravel Framework Tables (migrations, users, sessions, cache, jobs)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Ace Infra Application Tables
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ready',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `acres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sizes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `approval` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rera` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brochure_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_banks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_lat` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_lng` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoning_map_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plot_configs` longtext COLLATE utf8mb4_unicode_ci,
  `amenities` longtext COLLATE utf8mb4_unicode_ci,
  `growth_drivers` longtext COLLATE utf8mb4_unicode_ci,
  `connectivity` longtext COLLATE utf8mb4_unicode_ci,
  `gallery_images` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_robots` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT 'index, follow',
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `schema_json` longtext COLLATE utf8mb4_unicode_ci,
  `overview` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Upgrade existing `projects` table if imported over an older schema
SET @has_proj_cols = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'logo_image'
);
SET @alter_proj_sql = IF(
  @has_proj_cols = 0,
  'ALTER TABLE `projects`
    ADD COLUMN `logo_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `image`,
    ADD COLUMN `brochure_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `logo_image`,
    ADD COLUMN `approved_banks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `brochure_path`,
    ADD COLUMN `map_lat` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `approved_banks`,
    ADD COLUMN `map_lng` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `map_lat`,
    ADD COLUMN `zoning_map_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `map_lng`,
    ADD COLUMN `plot_configs` longtext COLLATE utf8mb4_unicode_ci AFTER `zoning_map_image`,
    ADD COLUMN `amenities` longtext COLLATE utf8mb4_unicode_ci AFTER `plot_configs`,
    ADD COLUMN `growth_drivers` longtext COLLATE utf8mb4_unicode_ci AFTER `amenities`,
    ADD COLUMN `connectivity` longtext COLLATE utf8mb4_unicode_ci AFTER `growth_drivers`,
    ADD COLUMN `gallery_images` longtext COLLATE utf8mb4_unicode_ci AFTER `connectivity`',
  'SELECT 1'
);
PREPARE stmt_proj FROM @alter_proj_sql;
EXECUTE stmt_proj;
DEALLOCATE PREPARE stmt_proj;

SET @has_proj_seo = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'meta_title'
);
SET @alter_proj_seo = IF(
  @has_proj_seo = 0,
  'ALTER TABLE `projects`
    ADD COLUMN `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `gallery_images`,
    ADD COLUMN `meta_description` text COLLATE utf8mb4_unicode_ci AFTER `meta_title`,
    ADD COLUMN `meta_keywords` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `meta_description`,
    ADD COLUMN `meta_robots` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT ''index, follow'' AFTER `meta_keywords`,
    ADD COLUMN `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `meta_robots`,
    ADD COLUMN `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `canonical_url`,
    ADD COLUMN `og_description` text COLLATE utf8mb4_unicode_ci AFTER `og_title`,
    ADD COLUMN `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `og_description`,
    ADD COLUMN `schema_json` longtext COLLATE utf8mb4_unicode_ci AFTER `og_image`',
  'SELECT 1'
);
PREPARE stmt_proj_seo FROM @alter_proj_seo;
EXECUTE stmt_proj_seo;
DEALLOCATE PREPARE stmt_proj_seo;

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `initials` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quote` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `press_clippings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `media_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'clipping',
  `publication` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @has_pc_type = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'press_clippings' AND COLUMN_NAME = 'media_type'
);
SET @alter_pc_sql = IF(
  @has_pc_type = 0,
  'ALTER TABLE `press_clippings`
    MODIFY COLUMN `publication` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    MODIFY COLUMN `published_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    MODIFY COLUMN `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    ADD COLUMN `media_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT ''clipping'' AFTER `id`,
    ADD COLUMN `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `published_date`,
    ADD COLUMN `description` text COLLATE utf8mb4_unicode_ci AFTER `title`,
    ADD COLUMN `video_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `image`,
    ADD COLUMN `btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `video_path`,
    ADD COLUMN `btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `btn_text`,
    ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `btn_url`',
  'SELECT 1'
);
PREPARE stmt_pc FROM @alter_pc_sql;
EXECUTE stmt_pc;
DEALLOCATE PREPARE stmt_pc;

CREATE TABLE IF NOT EXISTS `careers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `employment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Full-Time',
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `search_keywords` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `education` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assets/img/director-placeholder.svg',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @has_tm_edu = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_members' AND COLUMN_NAME = 'education'
);
SET @alter_tm_sql = IF(
  @has_tm_edu = 0,
  'ALTER TABLE `team_members`
    ADD COLUMN `education` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `role`,
    ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `photo`',
  'SELECT 1'
);
PREPARE stmt_tm FROM @alter_tm_sql;
EXECUTE stmt_tm;
DEALLOCATE PREPARE stmt_tm;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed Data
-- --------------------------------------------------------

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_12_000001_create_ace_infra_tables', 1)
ON DUPLICATE KEY UPDATE `batch` = VALUES(`batch`);

DELETE FROM `projects` WHERE `slug` <> 'amrutsiddhi';

INSERT INTO `projects` (`id`, `slug`, `name`, `category`, `status`, `location`, `price`, `acres`, `sizes`, `approval`, `rera`, `image`, `logo_image`, `brochure_path`, `approved_banks`, `map_lat`, `map_lng`, `zoning_map_image`, `plot_configs`, `amenities`, `growth_drivers`, `connectivity`, `gallery_images`, `overview`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'amrutsiddhi', 'Amrutsiddhi', 'ready', 'Flagship Township', 'Mouza Deoli (Nistane), Kh. No. 21/1,4,5 · Butibori / MIHAN, Nagpur', 'On Request', '47 Acres · 463 Premium Plots', '1,440 – 6,000+ Sq.Ft', 'Town Planning Sanctioned · CREDAI Nagpur Metro', 'Mouza Deoli (Nistane) Kh. No. 21/1, 21/4, 21/5', 'assets/img/hero-layout-1.webp', 'assets/img/amrutsiddhi-logo.webp', 'assets/docs/amrutsiddhi-brochure.pdf', 'SBI, HDFC, ICICI & Axis Bank', '20.95681319', '79.04732431', 'assets/img/amrutsiddhi-zoning-map.webp',
'[{"dimension":"30 × 40 ft","area":"1,200 Sq.Ft","facing":"East / North","status":"Available"},{"dimension":"30 × 50 ft","area":"1,500 Sq.Ft","facing":"East / North / West","status":"Available"},{"dimension":"40 × 60 ft","area":"2,400 Sq.Ft","facing":"Corner / Park-Facing","status":"Limited"}]',
'[{"icon":"fa-expand","title":"47 Acres Township","sub":"463 well-planned residential plots"},{"icon":"fa-road","title":"12m & 15m Tar Roads","sub":"Wide paved internal road network"},{"icon":"fa-bolt","title":"Power & Water Supply","sub":"Electricity lines & common water well"},{"icon":"fa-tree","title":"20% Open Greens","sub":"Landscaped parks & fenced perimeter"},{"icon":"fa-border-all","title":"Plot Demarcation","sub":"Precisely marked boundaries & access"},{"icon":"fa-file-shield","title":"TP Sanctioned","sub":"Town Planning approved layout"}]',
'[{"icon":"fa-city","title":"New Nagpur Business Hub","sub":"1,710-acre commercial & finance zone"},{"icon":"fa-industry","title":"Butibori Industrial Area","sub":"3,846-acre MIDC Phase II auto hub"},{"icon":"fa-battery-full","title":"EV & Battery Plant","sub":"Upcoming Vardhaan Lithium refinery"},{"icon":"fa-solar-panel","title":"Solar Energy Parks","sub":"Avaada, Jupiter & JSW Solar projects"},{"icon":"fa-train-subway","title":"Upcoming Metro Line","sub":"Proposed metro route to Butibori"},{"icon":"fa-road","title":"New Ring Road","sub":"Fast 3rd Ring Road highway access"}]',
'[{"icon":"fa-train-subway","time":"05 MIN","title":"Butibori Metro Station","desc":"Quick access to Butibori Metro Station and upcoming metro extension corridor."},{"icon":"fa-road","time":"15 MIN","title":"Samruddhi Circle","desc":"Direct connectivity to the Samruddhi Expressway and 200ft Express Way."},{"icon":"fa-plane-departure","time":"25 MIN","title":"International Airport","desc":"Seamless highway access to MIHAN Cargo Terminal and Nagpur International Airport."},{"icon":"fa-industry","time":"10 MIN","title":"Butibori MIDC & MIHAN","desc":"Close to 3,846-acre Butibori MIDC-II, AIIMS, Infosys, and New Nagpur IBFC."}]',
'[{"image":"assets/img/hero-layout-1.webp","caption":"Grand Township Entrance & Boulevard"},{"image":"assets/img/hero-poster.webp","caption":"Sanctioned Plot Markings & Paved Roads"},{"image":"assets/img/hero-layout-2.webp","caption":"Gated Entry & Internal Tar Roads"},{"image":"assets/img/feature-plot.webp","caption":"Landscaped Open Space & Civic Park"},{"image":"assets/img/amrutsiddhi-zoning-map.webp","caption":"Wakeshwar · NH 7 & ODR 163 Corridor Zoning Map"}]',
'Welcome to Amrutsiddhi, a sprawling 47-acre gated community of 463 premium plots at Mouza Deoli (Nistane), Kh. No. 21/1,4,5. Positioned 5 mins from Butibori Metro Station and 15 mins from Samruddhi Circle near the 1,710-acre New Nagpur IBFC and 3,846-acre Butibori MIDC-II, Amrutsiddhi offers 12m & 15m wide tar roads, electricity, common water well supply, 20% open space & public utility land, and Town Planning sanction.', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `category` = VALUES(`category`), `status` = VALUES(`status`), `location` = VALUES(`location`), `price` = VALUES(`price`), `acres` = VALUES(`acres`), `sizes` = VALUES(`sizes`), `approval` = VALUES(`approval`), `rera` = VALUES(`rera`), `image` = VALUES(`image`), `logo_image` = VALUES(`logo_image`), `brochure_path` = VALUES(`brochure_path`), `approved_banks` = VALUES(`approved_banks`), `map_lat` = VALUES(`map_lat`), `map_lng` = VALUES(`map_lng`), `zoning_map_image` = VALUES(`zoning_map_image`), `plot_configs` = VALUES(`plot_configs`), `amenities` = VALUES(`amenities`), `growth_drivers` = VALUES(`growth_drivers`), `connectivity` = VALUES(`connectivity`), `gallery_images` = VALUES(`gallery_images`), `overview` = VALUES(`overview`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `testimonials` (`id`, `name`, `role`, `project_name`, `initials`, `quote`, `rating`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh Kulkarni', 'Corner Plot Owner', 'Emerald Enclave', 'RK', '“Buying a corner plot was effortless. Their legal team shared every 30-year parent deed upfront, and our SBI loan cleared in 10 days.”', 5, 1, NOW(), NOW()),
(2, 'Ananya Deshmukh', 'Villa Investor', 'Meridian Greens', 'AD', '“Unlike developers who promise amenities later, Ace Infra completed the 40ft concrete roads and clubhouse well before our registration date.”', 5, 2, NOW(), NOW()),
(3, 'Siddharth Kapoor', 'Plot Owner', 'Crest Boulevard', 'SK', '“Transparent pricing with zero hidden charges. The underground power, demarcated boundary stones, and title handover were seamless.”', 5, 3, NOW(), NOW()),
(4, 'Meera Patwardhan', 'NRI Investor', 'Horizon Estates', 'MP', '“Great appreciation potential near the expressway. Their advisory team helped us pick a sunlit east-facing plot facing the landscaped park.”', 5, 4, NOW(), NOW())
ON DUPLICATE KEY UPDATE `role` = VALUES(`role`), `quote` = VALUES(`quote`), `rating` = VALUES(`rating`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `press_clippings` (`id`, `publication`, `published_date`, `title`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'The Times of India', '14 October 2025', 'The Times of India — 14 October 2025', 'assets/img/press-placeholder.svg', 1, NOW(), NOW()),
(2, 'The Economic Times', '02 August 2025', 'The Economic Times — 02 August 2025', 'assets/img/press-placeholder.svg', 2, NOW(), NOW()),
(3, 'Dainik Bhaskar', '19 May 2025', 'Dainik Bhaskar — 19 May 2025', 'assets/img/press-placeholder.svg', 3, NOW(), NOW()),
(4, 'Deccan Herald', '11 February 2025', 'Deccan Herald — 11 February 2025', 'assets/img/press-placeholder.svg', 4, NOW(), NOW()),
(5, 'Lokmat', '26 November 2024', 'Lokmat — 26 November 2024', 'assets/img/press-placeholder.svg', 5, NOW(), NOW()),
(6, 'The Times of India', '08 August 2024', 'The Times of India — 08 August 2024', 'assets/img/press-placeholder.svg', 6, NOW(), NOW())
ON DUPLICATE KEY UPDATE `publication` = VALUES(`publication`), `published_date` = VALUES(`published_date`), `title` = VALUES(`title`), `image` = VALUES(`image`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `press_clippings` (`id`, `media_type`, `eyebrow`, `title`, `description`, `image`, `video_path`, `btn_text`, `btn_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(7, 'video', 'Aerial Walkthrough', 'On-site <span>drone verification</span>', 'See our completed 40ft & 60ft wide paved concrete roads, avenue plantation, underground utility corridors, and perimeter boundary walls captured directly over our plotted townships.', 'assets/img/hero-poster.webp', 'assets/video/amrutsiddhi-v1.mp4', 'Schedule Live Site Tour', '/contact', 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `media_type` = VALUES(`media_type`), `video_path` = VALUES(`video_path`), `updated_at` = NOW();

INSERT INTO `careers` (`id`, `title`, `department`, `department_label`, `description`, `employment_type`, `location`, `experience`, `search_keywords`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Senior Civil Site Engineer', 'engineering', 'Engineering', 'Lead layout road execution, stormwater drainage, underground utility trenches, and quality audits.', 'Full-Time', 'Nagpur', '5+ Years Exp', 'senior civil site engineer nagpur roads', 1, 1, NOW(), NOW()),
(2, 'Urban Layout & CAD Planner', 'engineering', 'Engineering', 'Design NMRDA/RERA-compliant master plans, road geometries, park zoning, and plot demarcation drawings.', 'Full-Time', 'Wardha Road Office', '3+ Years Exp', 'autocad urban layout planner cad design nagpur', 1, 2, NOW(), NOW()),
(3, 'Senior Property Advisor (Plotted Sales)', 'sales', 'Sales & Advisory', 'Guide HNI families and investors through site visits, plot selection, and bank loan coordination.', 'Full-Time', 'Wardha Road / MIHAN', '3+ Years Exp', 'senior property advisor plotted sales wardha road mihan', 1, 3, NOW(), NOW()),
(4, 'Client Relations & Handover Executive', 'sales', 'Sales & Advisory', 'Coordinate post-booking documentation, bank disbursements, sub-registrar scheduling, and title handover.', 'Full-Time', 'Nagpur', '2+ Years Exp', 'crm client relations executive registration handover', 1, 4, NOW(), NOW()),
(5, 'Legal & RERA Compliance Executive', 'legal', 'Legal & RERA', 'Manage 30-year title due diligence, NMRDA sanctioning, MahaRERA filings, and sale deed execution.', 'Full-Time', 'Wardha Road Office', '4+ Years Exp', 'legal rera compliance executive deeds nmrda maharera', 1, 5, NOW(), NOW()),
(6, 'Land Acquisition Manager', 'acquisition', 'Land Acquisition', 'Identify high-growth urban land parcels, evaluate zoning norms, and structure joint development terms.', 'Full-Time', 'Nagpur', '6+ Years Exp', 'land acquisition manager joint development nagpur', 1, 6, NOW(), NOW())
ON DUPLICATE KEY UPDATE `department` = VALUES(`department`), `department_label` = VALUES(`department_label`), `description` = VALUES(`description`), `location` = VALUES(`location`), `experience` = VALUES(`experience`), `search_keywords` = VALUES(`search_keywords`), `is_active` = VALUES(`is_active`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `team_members` (`id`, `name`, `role`, `education`, `bio`, `photo`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Mr. Mahesh Balpande', 'Managing Director', 'B.E. Civil, MBA', '18+ years spearheading land acquisition, township planning, and statutory governance.', 'assets/img/director-placeholder.svg', 1, 1, NOW(), NOW()),
(2, 'Arjun Kulkarni', 'Head of Civil Engineering', 'M.Tech Structural Engineering', 'Oversees 40ft & 60ft RCC roads, underground power grids, and STP infrastructure.', 'assets/img/director-placeholder.svg', 1, 2, NOW(), NOW()),
(3, 'Priya Deshmukh', 'VP — Legal & RERA', 'B.Com, LL.B (Real Estate Law)', 'Leads 30-year parent-deed audits, NMRDA/MahaRERA approvals, and bank empanelment.', 'assets/img/director-placeholder.svg', 1, 3, NOW(), NOW()),
(4, 'Rohan Sharma', 'Director — Advisory', 'MBA Finance & Real Estate', 'Guides plot buyers and NRI investors on corridor appreciation and site selection.', 'assets/img/director-placeholder.svg', 1, 4, NOW(), NOW()),
(5, 'Sneha Joshi', 'Chief Urban Planner', 'B.Arch, M.Plan (Urban Design)', 'Designs Town Planning compliant layout master plans, green belts, and road networks.', 'assets/img/director-placeholder.svg', 1, 5, NOW(), NOW()),
(6, 'Vikram Patil', 'Head of Land Acquisition', 'MBA Operations', 'Evaluates growth corridors around Butibori, MIHAN, and Samruddhi Expressway.', 'assets/img/director-placeholder.svg', 1, 6, NOW(), NOW()),
(7, 'Neha Choudhary', 'Head — Client Relations', 'BBA, PGDM Marketing', 'Manages buyer onboarding, bank loan disbursements, and sub-registrar handover.', 'assets/img/director-placeholder.svg', 1, 7, NOW(), NOW())
ON DUPLICATE KEY UPDATE `role` = VALUES(`role`), `education` = VALUES(`education`), `bio` = VALUES(`bio`), `photo` = VALUES(`photo`), `is_active` = VALUES(`is_active`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Are all Ace Infra layouts MahaRERA and NMRDA approved?', 'Yes. Every active township developed by Ace Infra Private Limited carries valid MahaRERA registration along with statutory NMRDA layout sanction and NA conversion orders.', 1, NOW(), NOW()),
(2, 'How can I verify the 30-year legal title before booking?', 'Upon plot blocking or during your site visit, our legal desk shares the complete 30-year search report, mother deeds, 7/12 extracts, and advocate opinion for your independent verification.', 2, NOW(), NOW()),
(3, 'Which banks provide plot loans for Ace Infra layouts?', 'Our layouts are pre-approved by SBI, HDFC Bank, ICICI Bank, and Axis Bank for up to 80% plot and plot-plus-construction financing with fast-track disbursal.', 3, NOW(), NOW()),
(4, 'Is infrastructure completed before registration handover?', 'Yes. We complete 40ft & 60ft concrete roads, underground power cabling, water supply lines, stormwater drains, and boundary stone demarcation before handover so you can start building immediately.', 4, NOW(), NOW()),
(5, 'How do I schedule a guided site visit?', 'Call our advisory desk at +91 84469 15896 or message us on WhatsApp. Complimentary site tours are available Monday through Sunday from 9:30 AM to 7:00 PM.', 5, NOW(), NOW())
ON DUPLICATE KEY UPDATE `answer` = VALUES(`answer`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

-- --------------------------------------------------------
-- Admin Table & Default Super Admin Account
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'super_admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `career_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `career_id` bigint unsigned DEFAULT NULL,
  `role_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resume_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `career_applications_career_id_index` (`career_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_headers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `breadcrumb_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bg_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_headers_page_key_unique` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `media_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'video',
  `media_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(400) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `btn1_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn1_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn2_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn2_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat1_val` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat1_label` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat2_val` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat2_label` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat3_val` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat3_label` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hero_slides` (`id`, `media_type`, `media_path`, `eyebrow`, `title`, `subtitle`, `btn1_text`, `btn1_url`, `btn2_text`, `btn2_url`, `stat1_val`, `stat1_label`, `stat2_val`, `stat2_label`, `stat3_val`, `stat3_label`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'video', 'assets/video/amrutsiddhi-v1.mp4', 'Residential Land Developer · Nagpur', 'Sanctioned Residential <br> <span>Plotted Layouts</span>', 'NMRDA & Town Planning sanctioned residential plots in Nagpur with clear 7/12 titles, ready paved roads, boundary demarcation, and bank loan approvals.', 'Explore Layouts', '/projects', '18+ Years of Legacy', '/about', '24+', 'Delivered Layouts', '650+', 'Acres Planned', '100%', 'Clear Titles', 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `media_type` = VALUES(`media_type`), `media_path` = VALUES(`media_path`), `updated_at` = NOW();

-- Default login: aceeinfrapvtltd@gmail.com / Admin@123 (change after first login)
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ace Infra Admin', 'aceeinfrapvtltd@gmail.com', '$2y$10$nzGTvmd2EFshA/YptTepP.f8czYuGsszfVErpQwpYLsxicr3/COzm', 'super_admin', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `password` = VALUES(`password`), `role` = VALUES(`role`), `is_active` = VALUES(`is_active`), `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `brand_logos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `brand_logos` (`id`, `name`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'State Bank of India', 'assets/img/brands/sbi.svg', 1, NOW(), NOW()),
(2, 'HDFC Bank', 'assets/img/brands/hdfc.svg', 1, NOW(), NOW()),
(3, 'ICICI Bank', 'assets/img/brands/icici.svg', 1, NOW(), NOW()),
(4, 'Axis Bank', 'assets/img/brands/axis.svg', 1, NOW(), NOW()),
(5, 'UltraTech Cement', 'assets/img/brands/ultratech.svg', 1, NOW(), NOW()),
(6, 'Tata Steel', 'assets/img/brands/tata-steel.svg', 1, NOW(), NOW()),
(7, 'L&T Infra', 'assets/img/brands/lt.svg', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `image` = VALUES(`image`), `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `media_featured` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `video_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `videos` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @has_mf_videos = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'media_featured' AND COLUMN_NAME = 'videos'
);
SET @alter_mf_sql = IF(
  @has_mf_videos = 0,
  'ALTER TABLE `media_featured` ADD COLUMN `videos` longtext COLLATE utf8mb4_unicode_ci AFTER `btn_url`',
  'SELECT 1'
);
PREPARE stmt_mf FROM @alter_mf_sql;
EXECUTE stmt_mf;
DEALLOCATE PREPARE stmt_mf;

INSERT INTO `media_featured` (`id`, `is_active`, `video_path`, `poster_path`, `eyebrow`, `title`, `description`, `btn_text`, `btn_url`, `videos`, `created_at`, `updated_at`) VALUES
(1, 1, 'assets/video/amrutsiddhi-v1.mp4', 'assets/img/hero-poster.webp', 'Aerial Walkthrough', 'On-site <span>drone verification</span>', 'See our completed 40ft & 60ft wide paved concrete roads, avenue plantation, underground utility corridors, and perimeter boundary walls captured directly over our plotted townships.', 'Schedule Live Site Tour', '/contact', '[{"video_path":"assets/video/amrutsiddhi-v1.mp4","poster_path":"assets/img/hero-poster.webp","eyebrow":"Aerial Walkthrough","title":"On-site <span>drone verification</span>","description":"See our completed 40ft & 60ft wide paved concrete roads, avenue plantation, underground utility corridors, and perimeter boundary walls captured directly over our plotted townships.","btn_text":"Schedule Live Site Tour","btn_url":"/contact"}]', NOW(), NOW())
ON DUPLICATE KEY UPDATE `video_path` = VALUES(`video_path`), `videos` = COALESCE(`videos`, VALUES(`videos`)), `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `tracking_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `gtm_active` tinyint(1) NOT NULL DEFAULT 0,
  `gtm_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ga4_active` tinyint(1) NOT NULL DEFAULT 0,
  `ga4_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ads_active` tinyint(1) NOT NULL DEFAULT 0,
  `ads_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clarity_active` tinyint(1) NOT NULL DEFAULT 0,
  `clarity_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fb_active` tinyint(1) NOT NULL DEFAULT 0,
  `fb_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gsc_active` tinyint(1) NOT NULL DEFAULT 0,
  `gsc_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bing_active` tinyint(1) NOT NULL DEFAULT 0,
  `bing_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fb_domain_active` tinyint(1) NOT NULL DEFAULT 0,
  `fb_domain_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `head_active` tinyint(1) NOT NULL DEFAULT 0,
  `head_scripts` longtext COLLATE utf8mb4_unicode_ci,
  `body_top_active` tinyint(1) NOT NULL DEFAULT 0,
  `body_top_scripts` longtext COLLATE utf8mb4_unicode_ci,
  `body_end_active` tinyint(1) NOT NULL DEFAULT 0,
  `body_end_scripts` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tracking_settings` (`id`, `is_enabled`, `created_at`, `updated_at`) VALUES
(1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `director_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `education` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/img/director-placeholder.svg',
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quote` text COLLATE utf8mb4_unicode_ci,
  `note` text COLLATE utf8mb4_unicode_ci,
  `stat1_val` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat1_label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat2_val` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat2_label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat3_val` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat3_label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `director_settings` (`id`, `is_active`, `name`, `role`, `education`, `photo`, `eyebrow`, `title`, `quote`, `note`, `stat1_val`, `stat1_label`, `stat2_val`, `stat2_label`, `stat3_val`, `stat3_label`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mr. Mahesh Balpande', 'Managing Director', NULL, 'assets/img/director-placeholder.svg', 'From The Director''s Desk', 'Building land assets with <span>integrity &amp; clarity</span>', '“At Ace Infra Private Limited, every plotted layout begins with one non-negotiable promise — 30-year vetted legal titles, infrastructure completed before handover, and growth corridors built for generational value.”', 'Our engineering and legal teams personally audit every parcel before launch so families and investors can register with complete confidence.', '18+ Years', 'Land & Infra Leadership', '24+ Layouts', 'Zero-Dispute Handover', '650+ Acres', 'Master-Planned', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `policy_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `effective_date` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `policy_pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `policy_pages` (`id`, `slug`, `title`, `subtitle`, `effective_date`, `content`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'rera-disclosures', 'RERA Disclosures', 'Statutory disclosures, layout sanctions, and buyer transparency by Ace Infra Private Limited.', 'Updated December 2026', '<h3>1. Statutory Compliance &amp; Sanctions</h3><p>Ace Infra Private Limited develops residential plotted layouts in compliance with applicable Town Planning, NMRDA, and MahaRERA regulations. Layout sanctions, Khasra numbers, and non-agricultural (NA) conversion orders are made available for buyer inspection prior to booking.</p><h3>2. Title Due Diligence</h3><p>Every project undergoes a 30-year title search, 7/12 extract verification, and independent legal opinion. Copies of mother deeds and approved layout plans are shared at our Nagpur office and during scheduled site visits.</p><h3>3. Representations &amp; Project Details</h3><p>Layout visuals, dimensions, and infrastructure specifications on this website are indicative of planned development. Final plot dimensions, boundaries, and terms are governed strictly by the registered Agreement for Sale / Sale Deed.</p>', 1, NOW(), NOW()),
(2, 'privacy-policy', 'Privacy Policy', 'How Ace Infra Private Limited collects, uses, and safeguards your contact and inquiry information.', 'Updated December 2026', '<h3>1. Information We Collect</h3><p>When you submit a site-visit request, brochure download inquiry, or career application on our website, we may collect your name, phone number, email address, city, and inquiry preferences.</p><h3>2. How We Use Your Information</h3><p>Your details are used solely to respond to your property or career inquiries, schedule guided site visits, share sanctioned layout documents, and coordinate bank loan assistance when requested. We never sell or rent your personal data to third-party marketers.</p><h3>3. Data Security &amp; Contact</h3><p>We implement reasonable administrative and technical safeguards to protect submitted information. To update or request deletion of your inquiry data, write to us at <a href="mailto:info@aceinfrapvtltd.com">info@aceinfrapvtltd.com</a> or call +91 84469 15896.</p>', 1, NOW(), NOW()),
(3, 'terms-of-use', 'Terms of Use', 'Terms governing your access to and use of the Ace Infra Private Limited website.', 'Updated December 2026', '<h3>1. Acceptance of Terms</h3><p>By accessing this website, you agree to be bound by these Terms of Use and all applicable laws. If you do not agree, please discontinue use of the site.</p><h3>2. Informational Purpose</h3><p>All layout descriptions, pricing indications, connectivity timings, and visuals are provided for general informational purposes and do not constitute a binding offer or contract. Plot availability and pricing are subject to change without prior notice.</p><h3>3. Intellectual Property</h3><p>All logos, layout maps, photography, videos, and text on this website belong to Ace Infra Private Limited and may not be reproduced or redistributed without prior written consent.</p>', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ace Infra Private Limited',
  `header_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/img/Ace-logo.webp',
  `footer_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/img/Ace-logo.webp',
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preloader_active` tinyint(1) NOT NULL DEFAULT 1,
  `footer_about` text COLLATE utf8mb4_unicode_ci,
  `footer_rera_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_copyright` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT '+91 84469 15896',
  `whatsapp` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT '918446915896',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'aceeinfrapvtltd@gmail.com',
  `nri_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'aceeinfrapvtltd@gmail.com',
  `office_address` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_hours` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_lat` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT '21.114222',
  `office_lng` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT '79.073417',
  `contact_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_intro` text COLLATE utf8mb4_unicode_ci,
  `direct_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direct_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direct_intro` text COLLATE utf8mb4_unicode_ci,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pages_seo` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`id`, `site_name`, `header_logo`, `footer_logo`, `preloader_active`, `footer_about`, `footer_rera_note`, `footer_copyright`, `phone`, `whatsapp`, `email`, `nri_email`, `office_address`, `office_hours`, `office_lat`, `office_lng`, `contact_eyebrow`, `contact_heading`, `contact_intro`, `direct_eyebrow`, `direct_heading`, `direct_intro`, `created_at`, `updated_at`) VALUES
(1, 'Ace Infra Private Limited', 'assets/img/Ace-logo.webp', 'assets/img/Ace-logo.webp', 1, 'Ace Infra Private Limited develops MahaRERA-sanctioned residential and commercial plotted layouts engineered for clear titles and lasting value.', 'MahaRERA & NMRDA Compliant Developments', '© 2026 Ace Infra Private Limited. All Rights Reserved.', '+91 84469 15896', '918446915896', 'aceeinfrapvtltd@gmail.com', 'aceeinfrapvtltd@gmail.com', 'Plot No. 57A, Navjeevan Colony, Wardha Road, Nagpur - 440015', 'Mon – Sun · 9:30 AM – 7:00 PM', '21.114222', '79.073417', 'Corporate Headquarters', 'Ace Infra Private Limited', 'Visit our Nagpur office for one-on-one consultations, title verification reviews, and complimentary chauffeured site tours.', 'Direct Assistance', 'Schedule a visit <span>without waiting</span>', 'We believe in instant human connection. Skip lengthy web forms—reach our property advisors directly for live plot availability, legal title papers, and site visit pickups.', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `about_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_p1` text COLLATE utf8mb4_unicode_ci,
  `story_p2` text COLLATE utf8mb4_unicode_ci,
  `story_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_btn1_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_btn1_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_btn2_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `story_btn2_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vm_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vm_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vm_subtitle` text COLLATE utf8mb4_unicode_ci,
  `vision_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision_text` text COLLATE utf8mb4_unicode_ci,
  `vision_points` longtext COLLATE utf8mb4_unicode_ci,
  `mission_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mission_text` text COLLATE utf8mb4_unicode_ci,
  `mission_points` longtext COLLATE utf8mb4_unicode_ci,
  `pillars_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pillars_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pillars` longtext COLLATE utf8mb4_unicode_ci,
  `faq_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_subtitle` text COLLATE utf8mb4_unicode_ci,
  `faq_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_settings` (`id`, `story_eyebrow`, `story_title`, `story_p1`, `story_p2`, `story_image`, `story_btn1_text`, `story_btn1_url`, `story_btn2_text`, `story_btn2_url`, `vm_eyebrow`, `vm_title`, `vm_subtitle`, `vision_title`, `vision_text`, `vision_points`, `mission_title`, `mission_text`, `mission_points`, `pillars_eyebrow`, `pillars_title`, `pillars`, `faq_eyebrow`, `faq_title`, `faq_subtitle`, `faq_btn_text`, `faq_btn_url`, `created_at`, `updated_at`) VALUES
(1, 'Our Heritage', 'Driven by <span>engineering rigor</span> &amp; legal clarity', 'Founded in 2008, Ace Infra Private Limited has transformed over 650 acres across high-growth corridors into 24+ thriving, MahaRERA-approved residential and commercial layouts.', 'Every parcel undergoes a rigorous 30-year parent-deed verification, statutory NMRDA/RERA sanctioning, and complete civil execution — 40ft & 60ft concrete roads, underground power, water lines, and parks — before handover.', 'assets/img/hero-layout-1.webp', 'Explore Our Layouts', '/projects', 'Contact Advisory Desk', '/contact', 'Purpose & Direction', 'Our <span>Vision &amp; Mission</span>', 'Guided by long-term urban foresight and uncompromising legal and civil engineering standards.', 'Our Vision', 'To be the most trusted benchmark in plotted land development — creating self-sustaining, RERA-compliant townships where families build generational homes and investors achieve enduring appreciation.', '["Future-ready urban growth corridors","Sustainable green & water-positive layouts"]', 'Our Mission', 'To deliver 100% clear-title residential and commercial layouts backed by 30-year legal due diligence, completed civil infrastructure before handover, and transparent advisory.', '["30-year parent-deed & RERA transparency","Complete roads & utilities prior to registration"]', 'Why Choose Ace Infra', 'Our <span>four pillars</span> of trust', '[{"icon":"fa-scale-balanced","title":"100% Legal Clarity","desc":"Complete 30-year EC, mother deeds, conversion orders, and RERA documentation provided upfront."},{"icon":"fa-road","title":"Ready Civil Infra","desc":"Concrete roads, stormwater drainage, concealed power cables, and metered water ready at launch."},{"icon":"fa-landmark","title":"Bank Pre-Approved","desc":"Pre-sanctioned plot & construction loans with SBI, HDFC, ICICI, and Axis Bank."},{"icon":"fa-chart-line","title":"High-Growth Corridors","desc":"Strategic land selection near expressways, tech hubs, and upcoming transit rings."}]', 'Buyer Clarity', 'Frequently asked <span>questions</span>', 'Everything you need to know about our legal approvals, bank loans, and plot registration process.', 'Ask Our Legal Desk', '/contact', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `nri_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `adv_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adv_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adv_subtitle` text COLLATE utf8mb4_unicode_ci,
  `advantages` longtext COLLATE utf8mb4_unicode_ci,
  `steps_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `steps_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `steps_subtitle` text COLLATE utf8mb4_unicode_ci,
  `steps` longtext COLLATE utf8mb4_unicode_ci,
  `online_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_subtitle` text COLLATE utf8mb4_unicode_ci,
  `online_box_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_box_desc` text COLLATE utf8mb4_unicode_ci,
  `online_badge1` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_badge2` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_steps` longtext COLLATE utf8mb4_unicode_ci,
  `docs_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `docs_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checklist` longtext COLLATE utf8mb4_unicode_ci,
  `cta_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_desc` text COLLATE utf8mb4_unicode_ci,
  `cta_wa_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_phone_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_email_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_settings` (`id`, `adv_eyebrow`, `adv_title`, `adv_subtitle`, `advantages`, `steps_eyebrow`, `steps_title`, `steps_subtitle`, `steps`, `online_eyebrow`, `online_title`, `online_subtitle`, `online_box_eyebrow`, `online_box_desc`, `online_badge1`, `online_badge2`, `online_btn_text`, `online_steps`, `docs_eyebrow`, `docs_title`, `checklist`, `cta_eyebrow`, `cta_title`, `cta_desc`, `cta_wa_text`, `cta_phone_text`, `cta_email_text`, `created_at`, `updated_at`) VALUES
(1, 'NRI Advantage', 'Built for <span>overseas clarity &amp; trust</span>', 'Over 400+ NRI families across the UAE, USA, UK, Singapore, and Australia hold clear-title plots across our Nagpur townships.', '[{"icon":"fa-earth-americas","title":"FEMA & RBI Compliant","desc":"Seamless NRE / NRO / FCNR inward remittance guidance with transparent documentation and direct sale deeds."},{"icon":"fa-file-signature","title":"PoA Registration","desc":"End-to-end assistance for Indian Embassy attested Power of Attorney so your family can register locally."},{"icon":"fa-video","title":"Live Video Walkthroughs","desc":"Real-time WhatsApp / Zoom site tours showing your exact plot number, boundary pillars, and road width."},{"icon":"fa-file-shield","title":"30-Year Legal Dossier","desc":"Complete digital 7/12 extracts, Town Planning sanction, and mother deeds shared upfront before booking."}]', 'Remote Execution', 'How NRIs invest in <span>4 simple steps</span>', 'A dedicated NRI relationship officer coordinates every legal, banking, and sub-registrar milestone for you.', '[{"tag":"01 / TOUR","title":"Live Video Site Visit","desc":"Inspect Amrutsiddhi''s roads, open spaces, and available plot dimensions live with our Nagpur advisor."},{"tag":"02 / AUDIT","title":"Digital Legal Review","desc":"Receive scanned 30-year title reports, Town Planning sanction, and Khasra extracts for independent review."},{"tag":"03 / REMIT","title":"NRE / NRO & PoA","desc":"Complete booking via NRE/NRO transfer or pre-approved NRI bank loan and share embassy-attested PoA."},{"tag":"04 / DEED","title":"Registry & Demarcation","desc":"Sub-registrar sale deed execution, 7/12 mutation update, and physical plot demarcation with photo proof."}]', 'No India Visit Required', '100% Remote &amp; <span>Online Registry Process</span>', 'Under Maharashtra''s IGR & GRAS digital framework, NRIs can legally book, pay stamp duty online, and complete plot registration from abroad without travelling to India.', 'Zero-Travel Execution', 'From digital title audit to online GRAS stamp duty and Index II handover — our Nagpur legal desk handles every step while you stay abroad.', 'IGR & GRAS Portal', 'Embassy / Apostille PoA', 'Ask Legal Desk on WhatsApp', '[{"icon":"fa-laptop-file","step_label":"STEP 01","title":"Online Booking & KYC","desc":"Verify 30-year title deeds, 7/12 extracts, and TP sanctions digitally. Reserve your plot from abroad via NRE/NRO transfer and e-KYC."},{"icon":"fa-stamp","step_label":"STEP 02","title":"Embassy / Apostille PoA","desc":"Sign a Special Power of Attorney (SPA) for a trusted representative in India and get it Apostilled (US/UK/EU) or Indian Embassy attested (UAE/Gulf)."},{"icon":"fa-credit-card","step_label":"STEP 03","title":"IGR & GRAS Online Payment","desc":"Our legal desk handles PoA adjudication, Public Data Entry (PDE) on IGR Maharashtra, online GRAS stamp duty payment, and SRO slot booking."},{"icon":"fa-file-circle-check","step_label":"STEP 04","title":"Digital Index II & 7/12","desc":"Your PoA holder completes Sub-Registrar biometrics on your behalf. Receive your registered Sale Deed, online Index II, and 7/12 mutation digitally."}]', 'Required Documents', 'NRI <span>Documentation Checklist</span>', '[{"label":"Valid Passport & Visa / OCI / PIO Card:","text":"Self-attested copy for KYC & registration."},{"label":"Indian PAN Card:","text":"Mandatory for property registration in Maharashtra."},{"label":"NRE / NRO Bank Account:","text":"For compliant booking payments and stamp duty."},{"label":"Power of Attorney (If not visiting):","text":"Attested by the Indian Embassy / Consulate."}]', 'Direct NRI Advisory', 'Speak with our <span>NRI Desk</span>', 'Schedule a WhatsApp video tour of Amrutsiddhi or request the Town Planning sanction & 30-year legal title pack directly.', 'WhatsApp NRI Desk', '+91 84469 15896', 'Email Advisory', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

SET @has_nri_box = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'nri_settings' AND COLUMN_NAME = 'online_box_eyebrow'
);
SET @alter_nri_sql = IF(
  @has_nri_box = 0,
  'ALTER TABLE `nri_settings`
    ADD COLUMN `online_box_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `online_subtitle`,
    ADD COLUMN `online_box_desc` text COLLATE utf8mb4_unicode_ci AFTER `online_box_eyebrow`,
    ADD COLUMN `online_badge1` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `online_box_desc`,
    ADD COLUMN `online_badge2` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `online_badge1`,
    ADD COLUMN `online_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `online_badge2`',
  'SELECT 1'
);
PREPARE stmt_nri FROM @alter_nri_sql;
EXECUTE stmt_nri;
DEALLOCATE PREPARE stmt_nri;

CREATE TABLE IF NOT EXISTS `home_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cap_active` tinyint(1) NOT NULL DEFAULT 1,
  `cap_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cap_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cap_subtitle` text COLLATE utf8mb4_unicode_ci,
  `capabilities` longtext COLLATE utf8mb4_unicode_ci,
  `app_active` tinyint(1) NOT NULL DEFAULT 1,
  `app_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_desc` text COLLATE utf8mb4_unicode_ci,
  `app_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_play_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_store_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metrics_active` tinyint(1) NOT NULL DEFAULT 1,
  `metrics_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metrics_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metrics_trust_pill` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metrics` longtext COLLATE utf8mb4_unicode_ci,
  `process_active` tinyint(1) NOT NULL DEFAULT 1,
  `process_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `process_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `process_subtitle` text COLLATE utf8mb4_unicode_ci,
  `process_steps` longtext COLLATE utf8mb4_unicode_ci,
  `walkthrough_active` tinyint(1) NOT NULL DEFAULT 1,
  `walkthrough_bg` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `walkthrough_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `walkthrough_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `walkthrough_desc` text COLLATE utf8mb4_unicode_ci,
  `walkthrough_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `walkthrough_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `walkthrough_play_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating_score` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '4.90',
  `rating_label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT '1,480+ Verified Buyers',
  `approval_chips` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `home_settings` (`id`, `cap_active`, `cap_eyebrow`, `cap_title`, `cap_subtitle`, `capabilities`, `app_active`, `app_eyebrow`, `app_title`, `app_desc`, `app_image`, `metrics_active`, `metrics_eyebrow`, `metrics_title`, `metrics_trust_pill`, `metrics`, `process_active`, `process_eyebrow`, `process_title`, `process_subtitle`, `process_steps`, `walkthrough_active`, `walkthrough_bg`, `walkthrough_eyebrow`, `walkthrough_title`, `walkthrough_desc`, `walkthrough_btn_text`, `walkthrough_btn_url`, `walkthrough_play_url`, `rating_score`, `rating_label`, `approval_chips`, `created_at`, `updated_at`) VALUES
(1, 1, 'Residential Land Development', 'Trusted Nagpur <span>residential land developers</span>', 'From raw land acquisition to Town Planning sanction and full site development, we deliver ready-to-build residential plots for families and investors.', '[{"icon":"fa-map-location-dot","title":"Sanctioned Residential Layouts","desc":"NA & Town Planning sanctioned layouts with wide 12m & 15m paved roads and landscaped open spaces.","tag":"NA & TP Sanctioned","url":"/projects"},{"icon":"fa-file-shield","title":"Clear 7/12 & Legal Titles","desc":"30-year vetted title search, plot demarcation, and bank loan pre-approvals from leading national banks.","tag":"100% Bank Loanable","url":"/about"},{"icon":"fa-road","title":"Ready Site Infrastructure","desc":"Grand entrance gates, compound boundary walls, electricity lines, water supply, and drainage ready upfront.","tag":"Ready Before Registry","url":"/projects"},{"icon":"fa-building-columns","title":"Direct Developer Plots","desc":"Transparent square-foot pricing with zero brokerage, direct sale-deed support, and guided site visits.","tag":"Zero Brokerage · Direct Sale","url":"/contact"}]', 1, 'Mobile App · Launching Soon', 'All-in-one app for <span>construction &amp; materials</span>', 'Once your plot is registered, build effortlessly. Our upcoming mobile app delivers verified building materials, trusted civil contractors, and transparent cost tracking right to your site.', 'assets/img/app-hand-mockup.webp', 1, 'Proven Track Record', 'Numbers built on <span>clear-title delivery</span>', '100% On-Time Handover Since 2008', '[{"icon":"fa-calendar-check","tag":"Since 2008","target":"18","suffix":"+","title":"Years of Land Development","desc":"Consistent growth across high-value urban corridors.","bar_width":"92%"},{"icon":"fa-layer-group","tag":"Delivered","target":"24","suffix":"+","title":"Gated Layouts Completed","desc":"RERA & NMRDA sanctioned townships with ready roads.","bar_width":"86%"},{"icon":"fa-compass","tag":"Master-Planned","target":"650","suffix":"+","title":"Acres Developed","desc":"Engineered with underground utilities & civic parks.","bar_width":"88%"},{"icon":"fa-users","tag":"Verified","target":"4200","suffix":"+","title":"Satisfied Plot Owners","desc":"Families & investors holding clear-title assets.","bar_width":"96%"}]', 1, 'How We Work', 'A transparent path from <span>site visit to registration</span>', 'Zero hidden charges. Our in-house legal and advisory desk guides every step through sub-registrar execution.', '[{"title":"Guided Site Visit","desc":"Tour the layout in person, inspect road widths, parks, and surrounding growth corridors."},{"title":"Plot Selection","desc":"Pick your preferred dimension, Vaastu facing, or corner plot and lock pricing."},{"title":"Legal & Bank Check","desc":"Review our 30-year legal dossier and avail fast-track loans from leading banks."},{"title":"Deed & Handover","desc":"Seamless registration, title transfer, and physical demarcation of your plot."}]', 1, 'assets/img/hero-layout-2.jpg', 'On-Site & Virtual Tour', 'Walk through your future plot today', 'Schedule a guided site visit or live drone walkthrough with our property advisors to inspect available corner and park-facing plots.', 'Schedule Site Visit', '/contact', '/media', '4.90', '1,480+ Verified Buyers', '["MahaRERA Registered","NMRDA Sanctioned","SBI Pre-Approved","HDFC Bank","ICICI Bank","Axis Bank"]', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

CREATE TABLE IF NOT EXISTS `acee_inclusive_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gap_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_subtitle` text COLLATE utf8mb4_unicode_ci,
  `gap_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_stat_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_stat_desc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_badges` longtext COLLATE utf8mb4_unicode_ci,
  `gap_items` longtext COLLATE utf8mb4_unicode_ci,
  `id_brand` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_member_badge` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_card_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_card_sub` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_exclusivity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_pillars` longtext COLLATE utf8mb4_unicode_ci,
  `journey_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `journey_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `journey_subtitle` text COLLATE utf8mb4_unicode_ci,
  `stages` longtext COLLATE utf8mb4_unicode_ci,
  `hw_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hw_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hw_subtitle` text COLLATE utf8mb4_unicode_ci,
  `hw_steps` longtext COLLATE utf8mb4_unicode_ci,
  `app_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_subtitle` text COLLATE utf8mb4_unicode_ci,
  `app_cta_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_features` longtext COLLATE utf8mb4_unicode_ci,
  `trust_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trust_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trust_subtitle` text COLLATE utf8mb4_unicode_ci,
  `trust_disclaimer` text COLLATE utf8mb4_unicode_ci,
  `trust_items` longtext COLLATE utf8mb4_unicode_ci,
  `roles_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `roles_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `roles` longtext COLLATE utf8mb4_unicode_ci,
  `promise_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promise_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promise_points` longtext COLLATE utf8mb4_unicode_ci,
  `promise_quote` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promise_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promise_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_desc` text COLLATE utf8mb4_unicode_ci,
  `dl_badge` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_btn_text` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_play_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dl_store_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `acee_inclusive_settings` (`id`, `gap_eyebrow`, `gap_title`, `gap_subtitle`, `gap_number`, `gap_stat_title`, `gap_stat_desc`, `gap_badges`, `gap_items`, `id_brand`, `id_member_badge`, `id_card_title`, `id_card_sub`, `id_exclusivity`, `id_eyebrow`, `id_title`, `id_pillars`, `journey_eyebrow`, `journey_title`, `journey_subtitle`, `stages`, `hw_eyebrow`, `hw_title`, `hw_subtitle`, `hw_steps`, `app_eyebrow`, `app_title`, `app_subtitle`, `app_cta_text`, `app_cta_url`, `app_features`, `trust_eyebrow`, `trust_title`, `trust_subtitle`, `trust_disclaimer`, `trust_items`, `roles_eyebrow`, `roles_title`, `roles`, `promise_eyebrow`, `promise_title`, `promise_points`, `promise_quote`, `promise_btn_text`, `promise_btn_url`, `dl_eyebrow`, `dl_title`, `dl_desc`, `dl_badge`, `dl_btn_text`, `dl_btn_url`, `created_at`, `updated_at`) VALUES
(1, 'The Gap', 'After the plot, <span>who do you call?</span>', 'Today a plot owner meets a new stranger at every stage and has to trust each one alone.', '8', 'calls. Eight strangers.', 'No single point of trust — until ACEE Inclusive unites Plot, Home & Care.', '["Plot","Home","Care"]', '[{"title":"Fencing","icon":"fa-border-all"},{"title":"Architecture","icon":"fa-compass-drafting"},{"title":"Sanction liaison","icon":"fa-file-signature"},{"title":"Contractor","icon":"fa-helmet-safety"},{"title":"Plumber","icon":"fa-faucet-drip"},{"title":"Waterproofing expert","icon":"fa-droplet"},{"title":"Painter","icon":"fa-paint-roller"},{"title":"Interior designer","icon":"fa-couch"}]', 'ACEE INCLUSIVE', 'MEMBER', 'ACEE ID', 'PLOT OWNER · DIGITAL PASSPORT', 'Exclusively for clients who bought a plot from ACEE', 'The ACEE ID', 'Your plot''s <span>passport.</span>', '[{"title":"Documents","desc":"Every step of the paperwork, tracked.","icon":"fa-folder-open"},{"title":"Construction","desc":"Live status, whenever you want to look.","icon":"fa-chart-line"},{"title":"Services","desc":"Approved partners, booked in a few taps.","icon":"fa-handshake"},{"title":"Support","desc":"ACEE is one message away.","icon":"fa-headset"}]', 'The Journey', 'From plot to home, <span>in five stages.</span>', 'Step-by-step execution from boundary fencing to interior styling and lifelong home maintenance.', '[{"title":"Secure your land","desc":"Fencing and compound walls"},{"title":"Design it. Sanction it.","desc":"Architecture, structure and approvals, with liaisoning done for you"},{"title":"Build it, turnkey","desc":"One team, from plot to bungalow"},{"title":"Style it","desc":"Modular kitchens, wardrobes, ceilings and finishing"},{"title":"Keep it like new","desc":"Plumbing, paint and waterproofing, even if you built elsewhere"}]', 'How It Works', 'Four steps. <span>Zero chasing.</span>', 'Your plot purchase unlocks your private ACEE ID — giving you instant access to every vetted partner and live milestone.', '[{"title":"Buy from ACEE","desc":"Your plot is your entry ticket.","icon":"fa-key"},{"title":"Get your ACEE ID","desc":"We share your ID and password.","icon":"fa-id-badge"},{"title":"Choose a service","desc":"Pick a stage or search.","icon":"fa-sliders"},{"title":"Get it done","desc":"An approved partner delivers. You track it.","icon":"fa-circle-check"}]', 'Inside Your ACEE ID', 'Everything in <span>your pocket.</span>', 'Select a capability to preview how ACEE Inclusive keeps you in full control after plot purchase.', 'Request ACEE ID Demo', '/contact', '[{"tab_label":"Track every document and approval","icon":"fa-file-circle-check","module_title":"Digital Document Vault","badge":"100% Verified","desc":"7/12 extracts, Town Planning sanction, Sale Deed, and mutation copies — organized and downloadable 24/7.","foot":"Documents verified · Ready"},{"tab_label":"See live construction status","icon":"fa-bars-progress","module_title":"Live Site Progress","badge":"65% Complete","desc":"Follow Foundation, Plinth, Slab, and Finishing milestones with timestamped engineer inspection updates.","foot":"Foundation · In Progress"},{"tab_label":"Book approved partners in a few taps","icon":"fa-calendar-check","module_title":"Verified Partner Booking","badge":"8 Categories","desc":"Schedule fencing, architecture, sanction liaison, turnkey civil build, waterproofing, or interiors with one tap.","foot":"Partner Assigned · 24h SLA"},{"tab_label":"Rate every job you receive","icon":"fa-star","module_title":"Quality & Rating System","badge":"4.9 / 5 Avg","desc":"Every completed job is reviewed and rated by ACEE plot owners to keep partner quality consistently high.","foot":"Verified Family Review"},{"tab_label":"Message ACEE support any time","icon":"fa-comments","module_title":"Dedicated ACEE Desk","badge":"Direct Chat","desc":"Need clarification on sanctions, timelines, or partner scope? Message your ACEE coordinator directly in-app.","foot":"Avg Response · Under 15m"}]', 'The Trust Framework', 'Trust is built <span>into every job.</span>', 'Every service provider inside ACEE Inclusive passes a strict 4-tier verification protocol before serving a single family.', 'Services are provided by independent ACEE-approved partners. Final scope and price are agreed with the partner.', '[{"title":"Registered","desc":"Every partner is registered with ACEE.","icon":"fa-id-card-clip"},{"title":"Checked","desc":"Verified by ACEE before approval.","icon":"fa-user-check"},{"title":"Approved only","desc":"Only approved experts, only for ACEE families.","icon":"fa-shield-halved"},{"title":"Rated by you","desc":"Every job is tracked and rated.","icon":"fa-star"}]', 'Who It Serves', 'Built for <span>everyone in the chain.</span>', '[{"tab_label":"01 · Plot Owner","title":"Plot Owner","subtitle":"End-to-end support after the purchase.","desc":"Access your digital 7/12 & sanction vault, track live construction milestones, and book verified contractors without chasing.","icon":"fa-house-user"},{"tab_label":"02 · Referrer","title":"Referrer","subtitle":"Tracks the live status of the plot they referred.","desc":"Stay updated on booking, registration, and milestone progress for every family you introduce to ACEE Infra.","icon":"fa-user-group"},{"tab_label":"03 · Approved Partner","title":"Approved Partner","subtitle":"Steady, verified work from ACEE families.","desc":"Connect directly with verified ACEE plot owners for fencing, architecture, turnkey build, and maintenance contracts.","icon":"fa-handshake"},{"tab_label":"04 · ACEE Team","title":"ACEE Team","subtitle":"Business handled without hassle, from papers to service.","desc":"Coordinate documentation, sanction updates, and partner quality audits cleanly from one unified workspace.","icon":"fa-building-shield"}]', 'Our Promise', 'Trust. <span style="color:#e5c158;">Reliability.</span>', '["We tell you where things stand.","We send only approved experts.","We stay after the sale."]', 'When everyone is included, everyone wins.', 'Talk to Us', '/contact', 'Download ACEE Inclusive', 'Ready to unlock your <span>ACEE ID?</span>', 'Download the ACEE Inclusive App on Android or iOS — exclusively for ACEE plot owners to track documents, live construction, and approved partners.', 'Plot Owner Access Only', 'Request Your ACEE ID', '/contact', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

SET FOREIGN_KEY_CHECKS = 1;
