-- ============================================================================
-- Himalaya Infra Projects — MySQL / MariaDB Schema & RBAC Seed
-- Import directly into database `u171790771_himalaya` via phpMyAdmin
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Laravel Core Tables
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Multi-Admin, Staff Roles & Permissions Tables
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `is_system` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `module` VARCHAR(80) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`),
  KEY `permissions_module_index` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permission_role` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_super_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `last_login_at` TIMESTAMP NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`),
  KEY `admins_role_id_foreign` (`role_id`),
  CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_permission` (
  `admin_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`admin_id`, `permission_id`),
  KEY `admin_permission_permission_id_foreign` (`permission_id`),
  CONSTRAINT `admin_permission_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  CONSTRAINT `admin_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Seed Roles, Permissions & Default Super Admin
-- ----------------------------------------------------------------------------

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`) VALUES
(1, 'Super Admin', 'super-admin', 'Full unrestricted access across all modules, admins, staff, and roles.', 1),
(2, 'Admin', 'admin', 'Manages projects, media, blogs, careers, and client enquiries.', 1),
(3, 'Staff', 'staff', 'Handles customer enquiries and career applications.', 0),
(4, 'Content Editor', 'editor', 'Publishes and updates media clippings and blog articles.', 0)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`);

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`) VALUES
(1, 'Manage Projects', 'projects.manage', 'Projects'),
(2, 'Manage Media', 'media.manage', 'Media'),
(3, 'Manage Blogs', 'blogs.manage', 'Blogs'),
(4, 'Manage Careers', 'careers.manage', 'Careers'),
(5, 'Manage Enquiries', 'enquiries.manage', 'Enquiries'),
(6, 'Manage Admins & Staff', 'admins.manage', 'Access Control'),
(7, 'Manage Roles & Permissions', 'roles.manage', 'Access Control')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `module` = VALUES(`module`);

-- Super Admin (all 7 permissions)
INSERT IGNORE INTO `permission_role` (`permission_id`, `role_id`) VALUES
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1), (6, 1), (7, 1),
-- Admin (Projects, Media, Blogs, Careers, Enquiries)
(1, 2), (2, 2), (3, 2), (4, 2), (5, 2),
-- Staff (Careers, Enquiries)
(4, 3), (5, 3),
-- Content Editor (Media, Blogs)
(2, 4), (3, 4);

-- Default Super Admin Login: admin@himalayainfra.com / Admin@12345
INSERT IGNORE INTO `admins` (`id`, `name`, `email`, `password`, `role_id`, `is_active`, `is_super_admin`) VALUES
(1, 'Super Admin', 'admin@himalayainfra.com', '$2y$10$L0LXgEW3F1lpxN.vIcAWDunDRiheKAWietCOyYZBdq0sXzbmCBr4i', 1, 1, 1);

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_12_08_000001_create_roles_and_permissions_tables', 1),
('2026_12_08_000002_create_admins_table', 1),
('2026_12_09_000001_create_blog_categories_table', 2),
('2026_12_09_000002_create_blogs_table', 2),
('2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
('2026_12_10_000001_create_job_postings_table', 3),
('2026_12_10_000002_create_job_applications_table', 3),
('2026_12_10_000003_create_hero_slides_table', 4),
('2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
('2026_12_10_000005_create_projects_table', 5),
('2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
('2026_12_10_000007_add_brochure_path_to_projects_table', 5);

-- ----------------------------------------------------------------------------
-- 4. Blog Categories & Blogs Tables (with SEO & Open Graph Fields)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) NULL DEFAULT NULL,
  `meta_description` TEXT NULL DEFAULT NULL,
  `meta_keywords` VARCHAR(500) NULL DEFAULT NULL,
  `canonical_url` VARCHAR(500) NULL DEFAULT NULL,
  `og_title` VARCHAR(255) NULL DEFAULT NULL,
  `og_description` TEXT NULL DEFAULT NULL,
  `robots` VARCHAR(50) NOT NULL DEFAULT 'index, follow',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blogs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `excerpt` TEXT NULL DEFAULT NULL,
  `content` LONGTEXT NULL DEFAULT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `image_alt` VARCHAR(255) NULL DEFAULT NULL,
  `author_name` VARCHAR(255) NULL DEFAULT NULL,
  `reading_time` VARCHAR(40) NULL DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `meta_title` VARCHAR(255) NULL DEFAULT NULL,
  `meta_description` TEXT NULL DEFAULT NULL,
  `meta_keywords` VARCHAR(500) NULL DEFAULT NULL,
  `canonical_url` VARCHAR(500) NULL DEFAULT NULL,
  `og_title` VARCHAR(255) NULL DEFAULT NULL,
  `og_description` TEXT NULL DEFAULT NULL,
  `og_image` VARCHAR(255) NULL DEFAULT NULL,
  `robots` VARCHAR(50) NOT NULL DEFAULT 'index, follow',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `blogs_blog_category_id_foreign` (`blog_category_id`),
  CONSTRAINT `blogs_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Job Postings & Career Applications Tables
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `job_postings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `type` VARCHAR(20) NOT NULL DEFAULT 'job',
  `badge` VARCHAR(255) NOT NULL DEFAULT 'Full-Time · Nagpur',
  `experience` VARCHAR(255) NULL DEFAULT NULL,
  `requirements` VARCHAR(255) NULL DEFAULT NULL,
  `description` TEXT NOT NULL,
  `location` VARCHAR(255) NOT NULL DEFAULT 'Nagpur, Maharashtra',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_postings_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_posting_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `position_title` VARCHAR(255) NOT NULL,
  `applicant_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `resume_path` VARCHAR(255) NULL DEFAULT NULL,
  `note` TEXT NULL DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `job_applications_job_posting_id_foreign` (`job_posting_id`),
  CONSTRAINT `job_applications_job_posting_id_foreign` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `job_postings` (`id`, `title`, `slug`, `type`, `badge`, `experience`, `requirements`, `description`, `location`, `is_active`, `sort_order`) VALUES
(1, 'Civil Engineer', 'civil-engineer', 'job', 'Full-Time · Nagpur', '4+ Years Exp.', 'B.E. / B.Tech Civil • M.Tech Preferred', 'Work across our residential and commercial projects in Nagpur. Candidates must have at least 4 years of experience in medium or large-scale construction. A Master’s degree in Construction Management will be preferred. Compensation is aligned with education and relevant experience.', 'Nagpur, Maharashtra', 1, 1),
(2, 'Junior Architect', 'junior-architect', 'job', 'Full-Time · Nagpur', '2+ Years Exp.', 'B.Arch • AutoCAD / Design Coordination', 'Join our 450-unit residential development team to coordinate with our principal architect, landscape architects, interior designers, project managers, and site/structural engineers. You will understand customer requirements and contribute to project design and planning. Minimum 2 years of experience is mandatory.', 'Nagpur, Maharashtra', 1, 2),
(3, 'Project Manager', 'project-manager', 'job', 'Leadership · Nagpur', '10+ Years Exp.', 'Planning, Estimation & Consultant Lead', 'Lead overall project planning, management, estimation, execution, and inspection for our residential developments. Responsible for end-to-end delivery timelines and seamless coordination across all external agencies and consultants. Minimum 10 years of experience is preferred.', 'Nagpur, Maharashtra', 1, 3),
(4, 'Civil Supervisor', 'civil-supervisor', 'job', 'Site Execution · Nagpur', '10+ Years Exp.', 'Drawing Interpretation & QA/QC', 'Drive on-site execution and inspection of residential projects while ensuring high quality and timely progress. Must be able to accurately read and interpret architectural and structural drawings, and coordinate closely with architects, consultants, and contractors. Minimum 10 years of experience is preferred.', 'Nagpur, Maharashtra', 1, 4),
(5, 'Civil Engineering Site Intern', 'civil-engineering-site-intern', 'internship', 'Internship · Nagpur', '3 – 6 Months', 'Final-Year B.E. / B.Tech Civil', 'Gain hands-on exposure to RCC execution, bar-bending schedules, quality assurance, and site supervision alongside our senior project managers on active Nagpur residential and commercial sites.', 'Nagpur, Maharashtra', 1, 5),
(6, 'Architectural Studio Intern', 'architectural-studio-intern', 'internship', 'Internship · Nagpur', '6 Months', 'B.Arch Practical Training', 'Work closely with our architectural and design coordination team on working drawings, elevation detailing, interior layouts, and sustainable IGBC-aligned residential planning.', 'Nagpur, Maharashtra', 1, 6);

-- ----------------------------------------------------------------------------
-- 6. Hero Video & Banner Slider Table
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `media_type` VARCHAR(20) NOT NULL DEFAULT 'video',
  `eyebrow` VARCHAR(255) NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` TEXT NULL DEFAULT NULL,
  `video_path` VARCHAR(255) NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  `primary_btn_text` VARCHAR(100) NULL DEFAULT NULL,
  `primary_btn_url` VARCHAR(255) NULL DEFAULT NULL,
  `primary_btn_color` VARCHAR(20) NULL DEFAULT NULL,
  `secondary_btn_text` VARCHAR(100) NULL DEFAULT NULL,
  `secondary_btn_url` VARCHAR(255) NULL DEFAULT NULL,
  `secondary_btn_color` VARCHAR(20) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `hero_slides` (`id`, `media_type`, `eyebrow`, `title`, `subtitle`, `video_path`, `image_path`, `primary_btn_text`, `primary_btn_url`, `secondary_btn_text`, `secondary_btn_url`, `sort_order`, `is_active`) VALUES
(1, 'video', 'NAGPUR\'S TRUSTED REAL ESTATE GROUP', 'Crafting <em>Timeless</em> Spaces,<br />Built on Trust.', 'Over four decades of sustainable residences and commercial landmarks across Nagpur.', 'assets/himalaya-signature-optimized.mp4', NULL, 'Explore Developments', '#projects', '37+ Years of Legacy', '#legacy', 0, 1),
(2, 'video', 'NAGPUR\'S TRUSTED REAL ESTATE GROUP', 'Himalaya <em>Signature</em><br />Architectural Film.', 'Full-resolution architectural showcase from Himalaya Infra Projects.', 'assets/Himalaya Signature.mp4', NULL, 'Explore Developments', '#projects', '37+ Years of Legacy', '#legacy', 0, 0);

-- ----------------------------------------------------------------------------
-- 7. Projects Table (Full Dynamic Specs, RERA, Map, Amenities & Spatial Layouts)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `projects` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `stage` VARCHAR(20) NOT NULL DEFAULT 'current',
  `status_pill` VARCHAR(255) NULL DEFAULT NULL,
  `badge_label` VARCHAR(255) NULL DEFAULT NULL,
  `short_description` TEXT NULL DEFAULT NULL,
  `subtitle` TEXT NULL DEFAULT NULL,
  `overview_text` TEXT NULL DEFAULT NULL,
  `hero_image` VARCHAR(255) NULL DEFAULT NULL,
  `brochure_path` VARCHAR(255) NULL DEFAULT NULL,
  `location` VARCHAR(255) NOT NULL DEFAULT 'Nagpur',
  `config` VARCHAR(255) NULL DEFAULT NULL,
  `floors` VARCHAR(255) NULL DEFAULT NULL,
  `flats_per_floor` VARCHAR(255) NULL DEFAULT NULL,
  `parking` VARCHAR(255) NULL DEFAULT NULL,
  `status_year` VARCHAR(255) NULL DEFAULT NULL,
  `rera_number` VARCHAR(255) NULL DEFAULT NULL,
  `rera_url` VARCHAR(255) NULL DEFAULT NULL,
  `map_lat` DECIMAL(10,7) NULL DEFAULT NULL,
  `map_lng` DECIMAL(10,7) NULL DEFAULT NULL,
  `pillars` JSON NULL DEFAULT NULL,
  `amenities` JSON NULL DEFAULT NULL,
  `spatial_layouts` JSON NULL DEFAULT NULL,
  `gallery` JSON NULL DEFAULT NULL,
  `meta_title` VARCHAR(255) NULL DEFAULT NULL,
  `meta_description` TEXT NULL DEFAULT NULL,
  `meta_keywords` VARCHAR(500) NULL DEFAULT NULL,
  `canonical_url` VARCHAR(500) NULL DEFAULT NULL,
  `og_title` VARCHAR(255) NULL DEFAULT NULL,
  `og_description` TEXT NULL DEFAULT NULL,
  `og_image` VARCHAR(255) NULL DEFAULT NULL,
  `robots` VARCHAR(50) NOT NULL DEFAULT 'index, follow',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `projects` (`id`, `name`, `slug`, `stage`, `status_pill`, `badge_label`, `short_description`, `subtitle`, `overview_text`, `hero_image`, `location`, `config`, `floors`, `flats_per_floor`, `parking`, `status_year`, `rera_number`, `rera_url`, `map_lat`, `map_lng`, `pillars`, `amenities`, `spatial_layouts`, `gallery`, `meta_title`, `meta_description`, `robots`, `sort_order`, `is_active`) VALUES
(1, 'Himalaya Signature', 'signature', 'current', 'CURRENT · ONGOING · SHIVAJI NAGAR', 'Current · Ongoing', 'Himalaya Signature in Shivaji Nagar, Nagpur — Flat No. 101 – 601 crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Signature in Shivaji Nagar, Nagpur — Flat No. 101 – 601 built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-signature.jpg', 'Shivaji Nagar, Nagpur', 'Flat No. 101 – 601', 'G + 6 Floors', '1 Exclusive Flat', '2 Covered Car Parks', 'Ongoing · Current', 'P50500054321', 'https://maharera.maharashtra.gov.in/', 21.1489, 79.0476, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"3D Isometric Floor Plan (101 – 601)","description":"Thoughtfully planned Flat No. 101 – 601 in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/k-flat-101.png"}]', '[{"image":"assets\\/signature-gallery-1.jpg","caption":"Entrance Reception & Lobby"},{"image":"assets\\/signature-gallery-2.jpg","caption":"Lift Lobby & Floor Foyer"},{"image":"assets\\/signature-gallery-3.jpg","caption":"Front Twilight Elevation"},{"image":"assets\\/signature-gallery-4.jpg","caption":"Side Architectural Perspective"},{"image":"assets\\/signature-gallery-5.jpg","caption":"Living & Dining Interior"},{"image":"assets\\/signature-gallery-6.jpg","caption":"Formal Living Lounge"},{"image":"assets\\/signature-gallery-7.jpg","caption":"Rooftop Lounge & Fire Pit Deck"},{"image":"assets\\/signature-gallery-8.jpg","caption":"Corner Exterior Elevation"}]', 'Himalaya Signature — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Signature (Current) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 1, 1),
(2, 'Himalaya Sunshine', 'sunshine', 'past', 'COMPLETED · 2017 · DABHA', 'Completed · 2017', 'Himalaya Sunshine in Dabha, Nagpur — Twin Bungalows, Row Houses & Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Sunshine in Dabha, Nagpur — Twin Bungalows, Row Houses & Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Dabha, Nagpur', 'Twin Bungalows, Row Houses & Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2017', NULL, NULL, 21.1696, 78.9981, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Sunshine Layout Overview","description":"Thoughtfully planned Twin Bungalows, Row Houses & Apartments in Dabha, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/sunshine-gallery-1.jpg","caption":"Apartment Towers Elevation"},{"image":"assets\\/sunshine-gallery-2.jpg","caption":"Landscaped Lawn & Tennis Court"},{"image":"assets\\/sunshine-gallery-3.jpg","caption":"3D Isometric Row House Plan"},{"image":"assets\\/sunshine-gallery-4.jpg","caption":"Rooftop Swimming Pool & Deck"},{"image":"assets\\/sunshine-gallery-5.jpg","caption":"Banquet & Clubhouse Hall"},{"image":"assets\\/sunshine-gallery-6.jpg","caption":"Modern Fitness Center"},{"image":"assets\\/sunshine-gallery-7.jpg","caption":"Row House Second Floor Plan"},{"image":"assets\\/sunshine-gallery-8.jpg","caption":"Clubhouse & Rooftop Pool Aerial"}]', 'Himalaya Sunshine — Dabha, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Sunshine (2017) in Dabha, Nagpur by Himalaya Infra Projects.', 'index, follow', 2, 1),
(3, 'Himalaya Empire', 'empire', 'past', 'COMPLETED · 2012 · NARENDRA NAGAR', 'Completed · 2012', 'Himalaya Empire in Narendra Nagar, Nagpur — 2 & 3 BHK Residences crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Empire in Narendra Nagar, Nagpur — 2 & 3 BHK Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Narendra Nagar, Nagpur', '2 & 3 BHK Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2012', NULL, NULL, 21.1057, 79.0619, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Empire Layout Overview","description":"Thoughtfully planned 2 & 3 BHK Residences in Narendra Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Empire — Narendra Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Empire (2012) in Narendra Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 3, 1),
(4, 'Himalaya Galaxy 2', 'himalaya-galaxy-2', 'past', 'COMPLETED · 2011 · AMARAVATI ROAD', 'Completed · 2011', 'Himalaya Galaxy 2 in Amaravati Road, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Galaxy 2 in Amaravati Road, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Amaravati Road, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2011', NULL, NULL, 21.1471, 79.0251, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Galaxy 2 Layout Overview","description":"Thoughtfully planned Residential Apartments in Amaravati Road, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Galaxy 2 — Amaravati Road, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Galaxy 2 (2011) in Amaravati Road, Nagpur by Himalaya Infra Projects.', 'index, follow', 4, 1),
(5, 'Himalaya Annex', 'himalaya-annex', 'past', 'COMPLETED · 2011 · SHIVAJI NAGAR', 'Completed · 2011', 'Himalaya Annex in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Annex in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2011', NULL, NULL, 21.1498, 79.0476, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Annex Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Annex — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Annex (2011) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 5, 1),
(6, 'Himalaya Galaxy 1', 'himalaya-galaxy-1', 'past', 'COMPLETED · 2010 · AMARAVATI ROAD', 'Completed · 2010', 'Himalaya Galaxy 1 in Amaravati Road, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Galaxy 1 in Amaravati Road, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Amaravati Road, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2010', NULL, NULL, 21.148, 79.0251, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Galaxy 1 Layout Overview","description":"Thoughtfully planned Residential Apartments in Amaravati Road, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Galaxy 1 — Amaravati Road, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Galaxy 1 (2010) in Amaravati Road, Nagpur by Himalaya Infra Projects.', 'index, follow', 6, 1),
(7, 'Himalaya Prestige', 'himalaya-prestige', 'past', 'COMPLETED · 2008 · VNIT', 'Completed · 2008', 'Himalaya Prestige in VNIT, Nagpur — Residential Residences crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Prestige in VNIT, Nagpur — Residential Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-capital.jpg', 'VNIT, Nagpur', 'Residential Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2008', NULL, NULL, 21.1223, 79.0506, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Prestige Layout Overview","description":"Thoughtfully planned Residential Residences in VNIT, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-capital.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Prestige — VNIT, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Prestige (2008) in VNIT, Nagpur by Himalaya Infra Projects.', 'index, follow', 7, 1),
(8, 'Himalaya Crown', 'himalaya-crown', 'past', 'COMPLETED · 2006 · LAW COLLEGE SQUARE', 'Completed · 2006', 'Himalaya Crown in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Crown in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2006', NULL, NULL, 21.1446, 79.0636, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Crown Layout Overview","description":"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Crown — Law College Square, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Crown (2006) in Law College Square, Nagpur by Himalaya Infra Projects.', 'index, follow', 8, 1),
(9, 'Himalaya Valley', 'himalaya-valley', 'past', 'COMPLETED · 2004 · AMARAVATI ROAD', 'Completed · 2004', 'Himalaya Valley in Amaravati Road, Nagpur — Residential Enclave crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Valley in Amaravati Road, Nagpur — Residential Enclave built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Amaravati Road, Nagpur', 'Residential Enclave', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2004', NULL, NULL, 21.1489, 79.0251, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Valley Layout Overview","description":"Thoughtfully planned Residential Enclave in Amaravati Road, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Valley — Amaravati Road, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Valley (2004) in Amaravati Road, Nagpur by Himalaya Infra Projects.', 'index, follow', 9, 1),
(10, 'Himalaya Pride', 'himalaya-pride', 'past', 'COMPLETED · 2001 · LAW COLLEGE SQUARE', 'Completed · 2001', 'Himalaya Pride in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Pride in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2001', NULL, NULL, 21.1455, 79.0636, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Pride Layout Overview","description":"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Pride — Law College Square, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Pride (2001) in Law College Square, Nagpur by Himalaya Infra Projects.', 'index, follow', 10, 1),
(11, 'Himalaya Paradise', 'himalaya-paradise', 'past', 'COMPLETED · 2000 · LAW COLLEGE SQUARE', 'Completed · 2000', 'Himalaya Paradise in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Paradise in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2000', NULL, NULL, 21.1464, 79.0636, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Paradise Layout Overview","description":"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Paradise — Law College Square, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Paradise (2000) in Law College Square, Nagpur by Himalaya Infra Projects.', 'index, follow', 11, 1),
(12, 'Himalaya Meridian', 'himalaya-meridian', 'past', 'COMPLETED · 1999 · SHIVAJI NAGAR', 'Completed · 1999', 'Himalaya Meridian in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Meridian in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1999', NULL, NULL, 21.1507, 79.0476, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Meridian Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Meridian — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Meridian (1999) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 12, 1),
(13, 'Him Ganga', 'him-ganga-dhantoli', 'past', 'COMPLETED · 1999 · DHANTOLI', 'Completed · 1999', 'Him Ganga in Dhantoli, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Ganga in Dhantoli, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Dhantoli, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1999', NULL, NULL, 21.1316, 79.0781, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Ganga Layout Overview","description":"Thoughtfully planned Residential Apartments in Dhantoli, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Ganga — Dhantoli, Nagpur | Himalaya Infra Projects', 'Explore Him Ganga (1999) in Dhantoli, Nagpur by Himalaya Infra Projects.', 'index, follow', 13, 1),
(14, 'Himalaya Enclave', 'himalaya-enclave', 'past', 'COMPLETED · 1998 · SHIVAJI NAGAR', 'Completed · 1998', 'Himalaya Enclave in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Enclave in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1998', NULL, NULL, 21.1489, 79.0485, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Enclave Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Enclave — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Enclave (1998) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 14, 1),
(15, 'Himalaya Park 2', 'himalaya-park-2', 'past', 'COMPLETED · 1997 · SHIVAJI NAGAR', 'Completed · 1997', 'Himalaya Park 2 in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Park 2 in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1997', NULL, NULL, 21.1498, 79.0485, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Park 2 Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Park 2 — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Park 2 (1997) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 15, 1),
(16, 'Himalaya Park 1', 'himalaya-park-1', 'past', 'COMPLETED · 1996 · SHIVAJI NAGAR', 'Completed · 1996', 'Himalaya Park 1 in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Park 1 in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1996', NULL, NULL, 21.1507, 79.0485, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Park 1 Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Park 1 — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Park 1 (1996) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 16, 1),
(17, 'Himalaya Classic', 'himalaya-classic', 'past', 'COMPLETED · 1996 · SHIVAJI NAGAR', 'Completed · 1996', 'Himalaya Classic in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Classic in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1996', NULL, NULL, 21.1489, 79.0494, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Classic Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Classic — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Classic (1996) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 17, 1),
(18, 'Himalaya Accord', 'himalaya-accord', 'past', 'COMPLETED · 1995 · LAW COLLEGE SQUARE', 'Completed · 1995', 'Himalaya Accord in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Accord in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1995', NULL, NULL, 21.1446, 79.0645, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Accord Layout Overview","description":"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Accord — Law College Square, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Accord (1995) in Law College Square, Nagpur by Himalaya Infra Projects.', 'index, follow', 18, 1),
(19, 'Himalaya Mansion', 'himalaya-mansion', 'past', 'COMPLETED · 1995 · DHANTOLI', 'Completed · 1995', 'Himalaya Mansion in Dhantoli, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Mansion in Dhantoli, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Dhantoli, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1995', NULL, NULL, 21.1325, 79.0781, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Mansion Layout Overview","description":"Thoughtfully planned Residential Apartments in Dhantoli, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Mansion — Dhantoli, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Mansion (1995) in Dhantoli, Nagpur by Himalaya Infra Projects.', 'index, follow', 19, 1),
(20, 'Himalaya Hills', 'himalaya-hills', 'past', 'COMPLETED · 1994 · RAM NAGAR', 'Completed · 1994', 'Himalaya Hills in Ram Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Hills in Ram Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Ram Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, NULL, 21.1413, 79.0606, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Hills Layout Overview","description":"Thoughtfully planned Residential Apartments in Ram Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Hills — Ram Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Hills (1994) in Ram Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 20, 1),
(21, 'Niyogi Bhawan', 'niyogi-bhawan', 'past', 'COMPLETED · 1994 · DHANTOLI', 'Completed · 1994', 'Niyogi Bhawan in Dhantoli, Nagpur — Residential Landmark crafted with Himalaya Infra Projects\' enduring structural quality.', 'Niyogi Bhawan in Dhantoli, Nagpur — Residential Landmark built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-capital.jpg', 'Dhantoli, Nagpur', 'Residential Landmark', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, NULL, 21.1334, 79.0781, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Niyogi Bhawan Layout Overview","description":"Thoughtfully planned Residential Landmark in Dhantoli, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-capital.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Niyogi Bhawan — Dhantoli, Nagpur | Himalaya Infra Projects', 'Explore Niyogi Bhawan (1994) in Dhantoli, Nagpur by Himalaya Infra Projects.', 'index, follow', 21, 1),
(22, 'Him Ganga', 'him-ganga-pandelayout', 'past', 'COMPLETED · 1994 · PANDE LAYOUT', 'Completed · 1994', 'Him Ganga in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Ganga in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, NULL, 21.1161, 79.0611, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Ganga Layout Overview","description":"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Ganga — Pande Layout, Nagpur | Himalaya Infra Projects', 'Explore Him Ganga (1994) in Pande Layout, Nagpur by Himalaya Infra Projects.', 'index, follow', 22, 1),
(23, 'Him Pushpa', 'him-pushpa', 'past', 'COMPLETED · 1993 · TRIMURTI NAGAR', 'Completed · 1993', 'Him Pushpa in Trimurti Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Pushpa in Trimurti Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Trimurti Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1993', NULL, NULL, 21.1159, 79.0346, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Pushpa Layout Overview","description":"Thoughtfully planned Residential Apartments in Trimurti Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Pushpa — Trimurti Nagar, Nagpur | Himalaya Infra Projects', 'Explore Him Pushpa (1993) in Trimurti Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 23, 1),
(24, 'Him Varsha 2', 'him-varsha-2', 'past', 'COMPLETED · 1993 · PANDE LAYOUT', 'Completed · 1993', 'Him Varsha 2 in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Varsha 2 in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1993', NULL, NULL, 21.117, 79.0611, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Varsha 2 Layout Overview","description":"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Varsha 2 — Pande Layout, Nagpur | Himalaya Infra Projects', 'Explore Him Varsha 2 (1993) in Pande Layout, Nagpur by Himalaya Infra Projects.', 'index, follow', 24, 1),
(25, 'Him Sagar', 'him-sagar', 'past', 'COMPLETED · 1992 · SHIVAJI NAGAR', 'Completed · 1992', 'Him Sagar in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Sagar in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1992', NULL, NULL, 21.1498, 79.0494, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Sagar Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Sagar — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Him Sagar (1992) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 25, 1),
(26, 'Him Varsha 1', 'him-varsha-1', 'past', 'COMPLETED · 1992 · PANDE LAYOUT', 'Completed · 1992', 'Him Varsha 1 in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Varsha 1 in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1992', NULL, NULL, 21.1179, 79.0611, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Varsha 1 Layout Overview","description":"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Varsha 1 — Pande Layout, Nagpur | Himalaya Infra Projects', 'Explore Him Varsha 1 (1992) in Pande Layout, Nagpur by Himalaya Infra Projects.', 'index, follow', 26, 1),
(27, 'Himalaya Visava', 'himalaya-visava', 'past', 'COMPLETED · 1991 · LAW COLLEGE SQUARE', 'Completed · 1991', 'Himalaya Visava in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Visava in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, NULL, 21.1455, 79.0645, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Visava Layout Overview","description":"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Visava — Law College Square, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Visava (1991) in Law College Square, Nagpur by Himalaya Infra Projects.', 'index, follow', 27, 1),
(28, 'Him Shikhar', 'him-shikhar', 'past', 'COMPLETED · 1991 · SHIVAJI NAGAR', 'Completed · 1991', 'Him Shikhar in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Shikhar in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, NULL, 21.1507, 79.0494, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Shikhar Layout Overview","description":"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Shikhar — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Him Shikhar (1991) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 28, 1),
(29, 'Kishor Commercial Complex', 'kishor-commercial-complex', 'past', 'COMPLETED · 1991 · CHHATRAPATI NAGAR', 'Completed · 1991', 'Kishor Commercial Complex in Chhatrapati Nagar, Nagpur — Commercial Complex crafted with Himalaya Infra Projects\' enduring structural quality.', 'Kishor Commercial Complex in Chhatrapati Nagar, Nagpur — Commercial Complex built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-capital.jpg', 'Chhatrapati Nagar, Nagpur', 'Commercial Complex', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, NULL, 21.1096, 79.0671, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Kishor Commercial Complex Layout Overview","description":"Thoughtfully planned Commercial Complex in Chhatrapati Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-capital.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Kishor Commercial Complex — Chhatrapati Nagar, Nagpur | Himalaya Infra Projects', 'Explore Kishor Commercial Complex (1991) in Chhatrapati Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 29, 1),
(30, 'Manoshanti', 'manoshanti', 'past', 'COMPLETED · 1989 · SHIVAJI NAGAR', 'Completed · 1989', 'Manoshanti in Shivaji Nagar, Nagpur — Heritage Residences crafted with Himalaya Infra Projects\' enduring structural quality.', 'Manoshanti in Shivaji Nagar, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Shivaji Nagar, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1989', NULL, NULL, 21.1489, 79.0503, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Manoshanti Layout Overview","description":"Thoughtfully planned Heritage Residences in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Manoshanti — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Manoshanti (1989) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 30, 1),
(31, 'Him Sai', 'him-sai', 'past', 'COMPLETED · 1989 · PANDE LAYOUT', 'Completed · 1989', 'Him Sai in Pande Layout, Nagpur — Heritage Residences crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Sai in Pande Layout, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-sunshine.jpg', 'Pande Layout, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1989', NULL, NULL, 21.1161, 79.062, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Sai Layout Overview","description":"Thoughtfully planned Heritage Residences in Pande Layout, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-sunshine.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Sai — Pande Layout, Nagpur | Himalaya Infra Projects', 'Explore Him Sai (1989) in Pande Layout, Nagpur by Himalaya Infra Projects.', 'index, follow', 31, 1),
(32, 'Him Gauri', 'him-gauri', 'past', 'COMPLETED · 1988 · SHIVAJI NAGAR', 'Completed · 1988', 'Him Gauri in Shivaji Nagar, Nagpur — Heritage Residences crafted with Himalaya Infra Projects\' enduring structural quality.', 'Him Gauri in Shivaji Nagar, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-empire.jpg', 'Shivaji Nagar, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1988', NULL, NULL, 21.1498, 79.0503, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Him Gauri Layout Overview","description":"Thoughtfully planned Heritage Residences in Shivaji Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/project-empire.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Him Gauri — Shivaji Nagar, Nagpur | Himalaya Infra Projects', 'Explore Him Gauri (1988) in Shivaji Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 32, 1),
(33, 'Himalaya Apartment', 'himalaya-apartment', 'past', 'COMPLETED · 1987 · RAVI NAGAR', 'Completed · 1987', 'Himalaya Apartment in Ravi Nagar, Nagpur — Foundational Landmark crafted with Himalaya Infra Projects\' enduring structural quality.', 'Himalaya Apartment in Ravi Nagar, Nagpur — Foundational Landmark built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/hero-architecture.jpg', 'Ravi Nagar, Nagpur', 'Foundational Landmark', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1987', NULL, NULL, 21.1509, 79.0501, '[{"title":"Cross-Ventilated Design","description":"Wide sit-out balconies and corner-open planning for abundant natural light and airflow."},{"title":"RCC Structural Precision","description":"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers."},{"title":"Sustainable Utilities","description":"Rainwater harvesting, solar-ready common systems, and landscaped green zones."}]', '[{"icon":"shield","title":"24\\/7 Security & CCTV","description":"Gated entry, video door phones, and round-the-clock CCTV surveillance."},{"icon":"elevator","title":"High-Speed Elevators","description":"Branded automatic passenger & stretcher lifts with power backup."},{"icon":"bolt","title":"EV Charging & Solar","description":"EV charging points in parking bays and solar lighting for common areas."},{"icon":"droplet","title":"Rainwater Harvesting","description":"IGBC-aligned groundwater recharge pits and water-efficient fixtures."},{"icon":"leaf","title":"Landscaped Sit-Outs","description":"Green terrace\\/podium zones with senior-citizen seating and walkways."},{"icon":"car","title":"Covered Car Parking","description":"Allotted stilt\\/basement parking with wide turning radii."}]', '[{"heading":"Himalaya Apartment Layout Overview","description":"Thoughtfully planned Foundational Landmark in Ravi Nagar, Nagpur.","bullets":["Natural cross-ventilation and daylight","Functional living & dining spaces","Quality RCC construction"],"image":"assets\\/hero-architecture.jpg"}]', '[{"image":"assets\\/gallery-pool.jpg","caption":"Infinity Swimming Pool & Deck"},{"image":"assets\\/gallery-clubhouse.jpg","caption":"Luxury Clubhouse Lounge"},{"image":"assets\\/gallery-lobby.jpg","caption":"Double-Height Entrance Lobby"},{"image":"assets\\/hero-architecture.jpg","caption":"Exterior Elevation"}]', 'Himalaya Apartment — Ravi Nagar, Nagpur | Himalaya Infra Projects', 'Explore Himalaya Apartment (1987) in Ravi Nagar, Nagpur by Himalaya Infra Projects.', 'index, follow', 33, 1);

UPDATE `projects`
SET
  `hero_image` = 'assets/project-signature.jpg',
  `gallery` = '[{"image":"assets\\/signature-gallery-1.jpg","caption":"Entrance Reception & Lobby"},{"image":"assets\\/signature-gallery-2.jpg","caption":"Lift Lobby & Floor Foyer"},{"image":"assets\\/signature-gallery-3.jpg","caption":"Front Twilight Elevation"},{"image":"assets\\/signature-gallery-4.jpg","caption":"Side Architectural Perspective"},{"image":"assets\\/signature-gallery-5.jpg","caption":"Living & Dining Interior"},{"image":"assets\\/signature-gallery-6.jpg","caption":"Formal Living Lounge"},{"image":"assets\\/signature-gallery-7.jpg","caption":"Rooftop Lounge & Fire Pit Deck"},{"image":"assets\\/signature-gallery-8.jpg","caption":"Corner Exterior Elevation"}]'
WHERE `slug` = 'signature';

UPDATE `projects`
SET
  `hero_image` = 'assets/project-sunshine.jpg',
  `gallery` = '[{"image":"assets\\/sunshine-gallery-1.jpg","caption":"Apartment Towers Elevation"},{"image":"assets\\/sunshine-gallery-2.jpg","caption":"Landscaped Lawn & Tennis Court"},{"image":"assets\\/sunshine-gallery-3.jpg","caption":"3D Isometric Row House Plan"},{"image":"assets\\/sunshine-gallery-4.jpg","caption":"Rooftop Swimming Pool & Deck"},{"image":"assets\\/sunshine-gallery-5.jpg","caption":"Banquet & Clubhouse Hall"},{"image":"assets\\/sunshine-gallery-6.jpg","caption":"Modern Fitness Center"},{"image":"assets\\/sunshine-gallery-7.jpg","caption":"Row House Second Floor Plan"},{"image":"assets\\/sunshine-gallery-8.jpg","caption":"Clubhouse & Rooftop Pool Aerial"}]'
WHERE `slug` = 'sunshine';

-- ----------------------------------------------------------------------------
-- 8. Testimonials Table (Dynamic Homepage Homeowner Stories)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author_name` VARCHAR(255) NOT NULL,
  `author_initials` VARCHAR(8) NULL DEFAULT NULL,
  `role_project` VARCHAR(255) NULL DEFAULT NULL,
  `quote` TEXT NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `testimonials` (`id`, `author_name`, `author_initials`, `role_project`, `quote`, `rating`, `sort_order`, `is_active`) VALUES
(1, 'Rajesh & Sneha Deshmukh', 'RD', 'Homeowners · Himalaya Empire', 'The construction quality and ventilation at Himalaya Empire exceeded our expectations. Transparent paperwork and timely possession made our home-buying experience effortless.', 5, 1, 1),
(2, 'Dr. Amit Kulkarni', 'AK', 'Villa Owner · Himalaya Sunshine', 'Living in a twin bungalow at Himalaya Sunshine gives our family peaceful green surroundings with modern amenities and direct connectivity to Nagpur.', 5, 2, 1),
(3, 'Manish Patwardhan', 'MP', 'Commercial Investor · Himalaya Capital', 'Himalaya Capital gave our firm a prestigious central Nagpur address. Their structural engineering and post-handover support truly stand apart.', 5, 3, 1),
(4, 'Nitin & Priya Joshi', 'NJ', 'Residents · Himalaya Paradise', 'We have been living in Himalaya Paradise for nearly a decade—the build quality, rainwater systems, and community upkeep still feel brand new.', 5, 4, 1),
(5, 'Vikram Gadkari', 'VG', 'Homeowner · Himalaya Signature', 'As an NRI buyer, I valued Himalaya Infra\'s clear communication and RERA-compliant updates throughout the entire construction of our Nagpur residence.', 5, 5, 1);

-- ----------------------------------------------------------------------------
-- 9. Schemes Table (Dynamic Homepage Schemes Marquee)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `schemes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `design_style` VARCHAR(30) NOT NULL DEFAULT 'auto',
  `subtitle` VARCHAR(120) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `schemes` (`id`, `name`, `sort_order`, `is_active`) VALUES
(1, 'Himalaya Sunshine', 1, 1),
(2, 'Himalaya Valley', 2, 1),
(3, 'Himalaya Galaxy 1', 3, 1),
(4, 'Himalaya Galaxy 2', 4, 1),
(5, 'Himalaya Apartment', 5, 1),
(6, 'Himalaya Visava', 6, 1),
(7, 'Himalaya Accord', 7, 1),
(8, 'Himalaya Pride', 8, 1),
(9, 'Himalaya Crown', 9, 1),
(10, 'Himalaya Paradise', 10, 1),
(11, 'Himalaya Hills', 11, 1),
(12, 'Him Gauri', 12, 1),
(13, 'Manoshanti', 13, 1),
(14, 'Him Shikhar', 14, 1),
(15, 'Him Sagar', 15, 1),
(16, 'Himalaya Park 1', 16, 1),
(17, 'Himalaya Classic', 17, 1),
(18, 'Himalaya Park 2', 18, 1),
(19, 'Himalaya Enclave', 19, 1),
(20, 'Himalaya Meridian', 20, 1),
(21, 'Himalaya Annex', 21, 1),
(22, 'Himalaya Prestige', 22, 1),
(23, 'Him Pushpa', 23, 1),
(24, 'Niyogi Bhawan', 24, 1),
(25, 'Himalaya Mansion', 25, 1),
(26, 'Him Ganga', 26, 1),
(27, 'Him Varsha 1', 27, 1),
(28, 'Him Varsha 2', 28, 1),
(29, 'Him Sai', 29, 1),
(30, 'Kishor Commercial Complex', 30, 1),
(31, 'Himalaya Empire', 31, 1);

-- ----------------------------------------------------------------------------
-- 10. Directors Table (Dynamic Leadership Profiles for Home, About & Directors)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `directors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL,
  `badge` VARCHAR(255) NULL DEFAULT NULL,
  `kicker` VARCHAR(255) NULL DEFAULT NULL,
  `subtitle` VARCHAR(255) NULL DEFAULT NULL,
  `credentials` VARCHAR(255) NULL DEFAULT NULL,
  `short_bio` TEXT NULL DEFAULT NULL,
  `full_bio` LONGTEXT NULL DEFAULT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `facts` JSON NULL DEFAULT NULL,
  `highlights_title` VARCHAR(255) NULL DEFAULT NULL,
  `highlights` JSON NULL DEFAULT NULL,
  `quote` TEXT NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `directors_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `directors` (`id`, `name`, `slug`, `role`, `badge`, `kicker`, `subtitle`, `credentials`, `short_bio`, `full_bio`, `image`, `facts`, `highlights_title`, `highlights`, `quote`, `sort_order`, `is_active`) VALUES
(1, 'Sunil Duddalwar', 'sunil', 'Group Chairman & CEO', 'Founder · Est. 1987', 'FOUNDER · EST. 1987', 'Group Chairman & Chief Executive Officer, Himalaya Infra Projects (India) Pvt. Ltd.', 'B.E. Civil (Mysore) • Former President, CREDAI Nagpur', 'Founder since 1987, leading Nagpur\'s residential and IGBC green-building standards with engineering integrity.', 'The promoter of the company, Sunil Duddalwar has been leading its growth since past three decades, delivering successful projects across Nagpur. He graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms. The 5 years of tenure as President has been the longest for anyone serving as the President of the top local body of real estate developers in the city. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter.\n\nHe takes an active part in shaping the future growth of Nagpur. Out of Nagpur’s population of 3 million, his name was featured in the coveted list of 50 people chosen as ‘Icons of Nagpur’ in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.', 'assets/sunil-duddalwar.jpg', '[{"label":"Designation","value":"Group Chairman & CEO"},{"label":"Education","value":"B.E. Civil Engineering, University of Mysore (1986)"},{"label":"Experience","value":"38+ Years in Real Estate & Infrastructure"},{"label":"Industry Roles","value":"Former President, CREDAI Nagpur (2007–2012)"},{"label":"Green Leadership","value":"Founding Co-Chairman, CII-IGBC Vidarbha"}]', 'Key Milestones & Recognition', '["Founded Himalaya Infra Projects in 1987; delivered 30+ residential & commercial landmarks across Nagpur.","Two-term President of CREDAI Nagpur Metro (2007–2012) & President of Nag Vidarbha Builders Association.","Founding Co-Chairman of CII-IGBC Vidarbha Chapter, championing green & sustainable building practices.","Named among the \\"Icons of Nagpur\\" (2013) for industry leadership and community patronage."]', 'A home is not merely concrete and steel—it is a multi-generational promise built on structural integrity, daylight, and unwavering transparency.', 1, 1),
(2, 'Kunal Duddalwar', 'kunal', 'Group Director', 'Design & Construction', 'DESIGN & CONSTRUCTION LEADERSHIP', 'Group Director, Himalaya Infra Projects (India) Pvt. Ltd.', 'B.Tech (VNIT Nagpur) • M.S. Civil (Columbia University, NY)', 'Heads design and execution, bringing international structural rigor and contemporary architecture to every project.', 'Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City. After working in New York City’s real estate and engineering industry, he returned India to join Himalaya.', 'assets/kunal-duddalwar.png', '[{"label":"Designation","value":"Group Director"},{"label":"Undergraduate","value":"B.Tech Civil Engineering, VNIT Nagpur"},{"label":"Postgraduate","value":"M.S. Civil Engineering, Columbia University, NY"},{"label":"Core Focus","value":"Design, Structural Engineering & Execution"},{"label":"Location","value":"Nagpur, Maharashtra"}]', 'Key Focus Areas & Expertise', '["B.Tech Civil Engineering from VNIT Nagpur & M.S. from Columbia University, New York.","Spearheads contemporary architectural planning, double-height lobbies, and smart luxury specifications.","Integrates IGBC-aligned passive cooling, rainwater harvesting, and energy-efficient building systems.","Drives end-to-end execution quality, timeline discipline, and MahaRERA transparency across active sites."]', 'By pairing Columbia-honed structural precision with Nagpur\'s climate and family lifestyle, we design spaces that feel timeless from day one.', 2, 1)
ON DUPLICATE KEY UPDATE `full_bio` = VALUES(`full_bio`);

-- ----------------------------------------------------------------------------
-- 11. Media Items Table (Dynamic Featured Video & Newspaper Clippings)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `media_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(20) NOT NULL DEFAULT 'clipping',
  `publication` VARCHAR(255) NULL DEFAULT NULL,
  `title` VARCHAR(255) NULL DEFAULT NULL,
  `published_date` VARCHAR(100) NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  `video_url` VARCHAR(500) NULL DEFAULT NULL,
  `external_url` VARCHAR(500) NULL DEFAULT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `media_items` (`id`, `type`, `publication`, `title`, `published_date`, `image_path`, `video_url`, `external_url`, `description`, `sort_order`, `is_active`) VALUES
(1, 'video', 'The Hitavada', 'People\'s Mic: Exclusive with Kunal Duddalwar', NULL, NULL, 'https://www.youtube.com/embed/TbPTMbO0kTA?feature=oembed&rel=0', NULL, 'In conversation with The Hitavada, Group Director Kunal Duddalwar shares insights on Nagpur\'s evolving real estate landscape, upholding multi-generational business ethics, and shaping flagship developments including Himalaya Signature in Shivaji Nagar and projects across MIHAN.', 0, 1),
(2, 'clipping', 'The Hitavada', 'The Hitavada — 28 October 2017', '28 October 2017', 'assets/media/n18.jpeg', NULL, NULL, NULL, 1, 1),
(3, 'clipping', 'The Hitavada', 'The Hitavada — 25 October 2017', '25 October 2017', 'assets/media/n17.jpeg', NULL, NULL, NULL, 2, 1),
(4, 'clipping', 'Dainik Bhaskar', 'Dainik Bhaskar — 06 October 2017', '06 October 2017', 'assets/media/dbnews.jpeg', NULL, NULL, NULL, 3, 1),
(5, 'clipping', 'The Hitavada', 'The Hitavada — 15 January 2017', '15 January 2017', 'assets/media/news-9.jpg', NULL, NULL, NULL, 4, 1),
(6, 'clipping', 'The Hitavada', 'The Hitavada — 09 January 2017', '09 January 2017', 'assets/media/news-10.jpg', NULL, NULL, NULL, 5, 1),
(7, 'clipping', 'The Hitavada', 'The Hitavada — 02 January 2017', '02 January 2017', 'assets/media/news-11.jpg', NULL, NULL, NULL, 6, 1),
(8, 'clipping', 'Navbharat', 'Navbharat — 16 October 2016', '16 October 2016', 'assets/media/news-16.jpg', NULL, NULL, NULL, 7, 1),
(9, 'clipping', 'Navbharat', 'Navbharat — 27 June 2016', '27 June 2016', 'assets/media/news-12.jpg', NULL, NULL, NULL, 8, 1),
(10, 'clipping', 'The Hitavada', 'The Hitavada — 12 May 2016', '12 May 2016', 'assets/media/news-2.jpg', NULL, NULL, NULL, 9, 1),
(11, 'clipping', 'Navbharat', 'Navbharat — 22 April 2016', '22 April 2016', 'assets/media/news-13.jpg', NULL, NULL, NULL, 10, 1),
(12, 'clipping', 'Navbharat', 'Navbharat — 11 March 2016', '11 March 2016', 'assets/media/news-14.jpg', NULL, NULL, NULL, 11, 1),
(13, 'clipping', 'The Hitavada', 'The Hitavada — 18 January 2016', '18 January 2016', 'assets/media/news-15.jpg', NULL, NULL, NULL, 12, 1),
(14, 'clipping', 'The Times Of India', 'The Times Of India — 25 March 2012', '25 March 2012', 'assets/media/news-17.jpg', NULL, NULL, NULL, 13, 1),
(15, 'clipping', 'The Hitavada', 'The Hitavada — 09 September 2010', '09 September 2010', 'assets/media/news-1.jpg', NULL, NULL, NULL, 14, 1),
(16, 'clipping', 'The Hitavada', 'The Hitavada — 21 April 2008', '21 April 2008', 'assets/media/news-3.jpg', NULL, NULL, NULL, 15, 1),
(17, 'clipping', 'Lokmat', 'Lokmat — 21 April 2008', '21 April 2008', 'assets/media/news-4.jpg', NULL, NULL, NULL, 16, 1),
(18, 'clipping', 'Dainik Bhaskar', 'Dainik Bhaskar — 13 December 2007', '13 December 2007', 'assets/media/news-5.jpg', NULL, NULL, NULL, 17, 1),
(19, 'clipping', 'The Times Of India', 'The Times Of India — 30 November 2007', '30 November 2007', 'assets/media/news-6.jpg', NULL, NULL, NULL, 18, 1),
(20, 'clipping', 'The Times Of India', 'The Times Of India — 23 November 2007 (Builders eye TDRs of Mihan farmers)', '23 November 2007', 'assets/media/news-7.jpg', NULL, 'https://timesofindia.indiatimes.com/city/nagpur/builders-eye-tdrs-of-mihan-farmers/articleshow/2563459.cms', NULL, 19, 1),
(21, 'clipping', 'Navbharat', 'Navbharat — 25 September 2007', '25 September 2007', 'assets/media/news-8.jpg', NULL, NULL, NULL, 20, 1);

-- ----------------------------------------------------------------------------
-- 12. FAQs Table (Dynamic Help Center Questions & Categories)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(100) NOT NULL DEFAULT 'General',
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `is_active`) VALUES
(1, 'Booking', 'How can I schedule a site visit for your Nagpur projects?', 'You can visit our corporate office at 189, Cement Road, Shivaji Nagar, Nagpur (Monday–Sunday, 10:00 AM to 7:00 PM) or connect directly via phone or WhatsApp on our Contact Us page to book a guided on-site tour.', 1, 1),
(2, 'Booking', 'What configurations are currently available across your ongoing Nagpur projects?', 'We offer ultra-luxury 4 BHK residences, 2 & 3 BHK apartments, twin bungalows, and Grade-A commercial offices and retail spaces across prime Nagpur neighbourhoods.', 2, 1),
(3, 'Booking', 'Where can I download project brochures and floor plans?', 'Each project detail page on Projects includes a Download Brochure option (when available) and detailed configuration highlights. Our sales desk can also share sanctioned floor plans directly over WhatsApp.', 3, 1),
(4, 'Legal & RERA', 'Are Himalaya Infra Projects developments MahaRERA registered?', 'Yes. All ongoing residential and commercial developments adhere to applicable MahaRERA guidelines with transparent disclosures, sanctioned plans, and clear land titles.', 4, 1),
(5, 'Legal & RERA', 'What green-building standards does Himalaya Infra follow?', 'Guided by CII-IGBC green building principles championed by our leadership, our developments prioritize passive cross-ventilation, daylight optimization, rainwater harvesting, and energy-efficient common-area systems.', 5, 1),
(6, 'Finance', 'Which banks provide home loans for Himalaya Infra properties?', 'Our projects are approved by leading nationalized and private-sector banks as well as major housing finance institutions, making home loan sanctions fast and straightforward.', 6, 1),
(7, 'Finance', 'Are payment schedules linked to construction milestones?', 'Yes. For under-construction developments, payment schedules follow transparent MahaRERA construction-linked milestones, while ready-to-move units follow standard possession-ready payment terms.', 7, 1),
(8, 'NRI & Resale', 'Can NRIs and OCIs purchase property without visiting Nagpur in person?', 'Yes. We provide live virtual walkthroughs, NRE/NRO banking guidance, and Power of Attorney (PoA) coordination so NRIs and OCIs can book and register remotely. Visit our NRI Corner for complete FEMA and documentation details.', 8, 1),
(9, 'NRI & Resale', 'Do you assist with resale properties in delivered Himalaya projects?', 'Yes. Whether you are looking to buy a ready-to-move resale residence or list an existing Himalaya apartment or commercial unit, our Resale Properties Desk handles valuation, verification, and buyer-seller coordination.', 9, 1),
(10, 'NRI & Resale', 'How can I apply for a career or internship at Himalaya Infra Projects?', 'Visit our Career page to explore open engineering, architectural, and site-management roles or submit your resume directly through our online application form.', 10, 1);

-- ----------------------------------------------------------------------------
-- 13. Site Settings Table (Logo, Favicon, Site Name, Contacts & Places)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `site_settings` (`key`, `value`) VALUES
('site_name', 'Himalaya Infra Projects'),
('site_legal_name', 'Himalaya Infra Projects (India) Pvt. Ltd.'),
('site_tagline', 'Shaping Nagpur\'s Skyline Since 1987'),
('logo_path', 'assets/logo (1).png'),
('footer_logo_path', ''),
('favicon_path', ''),
('footer_watermark', 'himalaya'),
('phone', '+91 98230 00000'),
('whatsapp_number', '919823000000'),
('email', 'info@himalayainfra.com'),
('office_hours', 'Mon – Sun: 10:00 AM – 7:00 PM'),
('office_city', 'Nagpur, Maharashtra, India'),
('office_address', '189, Cement Road, Dharampeth Extension, Shivaji Nagar, Nagpur – 440010'),
('office_map_url', 'https://share.google/M8FqekXCwkyqa8mJa'),
('office_map_embed_url', 'https://maps.google.com/maps?q=Himalaya+Infraprojects,+189+Cement+Road,+Shivaji+Nagar,+Nagpur&t=&z=17&ie=UTF8&iwloc=&output=embed'),
('office_locations', '[]'),
('home_counters', '[{"value":"37","suffix":"+","title":"Years experience","desc":"Shaping Nagpur\'s skyline with engineering trust since 1987"},{"value":"30","suffix":"+","title":"Projects completed","desc":"Residential enclaves, bungalows, and commercial landmarks"},{"value":"265","suffix":"+","title":"Skilled tradespeople","desc":"Engineers and craftsmen dedicated to structural quality"},{"value":"3500","suffix":"+","title":"Client satisfaction","desc":"Happy families living in sustainable Himalaya homes"}]');

-- ----------------------------------------------------------------------------
-- 14. Policy Pages Table (Privacy Policy, Terms & Conditions, RERA Compliance)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `policy_pages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(500) NULL DEFAULT NULL,
  `content` LONGTEXT NULL DEFAULT NULL,
  `meta_title` VARCHAR(255) NULL DEFAULT NULL,
  `meta_description` TEXT NULL DEFAULT NULL,
  `meta_keywords` VARCHAR(500) NULL DEFAULT NULL,
  `canonical_url` VARCHAR(500) NULL DEFAULT NULL,
  `og_title` VARCHAR(255) NULL DEFAULT NULL,
  `og_description` TEXT NULL DEFAULT NULL,
  `og_image` VARCHAR(255) NULL DEFAULT NULL,
  `robots` VARCHAR(50) NOT NULL DEFAULT 'index, follow',
  `show_in_footer` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `policy_pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `policy_pages` (`id`, `title`, `slug`, `subtitle`, `content`, `meta_title`, `meta_description`, `show_in_footer`, `sort_order`, `is_active`) VALUES
(1, 'Privacy Policy', 'privacy-policy', 'How Himalaya Infra Projects collects, uses, and protects your personal information.', '<h2>1. Information We Collect</h2><p>When you enquire about our residential or commercial developments, schedule a site visit, or submit a career application, we may collect your name, phone number, email address, and enquiry preferences.</p><h2>2. How We Use Your Information</h2><p>Your details are used solely to respond to property enquiries, share sanctioned brochures or floor plans, schedule site tours, and coordinate customer support. We never sell or rent your personal data to third parties.</p><h2>3. Data Security &amp; Contact</h2><p>We implement reasonable administrative and technical safeguards to protect your information. For privacy requests, contact us at <a href="mailto:info@himalayainfra.com">info@himalayainfra.com</a>.</p>', 'Privacy Policy — Himalaya Infra Projects', 'Read the Privacy Policy of Himalaya Infra Projects (India) Pvt. Ltd.', 1, 1, 1),
(2, 'Terms & Conditions', 'terms-and-conditions', 'Terms governing the use of the Himalaya Infra Projects website and project information.', '<h2>1. Informational Purpose</h2><p>All architectural renders, floor plans, specifications, and project descriptions on this website are indicative and subject to sanctioned approvals from competent authorities.</p><h2>2. Intellectual Property</h2><p>All trademarks, logos, photography, and written content displayed on this website belong to Himalaya Infra Projects (India) Pvt. Ltd. and may not be reproduced without prior written consent.</p><h2>3. Governing Law</h2><p>These terms are governed by the laws of India, with jurisdiction in Nagpur, Maharashtra.</p>', 'Terms & Conditions — Himalaya Infra Projects', 'Read the Terms & Conditions for Himalaya Infra Projects.', 1, 2, 1),
(3, 'RERA Compliance', 'rera-compliance', 'MahaRERA registration transparency and regulatory disclosures.', '<h2>MahaRERA Commitment</h2><p>Himalaya Infra Projects adheres strictly to the Real Estate (Regulation and Development) Act, 2016 (MahaRERA). Official registration numbers and verification links are published on each active project page.</p><p>You may verify project registrations directly on the official portal at <a href="https://maharera.maharashtra.gov.in/" target="_blank" rel="noopener noreferrer">maharera.maharashtra.gov.in</a>.</p>', 'RERA Compliance — Himalaya Infra Projects', 'MahaRERA compliance and regulatory disclosures for Himalaya Infra Projects.', 1, 3, 1);

-- ----------------------------------------------------------------------------
-- 15. Page Headers Table (Per-Page Hero Banner Image & Content)
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `page_headers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(60) NOT NULL,
  `page_label` VARCHAR(100) NOT NULL,
  `pill` VARCHAR(255) NULL DEFAULT NULL,
  `title` VARCHAR(500) NOT NULL,
  `subtitle` TEXT NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_headers_page_key_unique` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `page_headers` (`id`, `page_key`, `page_label`, `pill`, `title`, `subtitle`, `image_path`) VALUES
(1, 'about', 'About Us', 'ABOUT HIMALAYA INFRA PROJECTS', 'Shaping Nagpur\'s Skyline with <span class="text-gold">Engineering Trust</span> Since 1987.', 'Combining over four decades of civil engineering leadership in Vidarbha with contemporary architecture, transparent governance, and sustainable urban communities.', 'assets/hero-architecture.jpg'),
(2, 'projects', 'Projects', 'PORTFOLIO · NAGPUR', 'Current, Upcoming &amp; <span class="text-gold">Past</span> Landmarks.', 'Explore our active developments, upcoming launches, and delivered residential and commercial communities across Nagpur since 1987.', 'assets/project-sunshine.jpg'),
(3, 'media', 'Media & Press', 'PRESS & MEDIA ARCHIVE · NAGPUR', 'Himalaya Infra in the <span class="text-gold">News</span>.', 'Explore our official print press archive across leading regional and national publications.', 'assets/project-empire.jpg'),
(4, 'career', 'Career', 'CAREERS · NAGPUR', 'Join Our <span class="text-gold">Dynamic</span> &amp; Growing Team.', 'Build enduring residential and commercial landmarks across Nagpur alongside experienced civil engineers, architects, and project leaders.', 'assets/hero-architecture.jpg'),
(5, 'blogs', 'Blogs & Insights', 'INSIGHTS & PERSPECTIVES · NAGPUR', 'Architecture, Urbanism &amp; <span class="text-gold">Living</span>.', 'Thought leadership from Himalaya Infra Projects on sustainable construction, Nagpur\'s emerging corridors, and informed homebuying.', 'assets/project-sunshine.jpg'),
(6, 'contact', 'Contact Us', 'GET IN TOUCH · NAGPUR', 'Connect Directly with <span class="text-gold">Himalaya Infra</span>.', 'Reach our Nagpur sales, NRI advisory, or corporate office team directly by phone, WhatsApp, email, or visit us in person.', 'assets/project-capital.jpg'),
(7, 'directors', 'Board of Directors', 'EXECUTIVE LEADERSHIP · EST. 1987', 'Board of <span class="text-gold">Directors</span>.', 'Civil engineering leadership combining over four decades of local trust in Nagpur with international structural and design expertise.', 'assets/hero-architecture.jpg'),
(8, 'nri-corner', 'NRI Corner', 'NRI CORNER · GLOBAL INVESTOR DESK', 'Invest in Nagpur\'s <span class="text-gold">Growth</span> From Anywhere.', 'Transparent, MahaRERA-compliant residential and commercial investments backed by 38+ years of engineering trust.', 'assets/project-capital.jpg'),
(9, 'faqs', 'FAQs', 'HELP CENTER · NAGPUR', 'Frequently Asked <span class="text-gold">Questions</span>.', 'Clear answers on booking, MahaRERA compliance, financing, NRI purchases, and resale support at Himalaya Infra Projects.', 'assets/hero-architecture.jpg');

SET FOREIGN_KEY_CHECKS = 1;
