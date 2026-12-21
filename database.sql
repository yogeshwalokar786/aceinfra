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
  `overview` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `publication` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `bio` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assets/img/director-placeholder.svg',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

INSERT INTO `projects` (`id`, `slug`, `name`, `category`, `status`, `location`, `price`, `acres`, `sizes`, `approval`, `rera`, `image`, `overview`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'amrutsiddhi', 'Amrutsiddhi', 'ready', 'Flagship Township', 'Mouza Deoli (Nistane), Kh. No. 21/1,4,5 · Butibori / MIHAN, Nagpur', 'On Request', '47 Acres · 463 Premium Plots', '1,440 – 6,000+ Sq.Ft', 'Town Planning Sanctioned · CREDAI Nagpur Metro', 'Mouza Deoli (Nistane) Kh. No. 21/1, 21/4, 21/5', 'assets/img/hero-layout-1.jpg', 'Welcome to Amrutsiddhi, a sprawling 47-acre gated community of 463 premium plots at Mouza Deoli (Nistane), Kh. No. 21/1,4,5. Positioned 5 mins from Butibori Metro Station and 15 mins from Samruddhi Circle near the 1,710-acre New Nagpur IBFC and 3,846-acre Butibori MIDC-II, Amrutsiddhi offers 12m & 15m wide tar roads, electricity, common water well supply, 20% open space & public utility land, and Town Planning sanction.', 1, NOW(), NOW()),
(2, 'emerald-enclave', 'Ace Emerald Enclave', 'ready', 'Ready to Register', 'Wardha Road Corridor · Nagpur', '₹4,499 / sq.ft', '28 Acres · 340 Villa Plots', '1,200 – 2,400 Sq.Ft', 'MahaRERA & NMRDA Sanctioned', 'P50500048210', 'assets/img/hero-layout-1.jpg', 'Spread across 28 lush acres off Wardha Road, Ace Emerald Enclave offers 340 MahaRERA-approved villa plots with 40ft & 60ft RCC roads, underground power & fiber, and immediate registration readiness.', 2, NOW(), NOW()),
(3, 'meridian-greens', 'Ace Meridian Greens', 'ready', 'Ready to Register', 'MIHAN Growth Corridor · Nagpur', '₹3,850 / sq.ft', '42 Acres · 490 Gated Plots', '1,500 – 3,000 Sq.Ft', 'MahaRERA & NMRDA Sanctioned', 'P50500049104', 'assets/img/hero-layout-2.jpg', 'Strategically located in the high-appreciation MIHAN Airport Corridor, Ace Meridian Greens spans 42 acres with grand entrance boulevards, landscaped parks, and pre-approved loans from SBI, HDFC, and ICICI.', 3, NOW(), NOW()),
(4, 'crest-boulevard', 'Ace Crest Boulevard', 'ongoing', 'Ongoing Phase II', 'Besa-Beltarodi Belt · Nagpur', '₹4,150 / sq.ft', '19 Acres · 210 Villa Plots', '1,200 – 4,000 Sq.Ft', 'MahaRERA Sanctioned', 'P50500051218', 'assets/img/feature-plot.jpg', 'Nestled in the Besa-Beltarodi residential belt, Ace Crest Boulevard features Phase II villa plots with a completed community clubhouse, jogging tracks, and 100% underground utilities.', 4, NOW(), NOW()),
(5, 'horizon-estates', 'Ace Horizon Estates', 'upcoming', 'New Launch', 'Samruddhi Expressway Junction · Nagpur', '₹3,499 / sq.ft', '35 Acres · 410 Corner & Park Plots', '1,500 – 2,400 Sq.Ft', 'MahaRERA Approved', 'P50500054622', 'assets/img/hero-layout-1.jpg', 'Positioned at the Samruddhi Expressway Junction growth node, Ace Horizon Estates brings 35 acres of master-planned corner and park-facing plots engineered for strong capital appreciation.', 5, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `category` = VALUES(`category`), `status` = VALUES(`status`), `location` = VALUES(`location`), `price` = VALUES(`price`), `acres` = VALUES(`acres`), `sizes` = VALUES(`sizes`), `approval` = VALUES(`approval`), `rera` = VALUES(`rera`), `image` = VALUES(`image`), `overview` = VALUES(`overview`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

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

INSERT INTO `careers` (`id`, `title`, `department`, `department_label`, `description`, `employment_type`, `location`, `experience`, `search_keywords`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Senior Civil Site Engineer', 'engineering', 'Engineering', 'Lead layout road execution, stormwater drainage, underground utility trenches, and quality audits.', 'Full-Time', 'Nagpur', '5+ Years Exp', 'senior civil site engineer nagpur roads', 1, 1, NOW(), NOW()),
(2, 'Urban Layout & CAD Planner', 'engineering', 'Engineering', 'Design NMRDA/RERA-compliant master plans, road geometries, park zoning, and plot demarcation drawings.', 'Full-Time', 'Wardha Road Office', '3+ Years Exp', 'autocad urban layout planner cad design nagpur', 1, 2, NOW(), NOW()),
(3, 'Senior Property Advisor (Plotted Sales)', 'sales', 'Sales & Advisory', 'Guide HNI families and investors through site visits, plot selection, and bank loan coordination.', 'Full-Time', 'Wardha Road / MIHAN', '3+ Years Exp', 'senior property advisor plotted sales wardha road mihan', 1, 3, NOW(), NOW()),
(4, 'Client Relations & Handover Executive', 'sales', 'Sales & Advisory', 'Coordinate post-booking documentation, bank disbursements, sub-registrar scheduling, and title handover.', 'Full-Time', 'Nagpur', '2+ Years Exp', 'crm client relations executive registration handover', 1, 4, NOW(), NOW()),
(5, 'Legal & RERA Compliance Executive', 'legal', 'Legal & RERA', 'Manage 30-year title due diligence, NMRDA sanctioning, MahaRERA filings, and sale deed execution.', 'Full-Time', 'Wardha Road Office', '4+ Years Exp', 'legal rera compliance executive deeds nmrda maharera', 1, 5, NOW(), NOW()),
(6, 'Land Acquisition Manager', 'acquisition', 'Land Acquisition', 'Identify high-growth urban land parcels, evaluate zoning norms, and structure joint development terms.', 'Full-Time', 'Nagpur', '6+ Years Exp', 'land acquisition manager joint development nagpur', 1, 6, NOW(), NOW())
ON DUPLICATE KEY UPDATE `department` = VALUES(`department`), `department_label` = VALUES(`department_label`), `description` = VALUES(`description`), `location` = VALUES(`location`), `experience` = VALUES(`experience`), `search_keywords` = VALUES(`search_keywords`), `is_active` = VALUES(`is_active`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

INSERT INTO `team_members` (`id`, `name`, `role`, `bio`, `photo`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Mr. Mahesh Balpande', 'Managing Director', '18+ years spearheading land acquisition, township planning, and statutory governance.', 'assets/img/director-placeholder.svg', 1, NOW(), NOW()),
(2, 'Arjun Kulkarni', 'Head of Civil Engineering', 'Oversees 40ft & 60ft RCC roads, underground power grids, and STP infrastructure.', 'assets/img/director-placeholder.svg', 2, NOW(), NOW()),
(3, 'Priya Deshmukh', 'VP — Legal & RERA', 'Leads 30-year parent-deed audits, NMRDA/MahaRERA approvals, and bank empanelment.', 'assets/img/director-placeholder.svg', 3, NOW(), NOW()),
(4, 'Rohan Sharma', 'Director — Advisory', 'Guides plot buyers and NRI investors on corridor appreciation and site selection.', 'assets/img/director-placeholder.svg', 4, NOW(), NOW())
ON DUPLICATE KEY UPDATE `role` = VALUES(`role`), `bio` = VALUES(`bio`), `photo` = VALUES(`photo`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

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

SET FOREIGN_KEY_CHECKS = 1;
