-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 22, 2026 at 12:44 PM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u171790771_himalaya`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `password`, `role_id`, `is_active`, `is_super_admin`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@himalayainfra.com', NULL, '$2y$12$KMa5sfu.I52IGLLOTxtpv.0khJ0a9fRo4jHM/0kvrRdQvaJf.vI/6', 1, 1, 1, '2026-12-19 08:59:12', 'zieQcOkkKoYkwtID2dFadlldRZ4bX3B643po4SvU5Xl4KqAqPfY0homd2a0S', '2026-12-08 09:21:03', '2026-12-19 08:59:12');

-- --------------------------------------------------------

--
-- Table structure for table `admin_permission`
--

CREATE TABLE `admin_permission` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `reading_time` varchar(40) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(50) NOT NULL DEFAULT 'index, follow',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `robots` varchar(50) NOT NULL DEFAULT 'index, follow',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `directors`
--

CREATE TABLE `directors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `kicker` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `credentials` varchar(255) DEFAULT NULL,
  `short_bio` text DEFAULT NULL,
  `full_bio` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`facts`)),
  `quote` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `directors`
--

INSERT INTO `directors` (`id`, `name`, `slug`, `role`, `badge`, `kicker`, `subtitle`, `credentials`, `short_bio`, `full_bio`, `image`, `facts`, `quote`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Sunil Duddalwar', 'sunil', 'Group Chairman & CEO', 'Founder · Est. 1987', 'FOUNDER · EST. 1987', 'Group Chairman & Chief Executive Officer, Himalaya Infraprojects (India) Pvt. Ltd.', 'B.E. Civil (Mysore) • Former President, CREDAI Nagpur', 'Founder since 1987, leading Nagpur\'s residential and IGBC green-building standards with engineering integrity.', 'The promoter of the company, Sunil Duddalwar has been leading its growth since past four decades, delivering successful projects across Nagpur. He graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms. The 5 years of tenure as President has been the longest for anyone served as the President of the top local body of real estate developers in the city. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter.\r\n\r\nHe takes an active part in shaping the future growth of Nagpur. Out of Nagpur’s population of 3 million, his name was featured in the coveted list of 50 people chosen as ‘Icons of Nagpur’ in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.', 'assets/sunil-duddalwar.jpg', '[{\"label\":\"Designation\",\"value\":\"Group Chairman & CEO\"},{\"label\":\"Education\",\"value\":\"B.E. Civil Engineering, University of Mysore (1986)\"},{\"label\":\"Experience\",\"value\":\"38+ Years in Real Estate & Infrastructure\"},{\"label\":\"Industry Roles\",\"value\":\"Former President, CREDAI Nagpur (2007–2012)\"},{\"label\":\"Green Leadership\",\"value\":\"Founding Co-Chairman, CII-IGBC Vidarbha\"}]', 'A home is not merely concrete and steel—it is a multi-generational promise built on structural integrity, daylight, and unwavering transparency.', 1, 1, NULL, '2026-12-19 09:29:44'),
(2, 'Kunal Duddalwar', 'kunal', 'Group Director', 'Design & Construction', 'DESIGN & CONSTRUCTION LEADERSHIP', 'Group Director, Himalaya Infraprojects (India) Pvt. Ltd.', 'B.Tech (VNIT Nagpur) • M.S. Civil (Columbia University, NY)', 'Heads design and execution, bringing international structural rigor and contemporary architecture to every project.', 'Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City. After working in New York City’s real estate and engineering industry, he returned India to join Himalaya.', 'assets/kunal-duddalwar.png', '[{\"label\":\"Designation\",\"value\":\"Group Director\"},{\"label\":\"Undergraduate\",\"value\":\"B.Tech Civil Engineering, VNIT Nagpur\"},{\"label\":\"Postgraduate\",\"value\":\"M.S. Civil Engineering, Columbia University, NY\"},{\"label\":\"Core Focus\",\"value\":\"Design, Structural Engineering & Execution\"},{\"label\":\"Location\",\"value\":\"Nagpur, Maharashtra\"}]', 'By pairing Columbia-honed structural precision with Nagpur\'s climate and family lifestyle, we design spaces that feel timeless from day one.', 2, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'General',
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Booking', 'How can I schedule a site visit for your Nagpur projects?', 'You can visit our corporate office at 189, Cement Road, Shivaji Nagar, Nagpur (Monday–Sunday, 10:00 AM to 7:00 PM) or connect directly via phone or WhatsApp on our Contact Us page to book a guided on-site tour.', 1, 1, NULL, NULL),
(2, 'Booking', 'What configurations are currently available across your ongoing Nagpur projects?', 'We offer ultra-luxury 4 BHK residences, 2 & 3 BHK apartments, twin bungalows, and Grade-A commercial offices and retail spaces across prime Nagpur neighbourhoods.', 2, 1, NULL, NULL),
(3, 'Booking', 'Where can I download project brochures and floor plans?', 'Each project detail page on Projects includes a Download Brochure option (when available) and detailed configuration highlights. Our sales desk can also share sanctioned floor plans directly over WhatsApp.', 3, 1, NULL, NULL),
(4, 'Legal & RERA', 'Are Himalaya Infraprojects developments MahaRERA registered?', 'Yes. All ongoing residential and commercial developments adhere to applicable MahaRERA guidelines with transparent disclosures, sanctioned plans, and clear land titles.', 4, 1, NULL, NULL),
(5, 'Legal & RERA', 'What green-building standards does Himalaya Infra follow?', 'Guided by CII-IGBC green building principles championed by our leadership, our developments prioritize passive cross-ventilation, daylight optimization, rainwater harvesting, and energy-efficient common-area systems.', 5, 1, NULL, NULL),
(6, 'Finance', 'Which banks provide home loans for Himalaya Infra properties?', 'Our projects are approved by leading nationalized and private-sector banks as well as major housing finance institutions, making home loan sanctions fast and straightforward.', 6, 1, NULL, NULL),
(7, 'Finance', 'Are payment schedules linked to construction milestones?', 'Yes. For under-construction developments, payment schedules follow transparent MahaRERA construction-linked milestones, while ready-to-move units follow standard possession-ready payment terms.', 7, 1, NULL, NULL),
(8, 'NRI & Resale', 'Can NRIs and OCIs purchase property without visiting Nagpur in person?', 'Yes. We provide live virtual walkthroughs, NRE/NRO banking guidance, and Power of Attorney (PoA) coordination so NRIs and OCIs can book and register remotely. Visit our NRI Corner for complete FEMA and documentation details.', 8, 1, NULL, NULL),
(9, 'NRI & Resale', 'Do you assist with resale properties in delivered Himalaya projects?', 'Yes. Whether you are looking to buy a ready-to-move resale residence or list an existing Himalaya apartment or commercial unit, our Resale Properties Desk handles valuation, verification, and buyer-seller coordination.', 9, 1, NULL, NULL),
(10, 'NRI & Resale', 'How can I apply for a career or internship at Himalaya Infraprojects?', 'Visit our Career page to explore open engineering, architectural, and site-management roles or submit your resume directly through our online application form.', 10, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `media_type` varchar(20) NOT NULL DEFAULT 'video',
  `eyebrow` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `primary_btn_text` varchar(100) DEFAULT NULL,
  `primary_btn_url` varchar(255) DEFAULT NULL,
  `primary_btn_color` varchar(20) DEFAULT NULL,
  `secondary_btn_text` varchar(100) DEFAULT NULL,
  `secondary_btn_url` varchar(255) DEFAULT NULL,
  `secondary_btn_color` varchar(20) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `media_type`, `eyebrow`, `title`, `subtitle`, `video_path`, `image_path`, `primary_btn_text`, `primary_btn_url`, `primary_btn_color`, `secondary_btn_text`, `secondary_btn_url`, `secondary_btn_color`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'video', 'NAGPUR\'S TRUSTED REAL ESTATE GROUP', 'Crafting <em>Timeless</em> Spaces,<br />Built on Trust.', 'Over four decades of sustainable residences and commercial landmarks across Nagpur.', 'assets/himalaya-signature-optimized.mp4', NULL, 'Explore Developments', '#projects', NULL, '37+ Years of Legacy', '#legacy', NULL, 0, 1, NULL, '2026-12-10 07:01:54'),
(2, 'video', 'NAGPUR\'S TRUSTED REAL ESTATE GROUP', 'Himalaya <em>Signature</em><br />Architectural Film.', 'Full-resolution architectural showcase from Himalaya Infraprojects.', 'assets/Himalaya Signature.mp4', NULL, 'Explore Developments', '#projects', NULL, '37+ Years of Legacy', '#legacy', NULL, 0, 0, NULL, '2026-12-15 11:46:44');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_posting_id` bigint(20) UNSIGNED DEFAULT NULL,
  `position_title` varchar(255) NOT NULL,
  `applicant_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_postings`
--

CREATE TABLE `job_postings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'job',
  `badge` varchar(255) NOT NULL DEFAULT 'Full-Time · Nagpur',
  `experience` varchar(255) DEFAULT NULL,
  `requirements` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL DEFAULT 'Nagpur, Maharashtra',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_postings`
--

INSERT INTO `job_postings` (`id`, `title`, `slug`, `type`, `badge`, `experience`, `requirements`, `description`, `location`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Civil Engineer', 'civil-engineer', 'job', 'Full-Time · Nagpur', '4+ Years Exp.', 'B.E. / B.Tech Civil • M.Tech Preferred', 'Work across our residential and commercial projects in Nagpur. Candidates must have at least 4 years of experience in medium or large-scale construction. A Master’s degree in Construction Management will be preferred. Compensation is aligned with education and relevant experience.', 'Nagpur, Maharashtra', 1, 1, NULL, NULL),
(2, 'Junior Architect', 'junior-architect', 'job', 'Full-Time · Nagpur', '2+ Years Exp.', 'B.Arch • AutoCAD / Design Coordination', 'Join our 450-unit residential development team to coordinate with our principal architect, landscape architects, interior designers, project managers, and site/structural engineers. You will understand customer requirements and contribute to project design and planning. Minimum 2 years of experience is mandatory.', 'Nagpur, Maharashtra', 1, 2, NULL, NULL),
(3, 'Project Manager', 'project-manager', 'job', 'Leadership · Nagpur', '10+ Years Exp.', 'Planning, Estimation & Consultant Lead', 'Lead overall project planning, management, estimation, execution, and inspection for our residential developments. Responsible for end-to-end delivery timelines and seamless coordination across all external agencies and consultants. Minimum 10 years of experience is preferred.', 'Nagpur, Maharashtra', 1, 3, NULL, NULL),
(4, 'Civil Supervisor', 'civil-supervisor', 'job', 'Site Execution · Nagpur', '10+ Years Exp.', 'Drawing Interpretation & QA/QC', 'Drive on-site execution and inspection of residential projects while ensuring high quality and timely progress. Must be able to accurately read and interpret architectural and structural drawings, and coordinate closely with architects, consultants, and contractors. Minimum 10 years of experience is preferred.', 'Nagpur, Maharashtra', 1, 4, NULL, NULL),
(5, 'Civil Engineering Site Intern', 'civil-engineering-site-intern', 'internship', 'Internship · Nagpur', '3 – 6 Months', 'Final-Year B.E. / B.Tech Civil', 'Gain hands-on exposure to RCC execution, bar-bending schedules, quality assurance, and site supervision alongside our senior project managers on active Nagpur residential and commercial sites.', 'Nagpur, Maharashtra', 1, 5, NULL, NULL),
(6, 'Architectural Studio Intern', 'architectural-studio-intern', 'internship', 'Internship · Nagpur', '6 Months', 'B.Arch Practical Training', 'Work closely with our architectural and design coordination team on working drawings, elevation detailing, interior layouts, and sustainable IGBC-aligned residential planning.', 'Nagpur, Maharashtra', 1, 6, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `media_items`
--

CREATE TABLE `media_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'clipping',
  `publication` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `published_date` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `external_url` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_items`
--

INSERT INTO `media_items` (`id`, `type`, `publication`, `title`, `published_date`, `image_path`, `video_url`, `external_url`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'video', 'The Hitavada', 'People\'s Mic: Exclusive with Kunal Duddalwar', NULL, NULL, 'https://www.youtube.com/embed/TbPTMbO0kTA?feature=oembed&rel=0', NULL, 'In conversation with The Hitavada, Group Director Kunal Duddalwar shares insights on Nagpur\'s evolving real estate landscape, upholding multi-generational business ethics, and shaping flagship developments including Himalaya Signature in Shivaji Nagar and projects across MIHAN.', 0, 1, NULL, NULL),
(2, 'clipping', 'The Hitavada', 'The Hitavada — 28 October 2017', '28 October 2017', 'assets/media/n18.jpeg', NULL, NULL, NULL, 1, 1, NULL, NULL),
(3, 'clipping', 'The Hitavada', 'The Hitavada — 25 October 2017', '25 October 2017', 'assets/media/n17.jpeg', NULL, NULL, NULL, 2, 1, NULL, NULL),
(4, 'clipping', 'Dainik Bhaskar', 'Dainik Bhaskar — 06 October 2017', '06 October 2017', 'assets/media/dbnews.jpeg', NULL, NULL, NULL, 3, 1, NULL, NULL),
(5, 'clipping', 'The Hitavada', 'The Hitavada — 15 January 2017', '15 January 2017', 'assets/media/news-9.jpg', NULL, NULL, NULL, 4, 1, NULL, NULL),
(6, 'clipping', 'The Hitavada', 'The Hitavada — 09 January 2017', '09 January 2017', 'assets/media/news-10.jpg', NULL, NULL, NULL, 5, 1, NULL, NULL),
(7, 'clipping', 'The Hitavada', 'The Hitavada — 02 January 2017', '02 January 2017', 'assets/media/news-11.jpg', NULL, NULL, NULL, 6, 1, NULL, NULL),
(8, 'clipping', 'Navbharat', 'Navbharat — 16 October 2016', '16 October 2016', 'assets/media/news-16.jpg', NULL, NULL, NULL, 7, 1, NULL, NULL),
(9, 'clipping', 'Navbharat', 'Navbharat — 27 June 2016', '27 June 2016', 'assets/media/news-12.jpg', NULL, NULL, NULL, 8, 1, NULL, NULL),
(10, 'clipping', 'The Hitavada', 'The Hitavada — 12 May 2016', '12 May 2016', 'assets/media/news-2.jpg', NULL, NULL, NULL, 9, 1, NULL, NULL),
(11, 'clipping', 'Navbharat', 'Navbharat — 22 April 2016', '22 April 2016', 'assets/media/news-13.jpg', NULL, NULL, NULL, 10, 1, NULL, NULL),
(12, 'clipping', 'Navbharat', 'Navbharat — 11 March 2016', '11 March 2016', 'assets/media/news-14.jpg', NULL, NULL, NULL, 11, 1, NULL, NULL),
(13, 'clipping', 'The Hitavada', 'The Hitavada — 18 January 2016', '18 January 2016', 'assets/media/news-15.jpg', NULL, NULL, NULL, 12, 1, NULL, NULL),
(14, 'clipping', 'The Times Of India', 'The Times Of India — 25 March 2012', '25 March 2012', 'assets/media/news-17.jpg', NULL, NULL, NULL, 13, 1, NULL, NULL),
(15, 'clipping', 'The Hitavada', 'The Hitavada — 09 September 2010', '09 September 2010', 'assets/media/news-1.jpg', NULL, NULL, NULL, 14, 1, NULL, NULL),
(16, 'clipping', 'The Hitavada', 'The Hitavada — 21 April 2008', '21 April 2008', 'assets/media/news-3.jpg', NULL, NULL, NULL, 15, 1, NULL, NULL),
(17, 'clipping', 'Lokmat', 'Lokmat — 21 April 2008', '21 April 2008', 'assets/media/news-4.jpg', NULL, NULL, NULL, 16, 1, NULL, NULL),
(18, 'clipping', 'Dainik Bhaskar', 'Dainik Bhaskar — 13 December 2007', '13 December 2007', 'assets/media/news-5.jpg', NULL, NULL, NULL, 17, 1, NULL, NULL),
(19, 'clipping', 'The Times Of India', 'The Times Of India — 30 November 2007', '30 November 2007', 'assets/media/news-6.jpg', NULL, NULL, NULL, 18, 1, NULL, NULL),
(20, 'clipping', 'The Times Of India', 'The Times Of India — 23 November 2007 (Builders eye TDRs of Mihan farmers)', '23 November 2007', 'assets/media/news-7.jpg', NULL, 'https://timesofindia.indiatimes.com/city/nagpur/builders-eye-tdrs-of-mihan-farmers/articleshow/2563459.cms', NULL, 19, 1, NULL, NULL),
(21, 'clipping', 'Navbharat', 'Navbharat — 25 September 2007', '25 September 2007', 'assets/media/news-8.jpg', NULL, NULL, NULL, 20, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(5, '2026_12_08_000002_create_admins_table', 1),
(6, '0001_01_01_000000_create_users_table', 1),
(7, '0001_01_01_000001_create_cache_table', 1),
(8, '0001_01_01_000002_create_jobs_table', 1),
(9, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(10, '2026_12_08_000002_create_admins_table', 1),
(11, '0001_01_01_000000_create_users_table', 1),
(12, '0001_01_01_000001_create_cache_table', 1),
(13, '0001_01_01_000002_create_jobs_table', 1),
(14, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(15, '2026_12_08_000002_create_admins_table', 1),
(16, '2026_12_09_000001_create_blog_categories_table', 2),
(17, '2026_12_09_000002_create_blogs_table', 2),
(18, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(19, '0001_01_01_000000_create_users_table', 1),
(20, '0001_01_01_000001_create_cache_table', 1),
(21, '0001_01_01_000002_create_jobs_table', 1),
(22, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(23, '2026_12_08_000002_create_admins_table', 1),
(24, '2026_12_09_000001_create_blog_categories_table', 2),
(25, '2026_12_09_000002_create_blogs_table', 2),
(26, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(27, '2026_12_10_000001_create_job_postings_table', 3),
(28, '2026_12_10_000002_create_job_applications_table', 3),
(29, '0001_01_01_000000_create_users_table', 1),
(30, '0001_01_01_000001_create_cache_table', 1),
(31, '0001_01_01_000002_create_jobs_table', 1),
(32, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(33, '2026_12_08_000002_create_admins_table', 1),
(34, '2026_12_09_000001_create_blog_categories_table', 2),
(35, '2026_12_09_000002_create_blogs_table', 2),
(36, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(37, '2026_12_10_000001_create_job_postings_table', 3),
(38, '2026_12_10_000002_create_job_applications_table', 3),
(39, '2026_12_10_000003_create_hero_slides_table', 4),
(40, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(41, '0001_01_01_000000_create_users_table', 1),
(42, '0001_01_01_000001_create_cache_table', 1),
(43, '0001_01_01_000002_create_jobs_table', 1),
(44, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(45, '2026_12_08_000002_create_admins_table', 1),
(46, '2026_12_09_000001_create_blog_categories_table', 2),
(47, '2026_12_09_000002_create_blogs_table', 2),
(48, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(49, '2026_12_10_000001_create_job_postings_table', 3),
(50, '2026_12_10_000002_create_job_applications_table', 3),
(51, '2026_12_10_000003_create_hero_slides_table', 4),
(52, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(53, '2026_12_10_000005_create_projects_table', 5),
(54, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(55, '0001_01_01_000000_create_users_table', 1),
(56, '0001_01_01_000001_create_cache_table', 1),
(57, '0001_01_01_000002_create_jobs_table', 1),
(58, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(59, '2026_12_08_000002_create_admins_table', 1),
(60, '2026_12_09_000001_create_blog_categories_table', 2),
(61, '2026_12_09_000002_create_blogs_table', 2),
(62, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(63, '2026_12_10_000001_create_job_postings_table', 3),
(64, '2026_12_10_000002_create_job_applications_table', 3),
(65, '2026_12_10_000003_create_hero_slides_table', 4),
(66, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(67, '2026_12_10_000005_create_projects_table', 5),
(68, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(69, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(70, '0001_01_01_000000_create_users_table', 1),
(71, '0001_01_01_000001_create_cache_table', 1),
(72, '0001_01_01_000002_create_jobs_table', 1),
(73, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(74, '2026_12_08_000002_create_admins_table', 1),
(75, '2026_12_09_000001_create_blog_categories_table', 2),
(76, '2026_12_09_000002_create_blogs_table', 2),
(77, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(78, '2026_12_10_000001_create_job_postings_table', 3),
(79, '2026_12_10_000002_create_job_applications_table', 3),
(80, '2026_12_10_000003_create_hero_slides_table', 4),
(81, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(82, '2026_12_10_000005_create_projects_table', 5),
(83, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(84, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(85, '0001_01_01_000000_create_users_table', 1),
(86, '0001_01_01_000001_create_cache_table', 1),
(87, '0001_01_01_000002_create_jobs_table', 1),
(88, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(89, '2026_12_08_000002_create_admins_table', 1),
(90, '2026_12_09_000001_create_blog_categories_table', 2),
(91, '2026_12_09_000002_create_blogs_table', 2),
(92, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(93, '2026_12_10_000001_create_job_postings_table', 3),
(94, '2026_12_10_000002_create_job_applications_table', 3),
(95, '2026_12_10_000003_create_hero_slides_table', 4),
(96, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(97, '2026_12_10_000005_create_projects_table', 5),
(98, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(99, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(100, '0001_01_01_000000_create_users_table', 1),
(101, '0001_01_01_000001_create_cache_table', 1),
(102, '0001_01_01_000002_create_jobs_table', 1),
(103, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(104, '2026_12_08_000002_create_admins_table', 1),
(105, '2026_12_09_000001_create_blog_categories_table', 2),
(106, '2026_12_09_000002_create_blogs_table', 2),
(107, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(108, '2026_12_10_000001_create_job_postings_table', 3),
(109, '2026_12_10_000002_create_job_applications_table', 3),
(110, '2026_12_10_000003_create_hero_slides_table', 4),
(111, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(112, '2026_12_10_000005_create_projects_table', 5),
(113, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(114, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(115, '0001_01_01_000000_create_users_table', 1),
(116, '0001_01_01_000001_create_cache_table', 1),
(117, '0001_01_01_000002_create_jobs_table', 1),
(118, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(119, '2026_12_08_000002_create_admins_table', 1),
(120, '2026_12_09_000001_create_blog_categories_table', 2),
(121, '2026_12_09_000002_create_blogs_table', 2),
(122, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(123, '2026_12_10_000001_create_job_postings_table', 3),
(124, '2026_12_10_000002_create_job_applications_table', 3),
(125, '2026_12_10_000003_create_hero_slides_table', 4),
(126, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(127, '2026_12_10_000005_create_projects_table', 5),
(128, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(129, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(130, '0001_01_01_000000_create_users_table', 1),
(131, '0001_01_01_000001_create_cache_table', 1),
(132, '0001_01_01_000002_create_jobs_table', 1),
(133, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(134, '2026_12_08_000002_create_admins_table', 1),
(135, '2026_12_09_000001_create_blog_categories_table', 2),
(136, '2026_12_09_000002_create_blogs_table', 2),
(137, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(138, '2026_12_10_000001_create_job_postings_table', 3),
(139, '2026_12_10_000002_create_job_applications_table', 3),
(140, '2026_12_10_000003_create_hero_slides_table', 4),
(141, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(142, '2026_12_10_000005_create_projects_table', 5),
(143, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(144, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(145, '0001_01_01_000000_create_users_table', 1),
(146, '0001_01_01_000001_create_cache_table', 1),
(147, '0001_01_01_000002_create_jobs_table', 1),
(148, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(149, '2026_12_08_000002_create_admins_table', 1),
(150, '2026_12_09_000001_create_blog_categories_table', 2),
(151, '2026_12_09_000002_create_blogs_table', 2),
(152, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(153, '2026_12_10_000001_create_job_postings_table', 3),
(154, '2026_12_10_000002_create_job_applications_table', 3),
(155, '2026_12_10_000003_create_hero_slides_table', 4),
(156, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(157, '2026_12_10_000005_create_projects_table', 5),
(158, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(159, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(160, '0001_01_01_000000_create_users_table', 1),
(161, '0001_01_01_000001_create_cache_table', 1),
(162, '0001_01_01_000002_create_jobs_table', 1),
(163, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(164, '2026_12_08_000002_create_admins_table', 1),
(165, '2026_12_09_000001_create_blog_categories_table', 2),
(166, '2026_12_09_000002_create_blogs_table', 2),
(167, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(168, '2026_12_10_000001_create_job_postings_table', 3),
(169, '2026_12_10_000002_create_job_applications_table', 3),
(170, '2026_12_10_000003_create_hero_slides_table', 4),
(171, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(172, '2026_12_10_000005_create_projects_table', 5),
(173, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(174, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(175, '0001_01_01_000000_create_users_table', 1),
(176, '0001_01_01_000001_create_cache_table', 1),
(177, '0001_01_01_000002_create_jobs_table', 1),
(178, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(179, '2026_12_08_000002_create_admins_table', 1),
(180, '2026_12_09_000001_create_blog_categories_table', 2),
(181, '2026_12_09_000002_create_blogs_table', 2),
(182, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(183, '2026_12_10_000001_create_job_postings_table', 3),
(184, '2026_12_10_000002_create_job_applications_table', 3),
(185, '2026_12_10_000003_create_hero_slides_table', 4),
(186, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(187, '2026_12_10_000005_create_projects_table', 5),
(188, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(189, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(190, '0001_01_01_000000_create_users_table', 1),
(191, '0001_01_01_000001_create_cache_table', 1),
(192, '0001_01_01_000002_create_jobs_table', 1),
(193, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(194, '2026_12_08_000002_create_admins_table', 1),
(195, '2026_12_09_000001_create_blog_categories_table', 2),
(196, '2026_12_09_000002_create_blogs_table', 2),
(197, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(198, '2026_12_10_000001_create_job_postings_table', 3),
(199, '2026_12_10_000002_create_job_applications_table', 3),
(200, '2026_12_10_000003_create_hero_slides_table', 4),
(201, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(202, '2026_12_10_000005_create_projects_table', 5),
(203, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(204, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(205, '0001_01_01_000000_create_users_table', 1),
(206, '0001_01_01_000001_create_cache_table', 1),
(207, '0001_01_01_000002_create_jobs_table', 1),
(208, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(209, '2026_12_08_000002_create_admins_table', 1),
(210, '2026_12_09_000001_create_blog_categories_table', 2),
(211, '2026_12_09_000002_create_blogs_table', 2),
(212, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(213, '2026_12_10_000001_create_job_postings_table', 3),
(214, '2026_12_10_000002_create_job_applications_table', 3),
(215, '2026_12_10_000003_create_hero_slides_table', 4),
(216, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(217, '2026_12_10_000005_create_projects_table', 5),
(218, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(219, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(220, '0001_01_01_000000_create_users_table', 1),
(221, '0001_01_01_000001_create_cache_table', 1),
(222, '0001_01_01_000002_create_jobs_table', 1),
(223, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(224, '2026_12_08_000002_create_admins_table', 1),
(225, '2026_12_09_000001_create_blog_categories_table', 2),
(226, '2026_12_09_000002_create_blogs_table', 2),
(227, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(228, '2026_12_10_000001_create_job_postings_table', 3),
(229, '2026_12_10_000002_create_job_applications_table', 3),
(230, '2026_12_10_000003_create_hero_slides_table', 4),
(231, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(232, '2026_12_10_000005_create_projects_table', 5),
(233, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(234, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(235, '0001_01_01_000000_create_users_table', 1),
(236, '0001_01_01_000001_create_cache_table', 1),
(237, '0001_01_01_000002_create_jobs_table', 1),
(238, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(239, '2026_12_08_000002_create_admins_table', 1),
(240, '2026_12_09_000001_create_blog_categories_table', 2),
(241, '2026_12_09_000002_create_blogs_table', 2),
(242, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(243, '2026_12_10_000001_create_job_postings_table', 3),
(244, '2026_12_10_000002_create_job_applications_table', 3),
(245, '2026_12_10_000003_create_hero_slides_table', 4),
(246, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(247, '2026_12_10_000005_create_projects_table', 5),
(248, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(249, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(250, '0001_01_01_000000_create_users_table', 1),
(251, '0001_01_01_000001_create_cache_table', 1),
(252, '0001_01_01_000002_create_jobs_table', 1),
(253, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(254, '2026_12_08_000002_create_admins_table', 1),
(255, '2026_12_09_000001_create_blog_categories_table', 2),
(256, '2026_12_09_000002_create_blogs_table', 2),
(257, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(258, '2026_12_10_000001_create_job_postings_table', 3),
(259, '2026_12_10_000002_create_job_applications_table', 3),
(260, '2026_12_10_000003_create_hero_slides_table', 4),
(261, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(262, '2026_12_10_000005_create_projects_table', 5),
(263, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(264, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(265, '0001_01_01_000000_create_users_table', 1),
(266, '0001_01_01_000001_create_cache_table', 1),
(267, '0001_01_01_000002_create_jobs_table', 1),
(268, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(269, '2026_12_08_000002_create_admins_table', 1),
(270, '2026_12_09_000001_create_blog_categories_table', 2),
(271, '2026_12_09_000002_create_blogs_table', 2),
(272, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(273, '2026_12_10_000001_create_job_postings_table', 3),
(274, '2026_12_10_000002_create_job_applications_table', 3),
(275, '2026_12_10_000003_create_hero_slides_table', 4),
(276, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(277, '2026_12_10_000005_create_projects_table', 5),
(278, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(279, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(280, '0001_01_01_000000_create_users_table', 1),
(281, '0001_01_01_000001_create_cache_table', 1),
(282, '0001_01_01_000002_create_jobs_table', 1),
(283, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(284, '2026_12_08_000002_create_admins_table', 1),
(285, '2026_12_09_000001_create_blog_categories_table', 2),
(286, '2026_12_09_000002_create_blogs_table', 2),
(287, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(288, '2026_12_10_000001_create_job_postings_table', 3),
(289, '2026_12_10_000002_create_job_applications_table', 3),
(290, '2026_12_10_000003_create_hero_slides_table', 4),
(291, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(292, '2026_12_10_000005_create_projects_table', 5),
(293, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(294, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(295, '0001_01_01_000000_create_users_table', 1),
(296, '0001_01_01_000001_create_cache_table', 1),
(297, '0001_01_01_000002_create_jobs_table', 1),
(298, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(299, '2026_12_08_000002_create_admins_table', 1),
(300, '2026_12_09_000001_create_blog_categories_table', 2),
(301, '2026_12_09_000002_create_blogs_table', 2),
(302, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(303, '2026_12_10_000001_create_job_postings_table', 3),
(304, '2026_12_10_000002_create_job_applications_table', 3),
(305, '2026_12_10_000003_create_hero_slides_table', 4),
(306, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(307, '2026_12_10_000005_create_projects_table', 5),
(308, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(309, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(310, '0001_01_01_000000_create_users_table', 1),
(311, '0001_01_01_000001_create_cache_table', 1),
(312, '0001_01_01_000002_create_jobs_table', 1),
(313, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(314, '2026_12_08_000002_create_admins_table', 1),
(315, '2026_12_09_000001_create_blog_categories_table', 2),
(316, '2026_12_09_000002_create_blogs_table', 2),
(317, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(318, '2026_12_10_000001_create_job_postings_table', 3),
(319, '2026_12_10_000002_create_job_applications_table', 3),
(320, '2026_12_10_000003_create_hero_slides_table', 4),
(321, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(322, '2026_12_10_000005_create_projects_table', 5),
(323, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(324, '2026_12_10_000007_add_brochure_path_to_projects_table', 5),
(325, '0001_01_01_000000_create_users_table', 1),
(326, '0001_01_01_000001_create_cache_table', 1),
(327, '0001_01_01_000002_create_jobs_table', 1),
(328, '2026_12_08_000001_create_roles_and_permissions_tables', 1),
(329, '2026_12_08_000002_create_admins_table', 1),
(330, '2026_12_09_000001_create_blog_categories_table', 2),
(331, '2026_12_09_000002_create_blogs_table', 2),
(332, '2026_12_09_000003_add_seo_fields_to_blogs_and_categories_tables', 2),
(333, '2026_12_10_000001_create_job_postings_table', 3),
(334, '2026_12_10_000002_create_job_applications_table', 3),
(335, '2026_12_10_000003_create_hero_slides_table', 4),
(336, '2026_12_10_000004_add_button_colors_to_hero_slides_table', 4),
(337, '2026_12_10_000005_create_projects_table', 5),
(338, '2026_12_10_000006_add_full_seo_fields_to_projects_table', 5),
(339, '2026_12_10_000007_add_brochure_path_to_projects_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `page_headers`
--

CREATE TABLE `page_headers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_key` varchar(60) NOT NULL,
  `page_label` varchar(100) NOT NULL,
  `pill` varchar(255) DEFAULT NULL,
  `title` varchar(500) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_headers`
--

INSERT INTO `page_headers` (`id`, `page_key`, `page_label`, `pill`, `title`, `subtitle`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 'about', 'About Us', 'ABOUT HIMALAYA INFRAPROJECTS', 'Shaping Nagpur\'s Skyline with <span class=\"text-gold\">Engineering Trust</span> Since 1987.', 'Combining over four decades of civil engineering leadership in Vidarbha with contemporary architecture, transparent governance, and sustainable urban communities.', 'assets/signature-gallery-3.jpg', '2026-12-11 05:40:51', '2026-12-15 06:17:40'),
(2, 'projects', 'Projects', 'PORTFOLIO · NAGPUR', 'Current, Upcoming &amp; <span class=\"text-gold\">Past</span> Landmarks.', 'Explore our active developments, upcoming launches, and delivered residential and commercial communities across Nagpur since 1987.', 'assets/project-sunshine.jpg', '2026-12-11 05:40:51', '2026-12-11 05:40:51'),
(3, 'media', 'Media & Press', 'PRESS & MEDIA ARCHIVE · NAGPUR', 'Himalaya Infra in the <span class=\"text-gold\">News</span>.', 'Explore our official print press archive across leading regional and national publications.', 'uploads/media/1797314863-i-exterior-3.webp', '2026-12-11 05:40:51', '2026-12-15 06:07:45'),
(4, 'career', 'Career', 'CAREERS · NAGPUR', 'Join Our <span class=\"text-gold\">Dynamic</span> &amp; Growing Team.', 'Build enduring residential and commercial landmarks across Nagpur alongside experienced civil engineers, architects, and project leaders.', 'uploads/media/1797314589-h-concept.webp', '2026-12-11 05:40:51', '2026-12-17 07:17:54'),
(5, 'blogs', 'Blogs & Insights', 'INSIGHTS & PERSPECTIVES · NAGPUR', 'Architecture, Urbanism &amp; <span class=\"text-gold\">Living</span>.', 'Thought leadership from Himalaya Infraprojects on sustainable construction, Nagpur\'s emerging corridors, and informed homebuying.', 'assets/project-sunshine.jpg', '2026-12-11 05:40:51', '2026-12-11 05:40:51'),
(6, 'contact', 'Contact Us', 'GET IN TOUCH · NAGPUR', 'Connect Directly with <span class=\"text-gold\">Himalaya Infra</span>.', 'Reach our Nagpur sales, NRI advisory, or corporate office team directly by phone, WhatsApp, email, or visit us in person.', 'uploads/media/1797314711-c-interior-entrance-lobby.webp', '2026-12-11 05:40:51', '2026-12-15 06:05:13'),
(7, 'directors', 'Board of Directors', 'EXECUTIVE LEADERSHIP · EST. 1987', 'Board of <span class=\"text-gold\">Directors</span>.', 'Civil engineering leadership combining over four decades of local trust in Nagpur with international structural and design expertise.', 'assets/hero-architecture.jpg', '2026-12-11 05:40:51', '2026-12-11 05:40:51'),
(8, 'nri-corner', 'NRI Corner', 'NRI CORNER · GLOBAL INVESTOR DESK', 'Invest in Nagpur\'s <span class=\"text-gold\">Growth</span> From Anywhere.', 'Transparent, MahaRERA-compliant residential and commercial investments backed by 38+ years of engineering trust.', 'assets/project-capital.jpg', '2026-12-11 05:40:51', '2026-12-11 05:40:51'),
(9, 'faqs', 'FAQs', 'HELP CENTER · NAGPUR', 'Frequently Asked <span class=\"text-gold\">Questions</span>.', 'Clear answers on booking, MahaRERA compliance, financing, NRI purchases, and resale support at Himalaya Infraprojects.', 'assets/hero-architecture.jpg', '2026-12-11 05:40:51', '2026-12-11 05:40:51');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `module` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `created_at`, `updated_at`) VALUES
(1, 'Manage Projects', 'projects.manage', 'Projects', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(2, 'Manage Media', 'media.manage', 'Media', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(3, 'Manage Blogs', 'blogs.manage', 'Blogs', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(4, 'Manage Careers', 'careers.manage', 'Careers', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(5, 'Manage Enquiries', 'enquiries.manage', 'Enquiries', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(6, 'Manage Admins & Staff', 'admins.manage', 'Access Control', '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(7, 'Manage Roles & Permissions', 'roles.manage', 'Access Control', '2026-12-08 09:21:03', '2026-12-08 09:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(4, 3),
(5, 3),
(2, 4),
(3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `policy_pages`
--

CREATE TABLE `policy_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(500) DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(50) NOT NULL DEFAULT 'index, follow',
  `show_in_footer` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `policy_pages`
--

INSERT INTO `policy_pages` (`id`, `title`, `slug`, `subtitle`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `robots`, `show_in_footer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Privacy Policy', 'privacy-policy', 'How Himalaya Infraprojects collects, uses, and protects your personal information.', '<h2>1. Information We Collect</h2><p>When you enquire about our residential or commercial developments, schedule a site visit, or submit a career application, we may collect your name, phone number, email address, and enquiry preferences.</p><h2>2. How We Use Your Information</h2><p>Your details are used solely to respond to property enquiries, share sanctioned brochures or floor plans, schedule site tours, and coordinate customer support. We never sell or rent your personal data to third parties.</p><h2>3. Data Security &amp; Contact</h2><p>We implement reasonable administrative and technical safeguards to protect your information. For privacy requests, contact us at <a href=\"mailto:info@himalayainfra.com\">info@himalayainfra.com</a>.</p>', 'Privacy Policy — Himalaya Infraprojects', 'Read the Privacy Policy of Himalaya Infraprojects (India) Pvt. Ltd.', NULL, NULL, NULL, NULL, NULL, 'index, follow', 1, 1, 1, NULL, NULL),
(2, 'Terms & Conditions', 'terms-and-conditions', 'Terms governing the use of the Himalaya Infraprojects website and project information.', '<h2>1. Informational Purpose</h2><p>All architectural renders, floor plans, specifications, and project descriptions on this website are indicative and subject to sanctioned approvals from competent authorities.</p><h2>2. Intellectual Property</h2><p>All trademarks, logos, photography, and written content displayed on this website belong to Himalaya Infraprojects (India) Pvt. Ltd. and may not be reproduced without prior written consent.</p><h2>3. Governing Law</h2><p>These terms are governed by the laws of India, with jurisdiction in Nagpur, Maharashtra.</p>', 'Terms & Conditions — Himalaya Infraprojects', 'Read the Terms & Conditions for Himalaya Infraprojects.', NULL, NULL, NULL, NULL, NULL, 'index, follow', 1, 2, 1, NULL, NULL),
(3, 'RERA Compliance', 'rera-compliance', 'MahaRERA registration transparency and regulatory disclosures.', '<h2>MahaRERA Commitment</h2><p>Himalaya Infraprojects adheres strictly to the Real Estate (Regulation and Development) Act, 2016 (MahaRERA). Official registration numbers and verification links are published on each active project page.</p><p>You may verify project registrations directly on the official portal at <a href=\"https://maharera.maharashtra.gov.in/\" target=\"_blank\" rel=\"noopener noreferrer\">maharera.maharashtra.gov.in</a>.</p>', 'RERA Compliance — Himalaya Infraprojects', 'MahaRERA compliance and regulatory disclosures for Himalaya Infraprojects.', NULL, NULL, NULL, NULL, NULL, 'index, follow', 1, 3, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `stage` varchar(20) NOT NULL DEFAULT 'current',
  `status_pill` varchar(255) DEFAULT NULL,
  `badge_label` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `overview_text` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `brochure_path` varchar(255) DEFAULT NULL,
  `brochures` longtext DEFAULT NULL,
  `location` varchar(255) NOT NULL DEFAULT 'Nagpur',
  `config` varchar(255) DEFAULT NULL,
  `floors` varchar(255) DEFAULT NULL,
  `flats_per_floor` varchar(255) DEFAULT NULL,
  `parking` varchar(255) DEFAULT NULL,
  `status_year` varchar(255) DEFAULT NULL,
  `rera_number` varchar(255) DEFAULT NULL,
  `rera_url` varchar(255) DEFAULT NULL,
  `map_lat` decimal(10,7) DEFAULT NULL,
  `map_lng` decimal(10,7) DEFAULT NULL,
  `pillars` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pillars`)),
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `spatial_layouts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`spatial_layouts`)),
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(500) DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(50) NOT NULL DEFAULT 'index, follow',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_view_btn` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `slug`, `stage`, `status_pill`, `badge_label`, `short_description`, `subtitle`, `overview_text`, `hero_image`, `brochure_path`, `brochures`, `location`, `config`, `floors`, `flats_per_floor`, `parking`, `status_year`, `rera_number`, `rera_url`, `map_lat`, `map_lng`, `pillars`, `amenities`, `spatial_layouts`, `gallery`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `robots`, `sort_order`, `is_active`, `show_view_btn`, `created_at`, `updated_at`) VALUES
(1, 'Himalaya Signature', 'signature', 'current', 'CURRENT · ONGOING · NAGPUR', 'Ongoing', 'Himalaya Signature presents an exclusive collection of impeccably designed 4BHK residences.', 'Himalaya Signature presents an exclusive collection of impeccably designed 4BHK residences, where expansive spaces, elegant interiors, and contemporary architecture come together in perfect harmony. Every residence is Vastu-compliant, thoughtfully planned to enhance natural light, ventilation, and harmonious living.More than a home, Himalaya Signature is a statement of success, where timeless design, thoughtful planning, and exceptional living come together to create a legacy that endures.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'assets/project-signature.jpg', 'uploads/brochures/1797321218-himalaya-singnature-brochure.pdf', '[\"uploads\\/brochures\\/1797321218-himalaya-singnature-brochure.pdf\"]', 'Shivaji Nagar, Nagpur', '4B-2HK', 'G + 6 Floors', '3 Exclusive Flat', '3 Covered Car Parks', 'Ongoing · Current', 'P50500054321', 'https://maharera.maharashtra.gov.in/', 21.1397497, 79.0574418, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"At the entrance gate, peripheral areas, ground-floor lobby, every typical floor lobby and terrace lobby.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging\",\"description\":\"Conduiting provision for EV chargers at every allotted stack parking space,future-ready from day one.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"Provided as per planning regulations.\"},{\"icon\":\"dumbbell\",\"custom_icon\":\"\",\"title\":\"Indoor Gym\",\"description\":\"Indoor fitness facility designed to complement a balanced lifestyle.\"},{\"icon\":\"building\",\"custom_icon\":\"\",\"title\":\"Ground Floor Lobby\",\"description\":\"Fully air-conditioned,with a seating \\/ waiting area and reception.\"},{\"icon\":\"fire\",\"custom_icon\":\"\",\"title\":\"Fire Safety\",\"description\":\"Fire-fighting installations as per the Fire NOC issued by NMC.\"},{\"icon\":\"senior\",\"custom_icon\":\"\",\"title\":\"Seating & Landscaping\",\"description\":\"Landscaped terrace with thoughtfully placed seating for relaxation and leisure.\"},{\"icon\":\"retail\",\"custom_icon\":\"\",\"title\":\"Drivers Room\",\"description\":\"A dedicated room with attached toilet on the ground floor for outstation drivers.\"}]', '[{\"heading\":\"3D Isometric Floor Plan (101 \\u2013 601)\",\"description\":\"Engineered for effortless natural daylight, privacy, and zero-waste circulation\\u2014featuring expansive living and dining zones, en-suite bedrooms, and private sit-out balconies.\",\"bullets\":[\"Spacious living & dining hall with natural daylight\",\"En-suite bedrooms with cross-ventilated windows\",\"Dedicated sit-out balconies & modern kitchen layout\"],\"image\":\"uploads\\/media\\/1797318132-k-flat-no-101jpg.webp\"},{\"heading\":\"3D Isometric Floor Plan (102 \\u2013 602)\",\"description\":\"Engineered for effortless natural daylight, privacy, and zero-waste circulation\\u2014featuring expansive living and dining zones, en-suite bedrooms, and private sit-out balconies.\",\"bullets\":[\"Spacious living & dining hall with natural daylight\",\"En-suite bedrooms with cross-ventilated windows\",\"Dedicated sit-out balconies & modern kitchen layout\"],\"image\":\"uploads\\/media\\/1797318006-l-flat-no-102jpg.webp\"},{\"heading\":\"3D Isometric Floor Plan (103 \\u2013 603)\",\"description\":\"Engineered for effortless natural daylight, privacy, and zero-waste circulation\\u2014featuring expansive living and dining zones, en-suite bedrooms, and private sit-out balconies.\",\"bullets\":[\"Spacious living & dining hall with natural daylight\",\"En-suite bedrooms with cross-ventilated windows\",\"Dedicated sit-out balconies & modern kitchen layout\"],\"image\":\"uploads\\/media\\/1797318055-m-flat-no-103jpg.webp\"}]', '[{\"image\":\"assets\\/signature-gallery-1.jpg\",\"caption\":\"Entrance Reception & Lobby\"},{\"image\":\"assets\\/signature-gallery-2.jpg\",\"caption\":\"Common Floor Lobby\"},{\"image\":\"assets\\/signature-gallery-3.jpg\",\"caption\":\"Front Twilight Elevation\"},{\"image\":\"assets\\/project-signature.jpg\",\"caption\":\"Front\"},{\"image\":\"assets\\/signature-gallery-5.jpg\",\"caption\":\"Living & Dining Room\"},{\"image\":\"assets\\/signature-gallery-6.jpg\",\"caption\":\"Formal Living Lounge\"},{\"image\":\"assets\\/signature-gallery-7.jpg\",\"caption\":\"Rooftop Sitting Area\"},{\"image\":\"assets\\/signature-gallery-8.jpg\",\"caption\":\"Corner Exterior Elevation\"}]', 'Himalaya Signature — Luxury Residences in West Nagpur', 'Explore Himalaya Signature in West Nagpur with 3D spatial layouts, curated amenities, and MahaRERA registration P50500054321.', 'Himalaya Signature, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Flat No. 101 – 104, Nagpur real estate, current project Nagpur', NULL, 'Himalaya Signature — Luxury Residences in West Nagpur', 'Explore Himalaya Signature in West Nagpur with 3D spatial layouts, curated amenities, and MahaRERA registration P50500054321.', 'assets/project-signature.jpg', 'index, follow', 1, 1, 1, NULL, '2026-12-19 09:45:12'),
(2, 'Himalaya Sunshine', 'sunshine', 'past', 'CURRENT · ONGOING · DABHA', '2025', 'Himalaya Sunshine is an exclusive community offering elegantly designed Twin Bungalows, Row Houses & Apartments', 'Himalaya Sunshine is an exclusive community offering elegantly designed Twin Bungalows, Row houses & Apartments. The residents would enjoy luxurious city living experience at Himalaya Sunshine. The contemporary style of architecture has been combined with finest amenities and open spaces that suit the 21st century urban lifestyle. With large children play area, tennis court, cricket pitch, sit outs & fully equipped gymnasium, rooftop swimming pool, indoor games, you will enjoy every minute of your leisure time.', 'Thoughtfully planned low-density living surrounded by landscaped avenues, children’s play areas, and serene green parks in Dabha.', 'assets/project-sunshine.jpg', 'uploads/brochures/1797402338-lgjc-1797321218-himalaya-singnature-brochure.pdf', '[\"uploads\\/brochures\\/1797402338-lgjc-1797321218-himalaya-singnature-brochure.pdf\",\"uploads\\/brochures\\/1797402338-pnc7-himalaya-singnature-brochure.pdf\"]', 'Dabha, Nagpur', 'Bungalows & 2/3 BHK', 'G + 4 Floors / Villas', '4 Flats / Floor', '1–2 Covered Car Parks', 'Completed · 2017', 'P50500048912', 'https://maharera.maharashtra.gov.in/', 21.1654965, 79.0013234, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"},{\"icon\":\"battery\",\"custom_icon\":\"\",\"title\":\"100% DG Power Backup\",\"description\":\"Seamless backup for lifts, water pumps, and common-area lighting.\"},{\"icon\":\"playground\",\"custom_icon\":\"\",\"title\":\"Children,s Play Area\",\"description\":\"Safe and engaging play area designed for children\'s recreation and enjoyment.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Garden\",\"description\":\"Landscaped garden with lush greenery and a serene outdoor environment.\"},{\"icon\":\"sports\",\"custom_icon\":\"\",\"title\":\"Tennis Court\",\"description\":\"Well-maintained tennis court designed for an enjoyable and active sporting experience.\"},{\"icon\":\"basketball\",\"custom_icon\":\"\",\"title\":\"Netted Mini Football Pitch\",\"description\":\"Netted mini football pitch designed for energetic matches and outdoor sports activities.\"},{\"icon\":\"basketball\",\"custom_icon\":\"\",\"title\":\"Netted Mini Cricket Pitch\",\"description\":\"Netted mini cricket pitch designed for practice sessions and friendly matches.\"},{\"icon\":\"dumbbell\",\"custom_icon\":\"\",\"title\":\"Outdoor Gym\",\"description\":\"Outdoor fitness zone featuring exercise equipment for active and healthy living.\"},{\"icon\":\"banquet\",\"custom_icon\":\"\",\"title\":\"Community\\/Mediation Hall\",\"description\":\"Multipurpose community hall designed for social gatherings, meetings, and celebrations.\"},{\"icon\":\"senior\",\"custom_icon\":\"\",\"title\":\"Elderly Sit-Out Area\",\"description\":\"Comfortable seating area thoughtfully designed for senior citizens to unwind and enjoy their time outdoors.\"},{\"icon\":\"pool\",\"custom_icon\":\"\",\"title\":\"Fountains and Park Benches\",\"description\":\"Decorative water fountains complemented by landscaped seating areas.\"},{\"icon\":\"pool\",\"custom_icon\":\"\",\"title\":\"Rooftop Swimming Pool\",\"description\":\"Rooftop swimming pool offering a refreshing escape with elevated views.\"},{\"icon\":\"theatre\",\"custom_icon\":\"\",\"title\":\"Mini Theatre\",\"description\":\"Private mini theatre designed for an immersive cinematic experience.\"},{\"icon\":\"library\",\"custom_icon\":\"\",\"title\":\"Library\",\"description\":\"Quiet library space designed for reading, learning, and focused study.\"}]', '[{\"heading\":\"Twin Bungalows Ground Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"Every home is prudently designed featuring high ceilings, lavishly sized rooms,large windows and doors providing a feeling of grandness. The four bedroom triplex homes with their own terrace provide generous space for your family and friends\"],\"image\":\"uploads\\/media\\/1797402925-8p84-twin-bunglow-ground-flooor-plan.webp\"},{\"heading\":\"Twin Bungalows First Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"Every home is prudently designed featuring high ceilings, lavishly sized rooms,large windows and doors providing a feeling of grandness. The four bedroom triplex homes with their own terrace provide generous space for your family and friends\"],\"image\":\"uploads\\/media\\/1797402896-bzyh-r-5row-house-1st-floor.webp\"},{\"heading\":\"Twin Bungalows Second Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"Every home is prudently designed featuring high ceilings, lavishly sized rooms,large windows and doors providing a feeling of grandness. The four bedroom triplex homes with their own terrace provide generous space for your family and friends\"],\"image\":\"uploads\\/media\\/1797402925-jddq-twin-bungalow-second-floor-plan.webp\"},{\"heading\":\"Row House Ground Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"These 3 bedroom duplex homes with their charming architecture are the essence of Himalaya Sunshine. Spacious living, dining and family seating areas along with luxurious specifications makes it an ideal dwelling for a medium sized family.\"],\"image\":\"uploads\\/media\\/1797402895-jg2k-r-4-row-house-ground-floor.webp\"},{\"heading\":\"Row House First Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"These 3 bedroom duplex homes with their charming architecture are the essence of Himalaya Sunshine. Spacious living, dining and family seating areas along with luxurious specifications makes it an ideal dwelling for a medium sized family.\"],\"image\":\"uploads\\/media\\/1797402896-bzyh-r-5row-house-1st-floor.webp\"},{\"heading\":\"Row House Second Floor\",\"description\":\"Thoughtfully planned low-density living surrounded by landscaped avenues, children\\u2019s play areas, and serene green parks in Dabha.\",\"bullets\":[\"These 3 bedroom duplex homes with their charming architecture are the essence of Himalaya Sunshine. Spacious living, dining and family seating areas along with luxurious specifications makes it an ideal dwelling for a medium sized family.\"],\"image\":\"uploads\\/media\\/1797402897-6hme-r-6-row-house-2nd-floor.webp\"}]', '[{\"image\":\"assets\\/sunshine-gallery-1.jpg\",\"caption\":\"Apartment Towers Elevation\"},{\"image\":\"assets\\/sunshine-gallery-2.jpg\",\"caption\":\"Landscaped Lawn & Tennis Court\"},{\"image\":\"assets\\/sunshine-gallery-3.jpg\",\"caption\":\"3D Isometric Row House Plan\"},{\"image\":\"assets\\/sunshine-gallery-4.jpg\",\"caption\":\"Rooftop Swimming Pool & Deck\"},{\"image\":\"assets\\/sunshine-gallery-5.jpg\",\"caption\":\"Banquet & Clubhouse Hall\"},{\"image\":\"assets\\/sunshine-gallery-6.jpg\",\"caption\":\"Modern Fitness Center\"},{\"image\":\"assets\\/sunshine-gallery-7.jpg\",\"caption\":\"Row House Second Floor Plan\"},{\"image\":\"assets\\/sunshine-gallery-8.jpg\",\"caption\":\"Clubhouse & Rooftop Pool Aerial\"},{\"image\":\"uploads\\/media\\/1797316183-a-entrance-gate.webp\",\"caption\":\"A Entrance Gate\"},{\"image\":\"uploads\\/media\\/1797316225-b-row-house-day-view.webp\",\"caption\":\"B Row House Day View\"},{\"image\":\"uploads\\/media\\/1797316334-c-row-house-night-view.webp\",\"caption\":\"C Row House Night View\"},{\"image\":\"uploads\\/media\\/1797316364-d-twin-bungalow-day-view.webp\",\"caption\":\"D Twin Bungalow Day View\"},{\"image\":\"uploads\\/media\\/1797316563-open-space-1.webp\",\"caption\":\"Open Space\"},{\"image\":\"uploads\\/media\\/1797329469-t-1-floor-plan-twin-bungalow-ground-floor.webp\",\"caption\":\"Floor Plan Twin Bungalow Ground Floor\"},{\"image\":\"uploads\\/media\\/1797490112-5jcl-2bhk-typical-2-to-8-floor-plan.webp\",\"caption\":\"2BHK Typical 2 to 8 Floor Plan\"},{\"image\":\"uploads\\/media\\/1797490242-kvhj-floor-plan-commercial.webp\",\"caption\":\"Floor Plan Commercial\"}]', 'Himalaya Sunshine — Twin Bungalows & Apartments in Dabha, Nagpur', 'Discover Himalaya Sunshine in Dabha, Nagpur — twin bungalows, row houses, and 2/3 BHK apartments.', 'Himalaya Sunshine, Dabha, Nagpur, Himalaya Infraprojects, Bungalows & 2/3 BHK, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Sunshine — Twin Bungalows & Apartments in Dabha, Nagpur', 'Discover Himalaya Sunshine in Dabha, Nagpur — twin bungalows, row houses, and 2/3 BHK apartments.', 'assets/project-sunshine.jpg', 'index, follow', 2, 1, 1, NULL, '2026-12-17 11:27:12'),
(3, 'Himalaya Empire', 'empire', 'past', 'COMPLETED · 2012 · NARENDRA NAGAR', '2016', 'Himalaya Empire in Narendra Nagar, Nagpur — 2 & 3 BHK Residences crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Empire in Narendra Nagar, Nagpur — 2 & 3 BHK Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797402094-x6ef-himempire.jpg', NULL, '[]', 'Narendra Nagar, Nagpur', '2 & 3 BHK Residences', 'Residential Development', '4 Flats', 'Dedicated Parking', 'Completed · 2012', NULL, 'https://maharera.maharashtra.gov.in/', 21.0987693, 79.0841534, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"},{\"icon\":\"jogging\",\"custom_icon\":\"\",\"title\":\"Jogging Track\",\"description\":\"Well-planned jogging track with a smooth pathway for daily fitness routines.\"},{\"icon\":\"dumbbell\",\"custom_icon\":\"\",\"title\":\"Indoor Gym\",\"description\":\"Modern indoor gym with a comfortable setting for daily workouts and fitness training.\"},{\"icon\":\"playground\",\"custom_icon\":\"\",\"title\":\"Children\'s Play Area\",\"description\":\"Colourful children\'s play area designed for fun, play, and outdoor activities.\"},{\"icon\":\"retail\",\"custom_icon\":\"\",\"title\":\"Community Hall\",\"description\":\"Spacious community hall for social gatherings, family functions, and special occasions.\"}]', '[{\"heading\":\"Himalaya Empire Layout Overview\",\"description\":\"Thoughtfully planned 2 & 3 BHK Residences in Narendra Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Empire — Narendra Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Empire (2012) in Narendra Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Empire, Narendra Nagar, Nagpur, Himalaya Infraprojects, 2 & 3 BHK Residences, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Empire — Narendra Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Empire (2012) in Narendra Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 3, 1, 0, NULL, '2026-12-17 11:27:27'),
(4, 'Himalaya Galaxy 2', 'himalaya-galaxy-2', 'past', 'COMPLETED · 2011 · AMARAVATI ROAD', '2011', 'Himalaya Galaxy 2 in Amaravati Road, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Galaxy 2 in Amaravati Road, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797402095-h3n4-himgalaxy.jpg', NULL, '[]', 'Amaravati Road, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2011', NULL, 'https://maharera.maharashtra.gov.in/', 21.1489325, 79.0339492, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Galaxy 2 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Amaravati Road, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Galaxy 2 — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Galaxy 2 (2011) in Amaravati Road, Nagpur by Himalaya Infraprojects.', 'Himalaya Galaxy 2, Amaravati Road, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Galaxy 2 — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Galaxy 2 (2011) in Amaravati Road, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 4, 1, 0, NULL, '2026-12-17 11:27:00'),
(5, 'Himalaya Annex', 'himalaya-annex', 'past', 'COMPLETED · 2011 · SHIVAJI NAGAR', '2011', 'Himalaya Annex in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Annex in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2011', NULL, 'https://maharera.maharashtra.gov.in/', 21.1349930, 79.0580480, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Annex Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Annex — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Annex (2011) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Annex, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Annex — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Annex (2011) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 5, 1, 0, NULL, '2026-12-17 11:55:49'),
(6, 'Himalaya Galaxy 1', 'himalaya-galaxy-1', 'past', 'COMPLETED · 2010 · AMARAVATI ROAD', '2010', 'Himalaya Galaxy 1 in Amaravati Road, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Galaxy 1 in Amaravati Road, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797402095-h3n4-himgalaxy.jpg', NULL, '[]', 'Amaravati Road, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2010', NULL, 'https://maharera.maharashtra.gov.in/', 21.1489875, 79.0341692, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Galaxy 1 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Amaravati Road, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Galaxy 1 — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Galaxy 1 (2010) in Amaravati Road, Nagpur by Himalaya Infraprojects.', 'Himalaya Galaxy 1, Amaravati Road, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Galaxy 1 — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Galaxy 1 (2010) in Amaravati Road, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 6, 1, 0, NULL, '2026-12-17 11:27:47'),
(7, 'Himalaya Prestige', 'himalaya-prestige', 'past', 'COMPLETED · 2008 · VNIT', '2008', 'Himalaya Prestige in VNIT, Nagpur — Residential Residences crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Prestige in VNIT, Nagpur — Residential Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797674779-qcsk-prestige.webp', NULL, '[]', 'VNIT, Nagpur', 'Residential Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2008', NULL, 'https://maharera.maharashtra.gov.in/', 21.1206048, 79.0533440, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Prestige Layout Overview\",\"description\":\"Thoughtfully planned Residential Residences in VNIT, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-capital.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Prestige — VNIT, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Prestige (2008) in VNIT, Nagpur by Himalaya Infraprojects.', 'Himalaya Prestige, VNIT, Nagpur, Himalaya Infraprojects, Residential Residences, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Prestige — VNIT, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Prestige (2008) in VNIT, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 7, 1, 0, NULL, '2026-12-19 10:06:29'),
(8, 'Himalaya Crown', 'himalaya-crown', 'past', 'COMPLETED · 2006 · LAW COLLEGE SQUARE', '2006', 'Himalaya Crown in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Crown in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797933897-gkxa-architectural-sketch-of-himagaya-crown.webp', NULL, '[]', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2006', NULL, 'https://maharera.maharashtra.gov.in/', 21.1467834, 79.0601063, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Crown Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Crown — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Crown (2006) in Law College Square, Nagpur by Himalaya Infraprojects.', 'Himalaya Crown, Law College Square, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Crown — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Crown (2006) in Law College Square, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 8, 1, 0, NULL, '2026-12-22 12:43:16'),
(9, 'Himalaya Valley', 'himalaya-valley', 'past', 'COMPLETED · 2004 · AMARAVATI ROAD', '2004', 'Himalaya Valley in Amaravati Road, Nagpur — Residential Enclave crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Valley in Amaravati Road, Nagpur — Residential Enclave built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Amaravati Road, Nagpur', 'Residential Enclave', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2004', NULL, 'https://maharera.maharashtra.gov.in/', 21.1477289, 79.0452434, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Valley Layout Overview\",\"description\":\"Thoughtfully planned Residential Enclave in Amaravati Road, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Valley — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Valley (2004) in Amaravati Road, Nagpur by Himalaya Infraprojects.', 'Himalaya Valley, Amaravati Road, Nagpur, Himalaya Infraprojects, Residential Enclave, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Valley — Amaravati Road, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Valley (2004) in Amaravati Road, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 9, 1, 0, NULL, '2026-12-17 11:28:29'),
(10, 'Himalaya Pride', 'himalaya-pride', 'past', 'COMPLETED · 2001 · LAW COLLEGE SQUARE', '2001', 'Himalaya Pride in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Pride in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2001', NULL, 'https://maharera.maharashtra.gov.in/', 21.1457067, 79.0642535, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Pride Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Pride — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Pride (2001) in Law College Square, Nagpur by Himalaya Infraprojects.', 'Himalaya Pride, Law College Square, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Pride — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Pride (2001) in Law College Square, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 10, 1, 0, NULL, '2026-12-17 11:28:39'),
(11, 'Himalaya Paradise', 'himalaya-paradise', 'past', 'COMPLETED · 2000 · LAW COLLEGE SQUARE', '2000', 'Himalaya Paradise in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Paradise in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 2000', NULL, 'https://maharera.maharashtra.gov.in/', 21.1531670, 79.0675250, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Paradise Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Paradise — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Paradise (2000) in Law College Square, Nagpur by Himalaya Infraprojects.', 'Himalaya Paradise, Law College Square, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Paradise — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Paradise (2000) in Law College Square, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 11, 1, 0, NULL, '2026-12-19 06:32:11'),
(12, 'Himalaya Meridian', 'himalaya-meridian', 'past', 'COMPLETED · 1999 · SHIVAJI NAGAR', '1999', 'Himalaya Meridian in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Meridian in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1999', NULL, 'https://maharera.maharashtra.gov.in/', 21.1345913, 79.0566495, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Meridian Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Meridian — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Meridian (1999) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Meridian, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Meridian — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Meridian (1999) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 12, 1, 0, NULL, '2026-12-17 11:29:01'),
(13, 'Him Ganga', 'him-ganga-dhantoli', 'past', 'COMPLETED · 1999 · DHANTOLI', '1999', 'Him Ganga in Dhantoli, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Ganga in Dhantoli, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Dhantoli, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1999', NULL, 'https://maharera.maharashtra.gov.in/', 21.1364486, 79.0834041, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Ganga Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Dhantoli, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Ganga — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Him Ganga (1999) in Dhantoli, Nagpur by Himalaya Infraprojects.', 'Him Ganga, Dhantoli, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Ganga — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Him Ganga (1999) in Dhantoli, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 13, 1, 0, NULL, '2026-12-17 11:29:24'),
(14, 'Himalaya Enclave', 'himalaya-enclave', 'past', 'COMPLETED · 1998 · SHIVAJI NAGAR', '1998', 'Himalaya Enclave in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Enclave in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1998', NULL, 'https://maharera.maharashtra.gov.in/', 21.1340941, 79.0558319, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Enclave Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Enclave — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Enclave (1998) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Enclave, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Enclave — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Enclave (1998) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 14, 1, 0, NULL, '2026-12-17 11:34:27'),
(15, 'Himalaya Park 2', 'himalaya-park-2', 'past', 'COMPLETED · 1997 · SHIVAJI NAGAR', '1997', 'Himalaya Park 2 in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Park 2 in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1997', NULL, 'https://maharera.maharashtra.gov.in/', 21.1383869, 79.0564045, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Park 2 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Park 2 — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Park 2 (1997) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Park 2, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Park 2 — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Park 2 (1997) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 15, 1, 0, NULL, '2026-12-17 11:29:50'),
(16, 'Himalaya Park 1', 'himalaya-park-1', 'past', 'COMPLETED · 1996 · SHIVAJI NAGAR', '1996', 'Himalaya Park 1 in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Park 1 in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1996', NULL, 'https://maharera.maharashtra.gov.in/', 21.1383869, 79.0564045, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Park 1 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Park 1 — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Park 1 (1996) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Park 1, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Park 1 — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Park 1 (1996) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 16, 1, 0, NULL, '2026-12-17 11:30:10'),
(17, 'Himalaya Classic', 'himalaya-classic', 'past', 'COMPLETED · 1996 · SHIVAJI NAGAR', '1996', 'Himalaya Classic in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Classic in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1996', NULL, 'https://maharera.maharashtra.gov.in/', 21.1368741, 79.0582985, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Classic Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Classic — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Classic (1996) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Classic, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Classic — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Classic (1996) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 17, 1, 0, NULL, '2026-12-17 11:30:27'),
(18, 'Himalaya Accord', 'himalaya-accord', 'past', 'COMPLETED · 1995 · LAW COLLEGE SQUARE', '1995', 'Himalaya Accord in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Accord in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797675530-ddls-accord.webp', NULL, '[]', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1995', NULL, 'https://maharera.maharashtra.gov.in/', 21.1466350, 79.0605180, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Accord Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Accord — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Accord (1995) in Law College Square, Nagpur by Himalaya Infraprojects.', 'Himalaya Accord, Law College Square, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Accord — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Accord (1995) in Law College Square, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 18, 1, 0, NULL, '2026-12-19 10:18:55'),
(19, 'Himalaya Mansion', 'himalaya-mansion', 'past', 'COMPLETED · 1995 · DHANTOLI', '1995', 'Himalaya Mansion in Dhantoli, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Mansion in Dhantoli, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797675873-adkp-mansion.webp', NULL, '[]', 'Dhantoli, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1995', NULL, 'https://maharera.maharashtra.gov.in/', 21.1333216, 79.0818885, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Mansion Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Dhantoli, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Mansion — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Mansion (1995) in Dhantoli, Nagpur by Himalaya Infraprojects.', 'Himalaya Mansion, Dhantoli, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Mansion — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Mansion (1995) in Dhantoli, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 19, 1, 0, NULL, '2026-12-19 10:24:35'),
(20, 'Himalaya Hills', 'himalaya-hills', 'past', 'COMPLETED · 1994 · RAM NAGAR', '1994', 'Himalaya Hills in Ram Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Hills in Ram Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Ram Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, 'https://maharera.maharashtra.gov.in/', 21.1338270, 79.0478630, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Hills Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Ram Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Hills — Ram Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Hills (1994) in Ram Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Hills, Ram Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Hills — Ram Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Hills (1994) in Ram Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 20, 1, 0, NULL, '2026-12-19 08:09:02'),
(21, 'Niyogi Bhawan', 'niyogi-bhawan', 'past', 'COMPLETED · 1994 · DHANTOLI', '1994', 'Niyogi Bhawan in Dhantoli, Nagpur — Residential Landmark crafted with Himalaya Infraprojects\' enduring structural quality.', 'Niyogi Bhawan in Dhantoli, Nagpur — Residential Landmark built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Dhantoli, Nagpur', 'Residential Landmark', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, 'https://maharera.maharashtra.gov.in/', 21.1334000, 79.0781000, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Niyogi Bhawan Layout Overview\",\"description\":\"Thoughtfully planned Residential Landmark in Dhantoli, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-capital.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Niyogi Bhawan — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Niyogi Bhawan (1994) in Dhantoli, Nagpur by Himalaya Infraprojects.', 'Niyogi Bhawan, Dhantoli, Nagpur, Himalaya Infraprojects, Residential Landmark, Nagpur real estate, past project Nagpur', NULL, 'Niyogi Bhawan — Dhantoli, Nagpur | Himalaya Infraprojects', 'Explore Niyogi Bhawan (1994) in Dhantoli, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 21, 1, 0, NULL, '2026-12-17 11:31:11'),
(22, 'Him Ganga', 'him-ganga-pandelayout', 'past', 'COMPLETED · 1994 · PANDE LAYOUT', '1994', 'Him Ganga in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Ganga in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1994', NULL, 'https://maharera.maharashtra.gov.in/', 21.1051881, 79.0634536, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Ganga Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Ganga — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Ganga (1994) in Pande Layout, Nagpur by Himalaya Infraprojects.', 'Him Ganga, Pande Layout, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Ganga — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Ganga (1994) in Pande Layout, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 22, 1, 0, NULL, '2026-12-17 11:31:54'),
(23, 'Him Pushpa', 'him-pushpa', 'past', 'COMPLETED · 1993 · TRIMURTI NAGAR', '1993', 'Him Pushpa in Trimurti Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Pushpa in Trimurti Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Trimurti Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1993', NULL, 'https://maharera.maharashtra.gov.in/', 21.1159000, 79.0346000, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Pushpa Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Trimurti Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Pushpa — Trimurti Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Pushpa (1993) in Trimurti Nagar, Nagpur by Himalaya Infraprojects.', 'Him Pushpa, Trimurti Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Pushpa — Trimurti Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Pushpa (1993) in Trimurti Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 23, 1, 0, NULL, '2026-12-17 11:32:04'),
(24, 'Him Varsha 2', 'him-varsha-2', 'past', 'COMPLETED · 1993 · PANDE LAYOUT', '1993', 'Him Varsha 2 in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Varsha 2 in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1993', NULL, 'https://maharera.maharashtra.gov.in/', 21.1054531, 79.0628744, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Varsha 2 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Varsha 2 — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Varsha 2 (1993) in Pande Layout, Nagpur by Himalaya Infraprojects.', 'Him Varsha 2, Pande Layout, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Varsha 2 — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Varsha 2 (1993) in Pande Layout, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 24, 1, 0, NULL, '2026-12-17 11:32:14'),
(25, 'Him Sagar', 'him-sagar', 'past', 'COMPLETED · 1992 · SHIVAJI NAGAR', '1992', 'Him Sagar in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Sagar in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1992', NULL, 'https://maharera.maharashtra.gov.in/', 21.1380337, 79.0581709, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Sagar Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Sagar — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Sagar (1992) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Him Sagar, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Sagar — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Sagar (1992) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 25, 1, 0, NULL, '2026-12-17 11:32:23'),
(26, 'Him Varsha 1', 'him-varsha-1', 'past', 'COMPLETED · 1992 · PANDE LAYOUT', '1992', 'Him Varsha 1 in Pande Layout, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Varsha 1 in Pande Layout, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Pande Layout, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1992', NULL, 'https://maharera.maharashtra.gov.in/', 21.1054531, 79.0628744, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Varsha 1 Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Pande Layout, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Varsha 1 — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Varsha 1 (1992) in Pande Layout, Nagpur by Himalaya Infraprojects.', 'Him Varsha 1, Pande Layout, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Varsha 1 — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Varsha 1 (1992) in Pande Layout, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 26, 1, 0, NULL, '2026-12-17 11:32:33'),
(27, 'Himalaya Visava', 'himalaya-visava', 'past', 'COMPLETED · 1991 · LAW COLLEGE SQUARE', '1991', 'Himalaya Visava in Law College Square, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Visava in Law College Square, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Law College Square, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, 'https://maharera.maharashtra.gov.in/', 21.1455000, 79.0645000, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Visava Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Law College Square, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Visava — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Visava (1991) in Law College Square, Nagpur by Himalaya Infraprojects.', 'Himalaya Visava, Law College Square, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Visava — Law College Square, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Visava (1991) in Law College Square, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 27, 1, 0, NULL, '2026-12-17 11:32:41'),
(28, 'Him Shikhar', 'him-shikhar', 'past', 'COMPLETED · 1991 · SHIVAJI NAGAR', '1991', 'Him Shikhar in Shivaji Nagar, Nagpur — Residential Apartments crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Shikhar in Shivaji Nagar, Nagpur — Residential Apartments built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797676632-0qfa-himshikar.webp', NULL, '[]', 'Shivaji Nagar, Nagpur', 'Residential Apartments', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, 'https://maharera.maharashtra.gov.in/', 21.1353646, 79.0577070, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Shikhar Layout Overview\",\"description\":\"Thoughtfully planned Residential Apartments in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Shikhar — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Shikhar (1991) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Him Shikhar, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Residential Apartments, Nagpur real estate, past project Nagpur', NULL, 'Him Shikhar — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Shikhar (1991) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 28, 1, 0, NULL, '2026-12-19 10:37:18'),
(29, 'Kishor Commercial Complex', 'kishor-commercial-complex', 'past', 'COMPLETED · 1991 · CHHATRAPATI NAGAR', '1991', 'Kishor Commercial Complex in Chhatrapati Nagar, Nagpur — Commercial Complex crafted with Himalaya Infraprojects\' enduring structural quality.', 'Kishor Commercial Complex in Chhatrapati Nagar, Nagpur — Commercial Complex built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Chhatrapati Nagar, Nagpur', 'Commercial Complex', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1991', NULL, 'https://maharera.maharashtra.gov.in/', 21.1100814, 79.0742147, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Kishor Commercial Complex Layout Overview\",\"description\":\"Thoughtfully planned Commercial Complex in Chhatrapati Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-capital.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Kishor Commercial Complex — Chhatrapati Nagar, Nagpur | Himalaya Infraprojects', 'Explore Kishor Commercial Complex (1991) in Chhatrapati Nagar, Nagpur by Himalaya Infraprojects.', 'Kishor Commercial Complex, Chhatrapati Nagar, Nagpur, Himalaya Infraprojects, Commercial Complex, Nagpur real estate, past project Nagpur', NULL, 'Kishor Commercial Complex — Chhatrapati Nagar, Nagpur | Himalaya Infraprojects', 'Explore Kishor Commercial Complex (1991) in Chhatrapati Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 29, 1, 0, NULL, '2026-12-17 11:33:09'),
(30, 'Manoshanti', 'manoshanti', 'past', 'COMPLETED · 1989 · SHIVAJI NAGAR', '1989', 'Manoshanti in Shivaji Nagar, Nagpur — Heritage Residences crafted with Himalaya Infraprojects\' enduring structural quality.', 'Manoshanti in Shivaji Nagar, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1989', NULL, 'https://maharera.maharashtra.gov.in/', 21.1399071, 79.0565934, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Manoshanti Layout Overview\",\"description\":\"Thoughtfully planned Heritage Residences in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Manoshanti — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Manoshanti (1989) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Manoshanti, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Heritage Residences, Nagpur real estate, past project Nagpur', NULL, 'Manoshanti — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Manoshanti (1989) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 30, 1, 0, NULL, '2026-12-17 11:33:17'),
(31, 'Him Sai', 'him-sai', 'past', 'COMPLETED · 1989 · PANDE LAYOUT', '1989', 'Him Sai in Pande Layout, Nagpur — Heritage Residences crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Sai in Pande Layout, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', 'uploads/media/1797676892-w9ou-himsai.webp', NULL, '[]', 'Pande Layout, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1989', NULL, 'https://maharera.maharashtra.gov.in/', 21.1097233, 79.0645993, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Sai Layout Overview\",\"description\":\"Thoughtfully planned Heritage Residences in Pande Layout, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-sunshine.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Sai — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Sai (1989) in Pande Layout, Nagpur by Himalaya Infraprojects.', 'Him Sai, Pande Layout, Nagpur, Himalaya Infraprojects, Heritage Residences, Nagpur real estate, past project Nagpur', NULL, 'Him Sai — Pande Layout, Nagpur | Himalaya Infraprojects', 'Explore Him Sai (1989) in Pande Layout, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 31, 1, 0, NULL, '2026-12-19 10:41:34'),
(32, 'Him Gauri', 'him-gauri', 'past', 'COMPLETED · 1988 · SHIVAJI NAGAR', '1988', 'Him Gauri in Shivaji Nagar, Nagpur — Heritage Residences crafted with Himalaya Infraprojects\' enduring structural quality.', 'Him Gauri in Shivaji Nagar, Nagpur — Heritage Residences built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Shivaji Nagar, Nagpur', 'Heritage Residences', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1988', NULL, 'https://maharera.maharashtra.gov.in/', 21.1363989, 79.0566894, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Him Gauri Layout Overview\",\"description\":\"Thoughtfully planned Heritage Residences in Shivaji Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/project-empire.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Him Gauri — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Gauri (1988) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', 'Him Gauri, Shivaji Nagar, Nagpur, Himalaya Infraprojects, Heritage Residences, Nagpur real estate, past project Nagpur', NULL, 'Him Gauri — Shivaji Nagar, Nagpur | Himalaya Infraprojects', 'Explore Him Gauri (1988) in Shivaji Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 32, 1, 0, NULL, '2026-12-17 11:33:36'),
(33, 'Himalaya Apartment', 'himalaya-apartment', 'past', 'COMPLETED · 1987 · RAVI NAGAR', 'Completed · 1987', 'Himalaya Apartment in Ravi Nagar, Nagpur — Foundational Landmark crafted with Himalaya Infraprojects\' enduring structural quality.', 'Himalaya Apartment in Ravi Nagar, Nagpur — Foundational Landmark built with civil engineering precision and lasting architectural value.', 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.', NULL, NULL, '[]', 'Ravi Nagar, Nagpur', 'Foundational Landmark', 'Residential Development', 'Spacious Floor Plates', 'Dedicated Parking', 'Completed · 1987', NULL, 'https://maharera.maharashtra.gov.in/', 21.1483916, 79.0551473, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"},{\"icon\":\"elevator\",\"custom_icon\":\"\",\"title\":\"High-Speed Elevators\",\"description\":\"Branded automatic passenger & stretcher lifts with power backup.\"},{\"icon\":\"bolt\",\"custom_icon\":\"\",\"title\":\"EV Charging & Solar\",\"description\":\"EV charging points in parking bays and solar lighting for common areas.\"},{\"icon\":\"droplet\",\"custom_icon\":\"\",\"title\":\"Rainwater Harvesting\",\"description\":\"IGBC-aligned groundwater recharge pits and water-efficient fixtures.\"},{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Landscaped Sit-Outs\",\"description\":\"Green terrace\\/podium zones with senior-citizen seating and walkways.\"},{\"icon\":\"car\",\"custom_icon\":\"\",\"title\":\"Covered Car Parking\",\"description\":\"Allotted stilt\\/basement parking with wide turning radii.\"}]', '[{\"heading\":\"Himalaya Apartment Layout Overview\",\"description\":\"Thoughtfully planned Foundational Landmark in Ravi Nagar, Nagpur.\",\"bullets\":[\"Natural cross-ventilation and daylight\",\"Functional living & dining spaces\",\"Quality RCC construction\"],\"image\":\"assets\\/hero-architecture.jpg\"}]', '[{\"image\":\"assets\\/gallery-pool.jpg\",\"caption\":\"Infinity Swimming Pool & Deck\"},{\"image\":\"assets\\/gallery-clubhouse.jpg\",\"caption\":\"Luxury Clubhouse Lounge\"},{\"image\":\"assets\\/gallery-lobby.jpg\",\"caption\":\"Double-Height Entrance Lobby\"},{\"image\":\"assets\\/hero-architecture.jpg\",\"caption\":\"Exterior Elevation\"}]', 'Himalaya Apartment — Ravi Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Apartment (1987) in Ravi Nagar, Nagpur by Himalaya Infraprojects.', 'Himalaya Apartment, Ravi Nagar, Nagpur, Himalaya Infraprojects, Foundational Landmark, Nagpur real estate, past project Nagpur', NULL, 'Himalaya Apartment — Ravi Nagar, Nagpur | Himalaya Infraprojects', 'Explore Himalaya Apartment (1987) in Ravi Nagar, Nagpur by Himalaya Infraprojects.', NULL, 'index, follow', 33, 1, 0, NULL, '2026-12-17 11:33:43'),
(34, 'Himalaya Vishwa 2', 'himalaya-vishwa-2', 'past', NULL, NULL, 'Premium Bungalow Plots At Wardha With Well-Developed Infrastructure And Lifestyle Amenities', 'HIMALAYA VISHWA II - NOTHING BUT THE BEST!\r\n\r\nAfter successful completion and handing over of Himalaya Vishwa, at Wardha, we have now launched Himalaya Vishwa II. It is a residential plotting project by Himalaya Infraprojects Pvt Ltd, one of the most reputed builder groups in Central India. The project caters to the demands of all designs and needs.\r\nSurrounded by well developed locales, the project is:\r\nJust adjacent to Wardha-Nagpur Higway\r\nWardha City\'s premium bungalow plotting project\r\nFlexibility of selecting plot size as per individual requirement', NULL, NULL, NULL, '[]', 'Wardha', 'Plots', NULL, NULL, NULL, NULL, 'P50400053333', 'https://maharera.maharashtra.gov.in/', 20.7509000, 78.6106280, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"leaf\",\"custom_icon\":\"\",\"title\":\"Children,s Play Area\",\"description\":\"Open Space with children\'s play area, sit-out green gym\"},{\"icon\":\"dumbbell\",\"custom_icon\":\"\",\"title\":\"Green Gym\",\"description\":\"A refreshing green space designed to promote fitness, wellness, and an active lifestyle amidst nature.\"}]', '[{\"heading\":\"3D Isometric Floor Plan\",\"description\":\"\",\"bullets\":[],\"image\":\"\"}]', '[]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', 34, 1, 0, '2026-12-18 06:05:07', '2026-12-18 06:29:31'),
(35, 'Himalaya Vishwa', 'himalaya-vishwa', 'past', 'Wardha', NULL, 'A well-developed residential plotting project in Wardha, offering thoughtfully planned plots for your dream home and future investment.', 'A well-developed residential plotting project in Wardha, offering thoughtfully planned plots for your dream home and future investment.', NULL, NULL, NULL, '[]', 'Nagpur', 'Plots', NULL, NULL, NULL, NULL, NULL, 'https://maharera.maharashtra.gov.in/', 20.7480370, 78.6107150, '[{\"title\":\"Cross-Ventilated Design\",\"description\":\"Wide sit-out balconies and corner-open planning for abundant natural light and airflow.\"},{\"title\":\"RCC Structural Precision\",\"description\":\"Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.\"},{\"title\":\"Sustainable Utilities\",\"description\":\"Rainwater harvesting, solar-ready common systems, and landscaped green zones.\"}]', '[{\"icon\":\"shield\",\"custom_icon\":\"\",\"title\":\"24\\/7 Security & CCTV\",\"description\":\"Gated entry, video door phones, and round-the-clock CCTV surveillance.\"}]', '[{\"heading\":\"3D Isometric Floor Plan\",\"description\":\"\",\"bullets\":[],\"image\":\"\"}]', '[]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', 35, 1, 0, '2026-12-19 08:27:54', '2026-12-19 08:30:37');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', 'Full unrestricted access across all modules, admins, staff, and roles.', 1, '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(2, 'Admin', 'admin', 'Manages projects, media, blogs, careers, and client enquiries.', 1, '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(3, 'Staff', 'staff', 'Handles customer enquiries and career applications.', 0, '2026-12-08 09:21:03', '2026-12-08 09:21:03'),
(4, 'Content Editor', 'editor', 'Publishes and updates media clippings and blog articles.', 0, '2026-12-08 09:21:03', '2026-12-08 09:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `design_style` varchar(30) NOT NULL DEFAULT 'auto',
  `subtitle` varchar(120) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`id`, `name`, `design_style`, `subtitle`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Himalaya Signature', 'auto', '2026', 1, 1, NULL, '2026-12-14 14:30:00'),
(2, 'Himalaya Sunshine', 'auto', '2017', 2, 1, NULL, '2026-12-14 14:29:53'),
(3, 'Himalaya Empire', 'auto', '2012', 3, 1, NULL, '2026-12-14 14:30:26'),
(4, 'Himalaya Paradise', 'monogram', '2000', 4, 1, NULL, '2026-12-14 14:30:51'),
(5, 'Himalaya Prestige', 'auto', '2008', 5, 1, NULL, '2026-12-14 14:31:14'),
(6, 'Himalaya Galaxy 1', 'auto', '2010', 6, 1, NULL, '2026-12-14 14:32:28'),
(7, 'Himalaya Crown', 'auto', '2006', 7, 1, NULL, '2026-12-14 14:32:52'),
(8, 'Himalaya Galaxy 2', 'auto', '2011', 8, 1, NULL, '2026-12-14 14:33:39'),
(9, 'Himalaya Valley', 'auto', '2004', 9, 1, NULL, '2026-12-14 14:33:53'),
(10, 'Him Sagar', 'auto', '1992', 10, 1, NULL, '2026-12-14 14:34:06'),
(11, 'Manoshanti', 'auto', '1989', 11, 1, NULL, '2026-12-14 14:34:41'),
(12, 'Him Gauri', 'auto', '1988', 12, 1, NULL, '2026-12-14 14:35:07'),
(14, 'Him Shikhar', 'auto', '1991', 14, 1, NULL, '2026-12-14 14:35:41'),
(16, 'Himalaya Park 1', 'auto', '1996', 16, 1, NULL, '2026-12-14 14:36:21'),
(17, 'Himalaya Classic', 'auto', '1996', 17, 1, NULL, '2026-12-14 14:36:43'),
(18, 'Himalaya Park 2', 'auto', '1997', 18, 1, NULL, '2026-12-14 14:37:46'),
(19, 'Himalaya Enclave', 'auto', '1998', 19, 1, NULL, '2026-12-14 14:37:57'),
(20, 'Himalaya Meridian', 'auto', '1999', 20, 1, NULL, '2026-12-14 14:38:09'),
(21, 'Himalaya Annex', 'auto', '2011', 21, 1, NULL, '2026-12-14 14:38:24'),
(22, 'Himalaya Prestige', 'auto', '2008', 22, 1, NULL, '2026-12-14 14:38:55'),
(23, 'Him Pushpa', 'auto', '1993', 23, 1, NULL, '2026-12-14 14:39:34'),
(24, 'Niyogi Bhawan', 'auto', '1994', 24, 1, NULL, '2026-12-14 14:39:54'),
(25, 'Himalaya Mansion', 'auto', '1995', 25, 1, NULL, '2026-12-14 14:40:32'),
(26, 'Him Ganga', 'auto', '1994', 26, 1, NULL, '2026-12-14 14:40:47'),
(27, 'Him Varsha 1', 'auto', '1992', 27, 1, NULL, '2026-12-14 14:41:04'),
(28, 'Him Varsha 2', 'auto', '1993', 28, 1, NULL, '2026-12-14 14:41:13'),
(29, 'Him Sai', 'auto', '1989', 29, 1, NULL, '2026-12-14 14:41:27'),
(30, 'Kishor Commercial Complex', 'auto', '1991', 30, 1, NULL, '2026-12-14 14:41:34'),
(31, 'Himalaya Empire', 'auto', '2012', 31, 1, NULL, '2026-12-14 14:41:44');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Himalaya Infraprojects', NULL, NULL),
(2, 'site_legal_name', 'Himalaya Infraprojects (India) Pvt. Ltd.', NULL, NULL),
(3, 'site_tagline', 'Shaping Nagpur\'s Skyline Since 1987', NULL, NULL),
(4, 'logo_path', 'uploads/media/1797924752-xtqq-use-white-color-full-1.webp', NULL, '2026-12-22 12:37:48'),
(5, 'footer_logo_path', '', NULL, '2026-12-11 04:57:04'),
(6, 'favicon_path', '', NULL, '2026-12-11 04:57:04'),
(7, 'footer_watermark', 'himalaya', NULL, '2026-12-11 04:57:04'),
(8, 'phone', '+91 9822100783', NULL, '2026-12-18 10:06:28'),
(9, 'whatsapp_number', '919822100783', NULL, '2026-12-18 10:06:28'),
(10, 'email', 'info@himalayainfra.com', NULL, '2026-12-11 05:38:16'),
(11, 'office_hours', 'Mon – Sun: 10:00 AM – 7:00 PM', NULL, NULL),
(12, 'office_city', 'Nagpur, Maharashtra, India', NULL, NULL),
(13, 'office_address', '189, Cement Road, Dharampeth Extension, Shivaji Nagar, Nagpur – 440010', NULL, NULL),
(14, 'office_map_url', 'https://share.google/M8FqekXCwkyqa8mJa', NULL, NULL),
(15, 'office_map_embed_url', 'https://maps.google.com/maps?q=Himalaya+Infraprojects,+189+Cement+Road,+Shivaji+Nagar,+Nagpur&t=&z=17&ie=UTF8&iwloc=&output=embed', NULL, NULL),
(16, 'office_locations', '[]', NULL, NULL),
(17, 'social_linkedin', '', '2026-12-11 04:43:56', '2026-12-11 04:57:04'),
(18, 'social_instagram', '', '2026-12-11 04:43:56', '2026-12-11 04:57:04'),
(19, 'social_youtube', '', '2026-12-11 04:43:56', '2026-12-11 04:57:04'),
(20, 'social_facebook', '', '2026-12-11 04:43:56', '2026-12-11 04:57:04'),
(37, 'home_counters', '[{\"value\":\"39\",\"suffix\":\"+\",\"title\":\"Years experience\",\"desc\":\"Shaping Nagpur\'s skyline with engineering trust since 1987\"},{\"value\":\"30\",\"suffix\":\"+\",\"title\":\"Projects completed\",\"desc\":\"Residential enclaves, bungalows, and commercial landmarks\"},{\"value\":\"2\",\"suffix\":\"M+\",\"title\":\"Sq. Ft. Developed\",\"desc\":\"Building with precision and purpose.\"},{\"value\":\"1500\",\"suffix\":\"+\",\"title\":\"Client satisfaction\",\"desc\":\"Happy families living in Himalaya homes\"}]', NULL, '2026-12-19 08:04:43'),
(54, 'seo_home_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(55, 'seo_home_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(56, 'seo_home_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(57, 'seo_home_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(58, 'seo_home_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(59, 'seo_home_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(60, 'seo_home_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(61, 'seo_home_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(62, 'seo_about_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(63, 'seo_about_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(64, 'seo_about_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(65, 'seo_about_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(66, 'seo_about_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(67, 'seo_about_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(68, 'seo_about_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(69, 'seo_about_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(70, 'seo_projects_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(71, 'seo_projects_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(72, 'seo_projects_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(73, 'seo_projects_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(74, 'seo_projects_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(75, 'seo_projects_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(76, 'seo_projects_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(77, 'seo_projects_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(78, 'seo_media_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(79, 'seo_media_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(80, 'seo_media_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(81, 'seo_media_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(82, 'seo_media_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(83, 'seo_media_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(84, 'seo_media_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(85, 'seo_media_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(86, 'seo_career_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(87, 'seo_career_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(88, 'seo_career_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(89, 'seo_career_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(90, 'seo_career_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(91, 'seo_career_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(92, 'seo_career_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(93, 'seo_career_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(94, 'seo_blogs_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(95, 'seo_blogs_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(96, 'seo_blogs_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(97, 'seo_blogs_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(98, 'seo_blogs_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(99, 'seo_blogs_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(100, 'seo_blogs_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(101, 'seo_blogs_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(102, 'seo_contact_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(103, 'seo_contact_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(104, 'seo_contact_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(105, 'seo_contact_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(106, 'seo_contact_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(107, 'seo_contact_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(108, 'seo_contact_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(109, 'seo_contact_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(110, 'seo_directors_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(111, 'seo_directors_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(112, 'seo_directors_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(113, 'seo_directors_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(114, 'seo_directors_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(115, 'seo_directors_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(116, 'seo_directors_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(117, 'seo_directors_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(118, 'seo_nri-corner_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(119, 'seo_nri-corner_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(120, 'seo_nri-corner_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(121, 'seo_nri-corner_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(122, 'seo_nri-corner_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(123, 'seo_nri-corner_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(124, 'seo_nri-corner_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(125, 'seo_nri-corner_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(126, 'seo_faqs_meta_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(127, 'seo_faqs_meta_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(128, 'seo_faqs_meta_keywords', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(129, 'seo_faqs_canonical_url', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(130, 'seo_faqs_robots', 'index, follow', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(131, 'seo_faqs_og_title', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(132, 'seo_faqs_og_description', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(133, 'seo_faqs_og_image', '', '2026-12-11 07:29:01', '2026-12-11 07:29:01'),
(134, 'nri_corner_content', '{\"pillars\":[{\"number\":\"01\",\"title\":\"MahaRERA Verified\",\"description\":\"QR-coded disclosures & clear titles.\"},{\"number\":\"02\",\"title\":\"Nagpur Growth\",\"description\":\"Samruddhi, Metro & MIHAN momentum.\"},{\"number\":\"03\",\"title\":\"Virtual Walkthroughs\",\"description\":\"Live 1-on-1 video tours from abroad.\"},{\"number\":\"04\",\"title\":\"PoA & NRE Support\",\"description\":\"Seamless remote registration & banking.\"}],\"guide_tag\":\"NRI INVESTMENT GUIDE\",\"guide_title\":\"Everything You Need to Know\",\"guide_tabs\":[{\"key\":\"fema\",\"label\":\"Eligibility & FEMA\",\"rows\":[{\"key\":\"Who Can Invest\",\"text\":\"Non-Resident Indians (NRIs), Overseas Citizens of India (OCIs), and Persons of Indian Origin (PIOs) enjoy general permission under FEMA without prior RBI approval.\"},{\"key\":\"Permitted Assets\",\"text\":\"Residential apartments, villas, twin bungalows, and Grade-A commercial offices or retail spaces. (Agricultural land, plantation property, and farmhouses are excluded.)\"},{\"key\":\"Funding Channels\",\"text\":\"All payments must be routed via normal banking channels through NRE, NRO, or FCNR(B) accounts, or inward remittance from abroad.\"},{\"key\":\"Joint Ownership\",\"text\":\"Properties may be held individually or jointly with another NRI\\/OCI, or with a resident Indian relative on a “former or survivor” basis.\"}]},{\"key\":\"docs\",\"label\":\"Documents & PoA\",\"rows\":[{\"key\":\"Identity Proof\",\"text\":\"Valid Indian Passport (for NRIs) or OCI \\/ PIO Card along with foreign passport (for OCIs).\"},{\"key\":\"Tax & Address\",\"text\":\"Indian PAN Card (mandatory for property registration and TDS filings) and verified overseas residential address proof.\"},{\"key\":\"Banking Records\",\"text\":\"Cancelled cheque or recent statement from your NRE \\/ NRO bank account used for booking and milestone payments.\"},{\"key\":\"Power of Attorney\",\"text\":\"If executing registration remotely, a specific PoA attested by the Indian Consulate\\/Embassy and adjudicated in Nagpur lets a trusted representative sign on your behalf.\"}]},{\"key\":\"tax\",\"label\":\"Loans & Repatriation\",\"rows\":[{\"key\":\"Home Loans\",\"text\":\"Up to 80% financing available from RBI-approved Indian banks and housing finance institutions, repayable via NRE\\/NRO accounts or rental income.\"},{\"key\":\"Rental Income\",\"text\":\"Rental proceeds from Nagpur residential or commercial properties can be credited to your NRO account and repatriated after applicable taxes.\"},{\"key\":\"Sale Repatriation\",\"text\":\"Sale proceeds of up to two residential properties (purchased via NRE\\/FCNR funds) are freely repatriable up to the original foreign-exchange amount remitted; NRO balances allow up to USD 1 million per financial year.\"},{\"key\":\"TDS & Tax Relief\",\"text\":\"Standard Stamp Duty & Registration apply, and Double Taxation Avoidance Agreements (DTAA) help avoid double taxation in your country of residence.\"}]}],\"steps_tag\":\"REMOTE PROCESS\",\"steps_title\":\"How NRIs Book With Us\",\"steps_lead\":\"A transparent four-step journey designed so you can evaluate, reserve, and register your property without leaving your city.\",\"steps\":[{\"badge\":\"STEP 01\",\"title\":\"Live Video Consultation\",\"description\":\"Review floor plans, orientation, pricing sheets, and a live site walkthrough with our Nagpur advisory desk.\"},{\"badge\":\"STEP 02\",\"title\":\"Unit Reservation\",\"description\":\"Lock in your preferred unit via NRE\\/NRO transfer and receive digital MahaRERA allotment documentation.\"},{\"badge\":\"STEP 03\",\"title\":\"PoA & Bank Sanction\",\"description\":\"Coordinate Power of Attorney attestation at your local Indian Consulate and home loan sanction if required.\"},{\"badge\":\"STEP 04\",\"title\":\"Registration & Handover\",\"description\":\"Receive milestone photo\\/video updates through completion, followed by seamless registration and key handover.\"}],\"faqs_tag\":\"NRI FAQS\",\"faqs_title\":\"Frequently Asked Questions\",\"faqs_lead\":\"Quick answers on FEMA regulations, taxation, Power of Attorney, and remote property management.\",\"faqs\":[{\"question\":\"Can NRIs and OCIs buy both residential and commercial properties in Nagpur?\",\"answer\":\"Yes. Under FEMA general permission, NRIs and OCIs can freely purchase residential apartments, twin bungalows, villas, and commercial offices or retail spaces in India without prior RBI approval. Only agricultural land, plantation property, and farmhouses are restricted.\"},{\"question\":\"How can I complete property registration without travelling to India?\",\"answer\":\"You can execute a specific Power of Attorney (PoA) in favour of a trusted family member or representative in Nagpur. The PoA is notarized and attested at the Indian Embassy or Consulate in your country of residence, then adjudicated in Nagpur for sub-registrar execution.\"},{\"question\":\"What is the home loan eligibility and tenure for NRI buyers?\",\"answer\":\"Leading Indian banks and housing finance companies offer NRIs up to 75%–80% of the property value with tenures typically ranging up to 15–20 years, subject to overseas income proof, employment contract, and NRE\\/NRO account statements.\"},{\"question\":\"Are rental income and sale proceeds repatriable abroad?\",\"answer\":\"Yes. Rental income credited to your NRO account is repatriable after paying applicable Indian taxes. Sale proceeds of up to two residential properties funded via NRE\\/FCNR remittances are freely repatriable up to the original foreign exchange remitted, and NRO balances allow up to USD 1 million per financial year.\"},{\"question\":\"What TDS rules apply when buying property in India?\",\"answer\":\"When purchasing from a resident developer like Himalaya Infraprojects on properties valued at ₹50 lakhs or above, standard 1% TDS under Section 194-IA applies on each installment. We guide you through challan filing and Form 16B issuance.\"},{\"question\":\"How does Himalaya Infra keep NRI buyers updated during construction?\",\"answer\":\"Our dedicated Nagpur relationship desk shares periodic site photographs, MahaRERA-aligned stage updates, and live WhatsApp\\/Zoom video walkthroughs so you always have complete visibility into your investment.\"}],\"cta_tag\":\"NRI ADVISORY DESK\",\"cta_title\":\"Ready for a Live Virtual Walkthrough?\",\"cta_wa_text\":\"WhatsApp NRI Desk\",\"cta_wa_message\":\"Hello Himalaya Infraprojects, I am an NRI investor and would like to schedule a virtual consultation.\",\"cta_secondary_text\":\"Explore Projects\",\"contacts\":[{\"role\":\"NRI Advisory Lead\",\"name\":\"Rajesh Deshmukh\",\"phone\":\"+91 98230 00001\"},{\"role\":\"Senior Sales Advisor\",\"name\":\"Priya Kulkarni\",\"phone\":\"+91 98230 00002\"},{\"role\":\"Legal & PoA Coordinator\",\"name\":\"Amit Joshi\",\"phone\":\"+91 98230 00003\"}]}', NULL, NULL),
(135, 'about_page_content', '{\"overview_image\":\"assets\\/project-empire.jpg\",\"overview_badge_year\":\"1987\",\"overview_badge_caption\":\"Year Founded · Nagpur, Maharashtra\",\"overview_tag\":\"COMPANY PROFILE\",\"overview_title\":\"A Legacy Built on Quality, Integrity & Sustainability\",\"overview_body\":\"Himalaya Infraprojects Pvt. Ltd. is one of the leading real estate developers in Central India. For nearly four decades, we persist with our responsibility to excellence by striving for quality in every project. The high quality and luxurious residential projects make us one of the most trusted brands of Nagpur. We preserve the foundation of quality, integrity and sustainability, which has made the business an ever-expanding success for our organization. Embracing a dedicated commitment to quality and customer service, we create valuable assets for our customers.\\n\\nOur people are essential to our success. Leveraging the creativity, entrepreneurship and innovation, we collaborate across disciplines to consistently create real estate landmarks of enduring value around our city. We pride ourselves on being accomplished and knowledgeable in all aspects of civil work and this has established us as major players in this industry.\",\"overview_quote\":\"Our vision is to build beautiful and sustainable cities, thereby improving the quality of public life.\",\"overview_metrics\":[{\"value\":\"37+\",\"label\":\"Years of Experience\"},{\"value\":\"30+\",\"label\":\"Delivered Landmarks\"},{\"value\":\"3,500+\",\"label\":\"Happy Families\"}],\"vision_pill\":\"PURPOSE & VALUES\",\"vision_title\":\"Our Vision, Mission & Core Values\",\"vision_lead\":\"Guided by Prestige-grade corporate governance and Himalaya Infra\'s lifelong commitment to quality, integrity, and sustainability.\",\"vision_bg_image\":\"assets\\/bg-colony-elevation.png\",\"vision_pillars\":[{\"number\":\"01\",\"title\":\"Our Vision\",\"description\":\"To set the benchmark for sustainable residential and commercial real estate across Central India through timeless design and engineering excellence.\"},{\"number\":\"02\",\"title\":\"Our Mission\",\"description\":\"To craft thoughtfully ventilated homes and Grade-A workspaces delivered on schedule with complete RERA transparency and customer-first care.\"},{\"number\":\"03\",\"title\":\"Core Values\",\"description\":\"Quality in every structural detail, Integrity in every commitment, and Sustainability aligned with CII-IGBC green standards.\"}],\"milestones_tag\":\"JOURNEY OF EXCELLENCE\",\"milestones_title\":\"Milestones by Decade\",\"milestones\":[{\"decade\":\"1980s\",\"year\":\"1987\",\"title\":\"Himalaya Infra Founded in Nagpur\",\"description\":\"Civil engineer Sunil Duddalwar establishes the group with a focus on structural integrity and customer trust.\"},{\"decade\":\"1990s\",\"year\":\"1992\",\"title\":\"Himalaya Apartments\",\"description\":\"Delivered one of Nagpur\'s foundational multi-unit residential communities on schedule.\"},{\"decade\":\"1990s\",\"year\":\"1998\",\"title\":\"Him Sai & Manoshanti\",\"description\":\"Completed twin heritage residential landmarks known for enduring construction quality.\"},{\"decade\":\"2000s\",\"year\":\"2004\",\"title\":\"Him Gauri\",\"description\":\"Completed classic urban residences in West Nagpur, strengthening multi-generational homeowner trust.\"},{\"decade\":\"2000s\",\"year\":\"2008\",\"title\":\"CREDAI & Quality Systems\",\"description\":\"Expanded engineering governance and regional industry leadership across Vidarbha.\"},{\"decade\":\"2010s\",\"year\":\"2010\",\"title\":\"Himalaya Himsagar\",\"description\":\"Delivered modern urban apartments in Central Nagpur with spacious ventilated layouts.\"},{\"decade\":\"2010s\",\"year\":\"2015\",\"title\":\"Himalaya Paradise\",\"description\":\"Completed a landmark residential enclave in South-West Nagpur with community amenities.\"},{\"decade\":\"2020s\",\"year\":\"2021\",\"title\":\"Himalaya Empire\",\"description\":\"Delivered luxury 2 & 3 BHK residences in Narendra Nagar, Nagpur.\"},{\"decade\":\"2020s\",\"year\":\"2023\",\"title\":\"Himalaya Capital\",\"description\":\"Launched a Grade-A commercial office and retail destination in Central Nagpur.\"},{\"decade\":\"2020s\",\"year\":\"2024\",\"title\":\"Himalaya Sunshine\",\"description\":\"Introduced an expansive integrated enclave of twin bungalows, row houses, and 2\\/3 BHK homes in Dabha.\"},{\"decade\":\"2020s\",\"year\":\"2025\",\"title\":\"Himalaya Signature\",\"description\":\"Unveiled flagship luxury residences featuring spacious Flat No. 101–601 layouts and CII-IGBC green design.\"}],\"directors_tag\":\"BOARD OF DIRECTORS\",\"directors_title\":\"Leadership & Stewardship\",\"directors_lead\":\"Civil engineering leadership combining decades of local trust with global structural expertise.\",\"promoter_tag\":\"PROMOTER\'S PROFILE\",\"promoter_title\":\"Leadership Driving Central India\'s Growth\",\"promoter_lead\":\"Civil engineering vision, CREDAI & CII-IGBC stewardship, and multi-generational excellence.\",\"promoter_body\":\"Driven by the enormous experience of group chairman and CEO Mr. Sunil Duddalwar, Himalaya Group has been leading its growth since past four decades and delivering successful projects across Nagpur. Under his invaluable guidance, the Company has initiated in becoming one of the greatest rising entities in the realty sector.\\n\\nMr. Sunil Duddalwar graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms and 5 years of tenure as President is the longest for anyone serving as the President of the top local body of real estate developers in the city till this date. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter. He takes an active part in shaping the future growth of Nagpur. Out of Nagpur\'s population of 3 million, his name was featured in the coveted list of 50 people chosen as ‘Icons of Nagpur’ in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.\\n\\nMr. Sunil at the rudder and his young son Kunal Duddalwar joining the Group as a Group Director, the company grew by leaps and bounds over the next few years. Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City.\",\"promoter_credentials_label\":\"KEY CREDENTIALS\",\"promoter_credentials\":[{\"badge\":\"1986\",\"text\":\"B.E. Civil Engineering, University of Mysore\"},{\"badge\":\"2007–2012\",\"text\":\"Longest-serving President, CREDAI Nagpur (2 terms)\"},{\"badge\":\"CII-IGBC\",\"text\":\"Founding Co-Chairman, Vidarbha Chapter\"},{\"badge\":\"2013\",\"text\":\"Featured among 50 ‘Icons of Nagpur’\"},{\"badge\":\"Director\",\"text\":\"Kunal Duddalwar — B.Tech (VNIT Nagpur) • M.S. Civil (Columbia University, NYC)\"}],\"tete_pill\":\"TETE-A-TETE\",\"tete_title\":\"In Conversation with Sunil Duddalwar\",\"tete_lead\":\"Reflections on beginning the journey, overcoming industry challenges, and building sustainable cities.\",\"tete_image\":\"assets\\/about-tete-architecture.jpg\",\"tete_quote_tag\":\"SUCCESS MANTRA\",\"tete_quote\":\"Live in the present moment.\",\"tete_quote_author\":\"Mr. Sunil Duddalwar — Group Chairman & CEO\",\"tete_qa\":[{\"number\":\"01\",\"question\":\"You have carved out a niche for yourself in real estate world. How did the journey begin?\",\"answer\":\"I graduated as a civil engineer from University of Mysore, India in 1986. During my extensive travelling with my parents, I came across skyscrapers and beautiful constructions all over the world. As a child, I had a dream to construct such beautiful and luxurious homes in Nagpur. With this great vision, founded Himalaya Infra project in 1988 and successfully completed our first project “Diamond Ring” in Ravi Nagar, Nagpur. We have been leading the growth of the company since past four decades.\"},{\"number\":\"02\",\"question\":\"What are the challenges you have had to face in meeting your goals?\",\"answer\":\"At the time I started working in construction field, the challenges I faced during my journey were mainly shortage of qualified workers, generational differences, technology adoption, environmental sustainability and project complexity. As the concept was new, there was no system and no perfect guidelines. Many things, we had to invent and learn by ourselves.\"},{\"number\":\"03\",\"question\":\"What prospects do you see for yourself in the near future as an entrepreneur?\",\"answer\":\"Construction Industry is one of the growing industries of today that has a great impact on the economy of our nation. The scope of Construction Industry is too broad in the future. My vision is to build beautiful and sustainable cities, thereby improving the quality of public life. At the end of the day, it is great satisfaction for me when I am medium to fulfill the dreams of people to build their homes.\"},{\"number\":\"04\",\"question\":\"What, according to you, has been your mantra for success?\",\"answer\":\"“Live in the present moment” is my mantra. This is always at the top of my list of essential entrepreneurial qualities. Passion and hard work are at the core of many entrepreneurs. We all need those things. But it is very necessary to keep cool during day-to-day events. Abrupt reactions and decisions don\'t do you or your company any good. To prevent them, I try to plan proactively, calmly and keep the big picture in mind.\"},{\"number\":\"05\",\"question\":\"What role do you see of your sector\\/industry in nation-building? How do you see yourself contributing to the cause?\",\"answer\":\"Construction is an important sector that contributes greatly in the economic growth of a nation. The Construction Industry is an investment-led sector where government shows high interest. Government contracts with Construction Industry to develop infrastructure related to health, transport as well as education sector. For prosperity of any nation, Construction Industry is quintessential.\\n\\nHimalaya Infra Project is contributing to this cause by constructing and developing the beautiful, luxurious and comfortable residential projects, apartments, bungalows, row houses and offices.\"},{\"number\":\"06\",\"question\":\"What are your pursuits (apart from your work interests) that help you to unwind?\",\"answer\":\"Spending time with family is the great way to unwind myself. I also spend time with nature, listen to silent music and do meditation.\"}],\"showcase_tag\":\"SHOWCASE PROJECTS\",\"showcase_title\":\"Himalaya Infra Landmarks\",\"showcase_subtitle\":\"Twin Bungalows, Row Houses, Apartments & Commercial Spaces\",\"showcase_description\":\"Surely it is a dream to have our own house and Himalaya Infraprojects promises you the life you have been dreaming for. You are going to spend entire life in your Home and thus while choosing it, make such a decision that pleases you for lifetime and lets you feel proud of yourself.\",\"showcase_cta_text\":\"Explore Our Projects\",\"showcase_image\":\"assets\\/hero-architecture.jpg\",\"accreditations\":[{\"tag\":\"INDUSTRY BODY\",\"title\":\"CREDAI Nagpur\",\"description\":\"Active leadership and adherence to ethical real-estate development practices across Vidarbha.\"},{\"tag\":\"SUSTAINABILITY\",\"title\":\"CII-IGBC Vidarbha\",\"description\":\"Championing green building architecture, solar readiness, and water conservation.\"},{\"tag\":\"REGULATORY\",\"title\":\"MahaRERA Compliant\",\"description\":\"Full statutory transparency, clear titles, and milestone-driven project accountability.\"},{\"tag\":\"ENGINEERING\",\"title\":\"Structural Rigor\",\"description\":\"Seismic-resilient RCC design and multi-stage quality audits on every site.\"}]}', NULL, '2026-12-19 09:43:19'),
(136, 'tracking_enabled', '1', NULL, NULL),
(137, 'gtm_enabled', '1', NULL, NULL),
(138, 'gtm_container_id', '', NULL, NULL),
(139, 'ga4_enabled', '1', NULL, NULL),
(140, 'ga4_measurement_id', '', NULL, NULL),
(141, 'google_ads_enabled', '1', NULL, NULL),
(142, 'google_ads_id', '', NULL, NULL),
(143, 'meta_pixel_enabled', '1', NULL, NULL),
(144, 'meta_pixel_id', '', NULL, NULL),
(145, 'clarity_enabled', '1', NULL, NULL),
(146, 'clarity_project_id', '', NULL, NULL),
(147, 'google_verify_enabled', '1', NULL, NULL),
(148, 'google_site_verification', '', NULL, NULL),
(149, 'bing_verify_enabled', '1', NULL, NULL),
(150, 'bing_site_verification', '', NULL, NULL),
(151, 'meta_verify_enabled', '1', NULL, NULL),
(152, 'meta_domain_verification', '', NULL, NULL),
(153, 'custom_head_enabled', '1', NULL, NULL),
(154, 'custom_head_scripts', '', NULL, NULL),
(155, 'custom_body_start_enabled', '1', NULL, NULL),
(156, 'custom_body_start_scripts', '', NULL, NULL),
(157, 'custom_body_end_enabled', '1', NULL, NULL),
(158, 'custom_body_end_scripts', '', NULL, NULL),
(159, 'sitemap_include_static', '1', NULL, NULL),
(160, 'sitemap_include_projects', '1', NULL, NULL),
(161, 'sitemap_include_blogs', '1', NULL, NULL),
(162, 'sitemap_include_categories', '1', NULL, NULL),
(163, 'sitemap_include_policies', '1', NULL, NULL),
(164, 'sitemap_default_changefreq', 'weekly', NULL, NULL),
(165, 'sitemap_custom_urls', '', NULL, NULL),
(166, 'sitemap_last_generated_at', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `author_initials` varchar(8) DEFAULT NULL,
  `role_project` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `author_name`, `author_initials`, `role_project`, `quote`, `rating`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh & Sneha Deshmukh', 'RD', 'Homeowners · Himalaya Empire', 'The construction quality and ventilation at Himalaya Empire exceeded our expectations. Transparent paperwork and timely possession made our home-buying experience effortless.', 5, 1, 1, NULL, NULL),
(2, 'Dr. Amit Kulkarni', 'AK', 'Villa Owner · Himalaya Sunshine', 'Living in a twin bungalow at Himalaya Sunshine gives our family peaceful green surroundings with modern amenities and direct connectivity to Nagpur.', 5, 2, 1, NULL, NULL),
(3, 'Manish Patwardhan', 'MP', 'Commercial Investor · Himalaya Capital', 'Himalaya Capital gave our firm a prestigious central Nagpur address. Their structural engineering and post-handover support truly stand apart.', 5, 3, 1, NULL, NULL),
(4, 'Nitin & Priya Joshi', 'NJ', 'Residents · Himalaya Paradise', 'We have been living in Himalaya Paradise for nearly a decade—the build quality, rainwater systems, and community upkeep still feel brand new.', 5, 4, 1, NULL, NULL),
(5, 'Vikram Gadkari', 'VG', 'Homeowner · Himalaya Signature', 'As an NRI buyer, I valued Himalaya Infra\'s clear communication and RERA-compliant updates throughout the entire construction of our Nagpur residence.', 5, 5, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `admin_permission`
--
ALTER TABLE `admin_permission`
  ADD PRIMARY KEY (`admin_id`,`permission_id`),
  ADD KEY `admin_permission_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_blog_category_id_foreign` (`blog_category_id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_categories_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `directors_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_applications_job_posting_id_foreign` (`job_posting_id`);

--
-- Indexes for table `job_postings`
--
ALTER TABLE `job_postings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_postings_slug_unique` (`slug`);

--
-- Indexes for table `media_items`
--
ALTER TABLE `media_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_headers`
--
ALTER TABLE `page_headers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_headers_page_key_unique` (`page_key`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`),
  ADD KEY `permissions_module_index` (`module`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `policy_pages`
--
ALTER TABLE `policy_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `policy_pages_slug_unique` (`slug`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `projects_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `directors`
--
ALTER TABLE `directors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_postings`
--
ALTER TABLE `job_postings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `media_items`
--
ALTER TABLE `media_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=340;

--
-- AUTO_INCREMENT for table `page_headers`
--
ALTER TABLE `page_headers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `policy_pages`
--
ALTER TABLE `policy_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `schemes`
--
ALTER TABLE `schemes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_permission`
--
ALTER TABLE `admin_permission`
  ADD CONSTRAINT `admin_permission_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admin_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_job_posting_id_foreign` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

-- --------------------------------------------------------

CREATE TABLE `nri_corner_configs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `guide_tag` varchar(255) DEFAULT NULL,
  `guide_title` varchar(255) DEFAULT NULL,
  `steps_tag` varchar(255) DEFAULT NULL,
  `steps_title` varchar(255) DEFAULT NULL,
  `steps_lead` text DEFAULT NULL,
  `faqs_tag` varchar(255) DEFAULT NULL,
  `faqs_title` varchar(255) DEFAULT NULL,
  `faqs_lead` text DEFAULT NULL,
  `cta_tag` varchar(255) DEFAULT NULL,
  `cta_title` varchar(255) DEFAULT NULL,
  `cta_wa_text` varchar(255) DEFAULT NULL,
  `cta_wa_message` text DEFAULT NULL,
  `cta_secondary_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_corner_configs` (`id`, `guide_tag`, `guide_title`, `steps_tag`, `steps_title`, `steps_lead`, `faqs_tag`, `faqs_title`, `faqs_lead`, `cta_tag`, `cta_title`, `cta_wa_text`, `cta_wa_message`, `cta_secondary_text`, `created_at`, `updated_at`) VALUES
(1, 'NRI INVESTMENT GUIDE', 'Everything You Need to Know', 'REMOTE PROCESS', 'How NRIs Book With Us', 'A transparent four-step journey designed so you can evaluate, reserve, and register your property without leaving your city.', 'NRI FAQS', 'Frequently Asked Questions', 'Quick answers on FEMA regulations, taxation, Power of Attorney, and remote property management.', 'NRI ADVISORY DESK', 'Ready for a Live Virtual Walkthrough?', 'WhatsApp NRI Desk', 'Hello Himalaya Infraprojects, I am an NRI investor and would like to schedule a virtual consultation.', 'Explore Projects', NULL, NULL);

CREATE TABLE `nri_pillars` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` varchar(40) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_pillars` (`id`, `number`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '01', 'MahaRERA Verified', 'QR-coded disclosures & clear titles.', 1, 1, NULL, NULL),
(2, '02', 'Nagpur Growth', 'Samruddhi, Metro & MIHAN momentum.', 2, 1, NULL, NULL),
(3, '03', 'Virtual Walkthroughs', 'Live 1-on-1 video tours from abroad.', 3, 1, NULL, NULL),
(4, '04', 'PoA & NRE Support', 'Seamless remote registration & banking.', 4, 1, NULL, NULL);

CREATE TABLE `nri_guide_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tab_key` varchar(60) NOT NULL,
  `tab_label` varchar(255) NOT NULL,
  `topic_key` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_guide_items` (`id`, `tab_key`, `tab_label`, `topic_key`, `content`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'fema', 'Eligibility & FEMA', 'Who Can Invest', 'Non-Resident Indians (NRIs), Overseas Citizens of India (OCIs), and Persons of Indian Origin (PIOs) enjoy general permission under FEMA without prior RBI approval.', 1, 1, NULL, NULL),
(2, 'fema', 'Eligibility & FEMA', 'Permitted Assets', 'Residential apartments, villas, twin bungalows, and Grade-A commercial offices or retail spaces. (Agricultural land, plantation property, and farmhouses are excluded.)', 2, 1, NULL, NULL),
(3, 'fema', 'Eligibility & FEMA', 'Funding Channels', 'All payments must be routed via normal banking channels through NRE, NRO, or FCNR(B) accounts, or inward remittance from abroad.', 3, 1, NULL, NULL),
(4, 'fema', 'Eligibility & FEMA', 'Joint Ownership', 'Properties may be held individually or jointly with another NRI/OCI, or with a resident Indian relative on a “former or survivor” basis.', 4, 1, NULL, NULL),
(5, 'docs', 'Documents & PoA', 'Identity Proof', 'Valid Indian Passport (for NRIs) or OCI / PIO Card along with foreign passport (for OCIs).', 5, 1, NULL, NULL),
(6, 'docs', 'Documents & PoA', 'Tax & Address', 'Indian PAN Card (mandatory for property registration and TDS filings) and verified overseas residential address proof.', 6, 1, NULL, NULL),
(7, 'docs', 'Documents & PoA', 'Banking Records', 'Cancelled cheque or recent statement from your NRE / NRO bank account used for booking and milestone payments.', 7, 1, NULL, NULL),
(8, 'docs', 'Documents & PoA', 'Power of Attorney', 'If executing registration remotely, a specific PoA attested by the Indian Consulate/Embassy and adjudicated in Nagpur lets a trusted representative sign on your behalf.', 8, 1, NULL, NULL),
(9, 'tax', 'Loans & Repatriation', 'Home Loans', 'Up to 80% financing available from RBI-approved Indian banks and housing finance institutions, repayable via NRE/NRO accounts or rental income.', 9, 1, NULL, NULL),
(10, 'tax', 'Loans & Repatriation', 'Rental Income', 'Rental proceeds from Nagpur residential or commercial properties can be credited to your NRO account and repatriated after applicable taxes.', 10, 1, NULL, NULL),
(11, 'tax', 'Loans & Repatriation', 'Sale Repatriation', 'Sale proceeds of up to two residential properties (purchased via NRE/FCNR funds) are freely repatriable up to the original foreign-exchange amount remitted; NRO balances allow up to USD 1 million per financial year.', 11, 1, NULL, NULL),
(12, 'tax', 'Loans & Repatriation', 'TDS & Tax Relief', 'Standard Stamp Duty & Registration apply, and Double Taxation Avoidance Agreements (DTAA) help avoid double taxation in your country of residence.', 12, 1, NULL, NULL);

CREATE TABLE `nri_steps` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `badge` varchar(60) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_steps` (`id`, `badge`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'STEP 01', 'Live Video Consultation', 'Review floor plans, orientation, pricing sheets, and a live site walkthrough with our Nagpur advisory desk.', 1, 1, NULL, NULL),
(2, 'STEP 02', 'Unit Reservation', 'Lock in your preferred unit via NRE/NRO transfer and receive digital MahaRERA allotment documentation.', 2, 1, NULL, NULL),
(3, 'STEP 03', 'PoA & Bank Sanction', 'Coordinate Power of Attorney attestation at your local Indian Consulate and home loan sanction if required.', 3, 1, NULL, NULL),
(4, 'STEP 04', 'Registration & Handover', 'Receive milestone photo/video updates through completion, followed by seamless registration and key handover.', 4, 1, NULL, NULL);

CREATE TABLE `nri_faqs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Can NRIs and OCIs buy both residential and commercial properties in Nagpur?', 'Yes. Under FEMA general permission, NRIs and OCIs can freely purchase residential apartments, twin bungalows, villas, and commercial offices or retail spaces in India without prior RBI approval. Only agricultural land, plantation property, and farmhouses are restricted.', 1, 1, NULL, NULL),
(2, 'How can I complete property registration without travelling to India?', 'You can execute a specific Power of Attorney (PoA) in favour of a trusted family member or representative in Nagpur. The PoA is notarized and attested at the Indian Embassy or Consulate in your country of residence, then adjudicated in Nagpur for sub-registrar execution.', 2, 1, NULL, NULL),
(3, 'What is the home loan eligibility and tenure for NRI buyers?', 'Leading Indian banks and housing finance companies offer NRIs up to 75%–80% of the property value with tenures typically ranging up to 15–20 years, subject to overseas income proof, employment contract, and NRE/NRO account statements.', 3, 1, NULL, NULL),
(4, 'Are rental income and sale proceeds repatriable abroad?', 'Yes. Rental income credited to your NRO account is repatriable after paying applicable Indian taxes. Sale proceeds of up to two residential properties funded via NRE/FCNR remittances are freely repatriable up to the original foreign exchange remitted, and NRO balances allow up to USD 1 million per financial year.', 4, 1, NULL, NULL),
(5, 'What TDS rules apply when buying property in India?', 'When purchasing from a resident developer like Himalaya Infraprojects on properties valued at ₹50 lakhs or above, standard 1% TDS under Section 194-IA applies on each installment. We guide you through challan filing and Form 16B issuance.', 5, 1, NULL, NULL),
(6, 'How does Himalaya Infra keep NRI buyers updated during construction?', 'Our dedicated Nagpur relationship desk shares periodic site photographs, MahaRERA-aligned stage updates, and live WhatsApp/Zoom video walkthroughs so you always have complete visibility into your investment.', 6, 1, NULL, NULL);

CREATE TABLE `nri_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(60) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `nri_contacts` (`id`, `role`, `name`, `phone`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'NRI Advisory Lead', 'Rajesh Deshmukh', '+91 98230 00001', 1, 1, NULL, NULL),
(2, 'Senior Sales Advisor', 'Priya Kulkarni', '+91 98230 00002', 2, 1, NULL, NULL),
(3, 'Legal & PoA Coordinator', 'Amit Joshi', '+91 98230 00003', 3, 1, NULL, NULL);

CREATE TABLE `about_page_configs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `overview_image` varchar(255) DEFAULT NULL,
  `overview_badge_year` varchar(40) DEFAULT NULL,
  `overview_badge_caption` varchar(255) DEFAULT NULL,
  `overview_tag` varchar(255) DEFAULT NULL,
  `overview_title` varchar(255) DEFAULT NULL,
  `overview_body` longtext DEFAULT NULL,
  `overview_quote` text DEFAULT NULL,
  `vision_pill` varchar(255) DEFAULT NULL,
  `vision_title` varchar(255) DEFAULT NULL,
  `vision_lead` text DEFAULT NULL,
  `vision_bg_image` varchar(255) DEFAULT NULL,
  `milestones_tag` varchar(255) DEFAULT NULL,
  `milestones_title` varchar(255) DEFAULT NULL,
  `directors_tag` varchar(255) DEFAULT NULL,
  `directors_title` varchar(255) DEFAULT NULL,
  `directors_lead` text DEFAULT NULL,
  `promoter_tag` varchar(255) DEFAULT NULL,
  `promoter_title` varchar(255) DEFAULT NULL,
  `promoter_lead` text DEFAULT NULL,
  `promoter_body` longtext DEFAULT NULL,
  `promoter_credentials_label` varchar(255) DEFAULT NULL,
  `tete_pill` varchar(255) DEFAULT NULL,
  `tete_title` varchar(255) DEFAULT NULL,
  `tete_lead` text DEFAULT NULL,
  `tete_image` varchar(255) DEFAULT NULL,
  `tete_quote_tag` varchar(255) DEFAULT NULL,
  `tete_quote` text DEFAULT NULL,
  `tete_quote_author` varchar(255) DEFAULT NULL,
  `showcase_tag` varchar(255) DEFAULT NULL,
  `showcase_title` varchar(255) DEFAULT NULL,
  `showcase_subtitle` varchar(255) DEFAULT NULL,
  `showcase_description` longtext DEFAULT NULL,
  `showcase_cta_text` varchar(255) DEFAULT NULL,
  `showcase_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_page_configs` (`id`, `overview_image`, `overview_badge_year`, `overview_badge_caption`, `overview_tag`, `overview_title`, `overview_body`, `overview_quote`, `vision_pill`, `vision_title`, `vision_lead`, `vision_bg_image`, `milestones_tag`, `milestones_title`, `directors_tag`, `directors_title`, `directors_lead`, `promoter_tag`, `promoter_title`, `promoter_lead`, `promoter_body`, `promoter_credentials_label`, `tete_pill`, `tete_title`, `tete_lead`, `tete_image`, `tete_quote_tag`, `tete_quote`, `tete_quote_author`, `showcase_tag`, `showcase_title`, `showcase_subtitle`, `showcase_description`, `showcase_cta_text`, `showcase_image`, `created_at`, `updated_at`) VALUES
(1, 'assets/project-signature.jpg', '1987', 'Year Founded · Nagpur, Maharashtra', 'COMPANY PROFILE', 'A Legacy Built on Quality, Integrity & Sustainability', 'Himalaya Infraprojects Pvt. Ltd. is one of the leading real estate developers in Central India. For nearly four decades, we persist with our responsibility to excellence by striving for quality in every project. The high quality and luxurious residential projects make us one of the most trusted brands of Nagpur. We preserve the foundation of quality, integrity and sustainability, which has made the business an ever-expanding success for our organization. Embracing a dedicated commitment to quality and customer service, we create valuable assets for our customers.\r\n\r\nOur people are essential to our success. Leveraging the creativity, entrepreneurship and innovation, we collaborate across disciplines to consistently create real estate landmarks of enduring value around our city. We pride ourselves on being accomplished and knowledgeable in all aspects of civil work and this has established us as major players in this industry.', 'Our vision is to build beautiful and sustainable cities, thereby improving the quality of public life.', 'PURPOSE & VALUES', 'Our Vision, Mission & Core Values', 'Guided by Prestige-grade corporate governance and Himalaya Infraproject\'s lifelong commitment to quality, integrity, and sustainability.', 'assets/bg-colony-elevation.png', 'JOURNEY OF EXCELLENCE', 'Milestones by Decade', 'BOARD OF DIRECTORS', 'Leadership & Stewardship', 'Civil engineering leadership combining decades of local trust with global structural expertise.', 'PROMOTER\'S PROFILE', 'Leadership Driving Central India\'s Growth', 'Civil engineering vision, CREDAI & CII-IGBC stewardship, and multi-generational excellence.', 'Driven by the enormous experience of group chairman and CEO Mr. Sunil Duddalwar, Himalaya Group has been leading its growth since past four decades and delivering successful projects across Nagpur. Under his invaluable guidance, the Company has initiated in becoming one of the greatest rising entities in the realty sector.\r\n\r\nMr. Sunil Duddalwar graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms and 5 years of tenure as President is the longest for anyone serving as the President of the top local body of real estate developers in the city till this date. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter. He takes an active part in shaping the future growth of Nagpur. Out of Nagpur\'s population of 3 million, his name was featured in the coveted list of 50 people chosen as ‘Icons of Nagpur’ in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.\r\n\r\nMr. Sunil at the rudder and his young son Kunal Duddalwar joining the Group as a Group Director, the company grew by leaps and bounds over the next few years. Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City.', 'KEY CREDENTIALS', 'TETE-A-TETE', 'In Conversation with Sunil Duddalwar', 'Reflections on beginning the journey, overcoming industry challenges, and building sustainable cities.', 'uploads/media/1797314431-b-night-view.webp', 'SUCCESS MANTRA', 'Live in the present moment.', 'Mr. Sunil Duddalwar — Group Chairman & CEO', 'SHOWCASE PROJECTS', 'Himalaya Infra Landmarks', 'Twin Bungalows, Row Houses, Apartments & Commercial Spaces', 'Surely it is a dream to have our own house and Himalaya Infraprojects promises you the life you have been dreaming for. You are going to spend entire life in your Home and thus while choosing it, make such a decision that pleases you for lifetime and lets you feel proud of yourself.', 'Explore Our Projects', 'uploads/media/1797316334-c-row-house-night-view.webp', NULL, NULL);

CREATE TABLE `about_metrics` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `value` varchar(60) NOT NULL,
  `label` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_metrics` (`id`, `value`, `label`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '37+', 'Years of Experience', 1, 1, NULL, NULL),
(2, '30+', 'Delivered Landmarks', 2, 1, NULL, NULL),
(3, '1,500+', 'Happy Families', 3, 1, NULL, NULL);

CREATE TABLE `about_pillars` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` varchar(40) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_pillars` (`id`, `number`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '01', 'Our Vision', 'To set the benchmark for sustainable residential and commercial real estate across Central India through timeless design and engineering excellence.', 1, 1, NULL, NULL),
(2, '02', 'Our Mission', 'To craft thoughtfully ventilated homes and Grade-A workspaces delivered on schedule with complete RERA transparency and customer-first care.', 2, 1, NULL, NULL),
(3, '03', 'Core Values', 'Quality in every structural detail, Integrity in every commitment, and Sustainability aligned with CII-IGBC green standards.', 3, 1, NULL, NULL);

CREATE TABLE `about_milestones` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `decade` varchar(40) NOT NULL,
  `year` varchar(40) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_milestones` (`id`, `decade`, `year`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '1980s', '1987', 'Himalaya Infra Founded in Nagpur', 'Sunil Duddalwar establishes the group with a focus on structural integrity and customer trust.', 1, 1, NULL, NULL),
(2, '1980s', '1987', 'Himalaya Apartments', '', 2, 1, NULL, NULL),
(3, '1980s', '1988', 'Him Gauri', '', 3, 1, NULL, NULL),
(4, '1980s', '1989', 'Manoshanti', '', 4, 1, NULL, NULL),
(5, '1980s', '1989', 'Him Sai', '', 5, 1, NULL, NULL),
(6, '1990s', '1991', 'Himalaya Visava', '', 6, 1, NULL, NULL),
(7, '1990s', '1991', 'Him Shikhar', '', 7, 1, NULL, NULL),
(8, '1990s', '1991', 'Kishor Commercial Complex', '', 8, 1, NULL, NULL),
(9, '1990s', '1992', 'Him Sagar', '', 9, 1, NULL, NULL),
(10, '1990s', '1992', 'Him Varsha 1', '', 10, 1, NULL, NULL),
(11, '1990s', '1993', 'Him Pushpa', '', 11, 1, NULL, NULL),
(12, '1990s', '1993', 'Him Varsha 2', '', 12, 1, NULL, NULL),
(13, '1990s', '1994', 'Himalaya Hills', '', 13, 1, NULL, NULL),
(14, '1990s', '1994', 'Niyogi Bhawan', '', 14, 1, NULL, NULL),
(15, '1990s', '1994', 'Him Ganga', '', 15, 1, NULL, NULL),
(16, '1990s', '1995', 'Himalaya Accord', '', 16, 1, NULL, NULL),
(17, '1990s', '1995', 'Himalaya Mansion', '', 17, 1, NULL, NULL),
(18, '1990s', '1996', 'Himalaya Park 1', '', 18, 1, NULL, NULL),
(19, '1990s', '1996', 'Himalaya Classic', '', 19, 1, NULL, NULL),
(20, '1990s', '1997', 'Himalaya Park 2', '', 20, 1, NULL, NULL),
(21, '1990s', '1998', 'Himalaya Enclave', '', 21, 1, NULL, NULL),
(22, '1990s', '1999', 'Himalaya Meridian', '', 22, 1, NULL, NULL),
(23, '1990s', '1999', 'Him Ganga', '', 23, 1, NULL, NULL),
(24, '2000s', '2000', 'Himalaya Paradise', '', 24, 1, NULL, NULL),
(25, '2000s', '2001', 'Himalaya Pride', '', 25, 1, NULL, NULL),
(26, '2000s', '2004', 'Himalaya Valley', '', 26, 1, NULL, NULL),
(27, '2000s', '2006', 'Himalaya Crown', '', 27, 1, NULL, NULL),
(28, '2000s', '2008', 'Himalaya Prestige', '', 28, 1, NULL, NULL),
(29, '2010s', '2010', 'Himalaya Galaxy 1', '', 29, 1, NULL, NULL),
(30, '2010s', '2011', 'Himalaya Galaxy 2', '', 30, 1, NULL, NULL),
(31, '2010s', '2011', 'Himalaya Annex', '', 31, 1, NULL, NULL),
(32, '2010s', '2012', 'Himalaya Empire', '', 32, 1, NULL, NULL),
(33, '2010s', '2017', 'Himalaya Sunshine', '', 33, 1, NULL, NULL),
(34, '2020s', '2026', 'Himalaya Signature', '', 34, 1, NULL, NULL);

CREATE TABLE `about_credentials` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `badge` varchar(60) DEFAULT NULL,
  `text` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_credentials` (`id`, `badge`, `text`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Sunil Duddalwar', 'Group Chairman & CEO', 1, 1, NULL, NULL),
(2, '1986', 'B.E. Civil Engineering, University of Mysore', 2, 1, NULL, NULL),
(3, '2007–2012', 'President, CREDAI Nagpur — Two Consecutive Terms', 3, 1, NULL, NULL),
(4, 'CII-IGBC', 'Founding Co-Chairman, Vidarbha Chapter', 4, 1, NULL, NULL),
(5, '2013', 'Recognised Among 50 Icons of Nagpur', 5, 1, NULL, NULL),
(6, 'Kunal Duddalwar', 'Group Director', 6, 1, NULL, NULL),
(7, 'Education', 'B.Tech. Civil Engineering, VNIT Nagpur', 7, 1, NULL, NULL),
(8, 'Postgraduate Education', 'M.S. Civil Engineering, Columbia University, NYC', 8, 1, NULL, NULL),
(9, 'Leadership', 'Oversees the Group\'s Design and Construction Activities', 9, 1, NULL, NULL);

CREATE TABLE `about_qas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` varchar(40) DEFAULT NULL,
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_qas` (`id`, `number`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '01', 'You have carved out a niche for yourself in real estate world. How did the journey begin?', 'I graduated as a civil engineer from University of Mysore, India in 1986. During my extensive travelling with my parents, I came across skyscrapers and beautiful constructions all over the world. As a child, I had a dream to construct such beautiful and luxurious homes in Nagpur. With this great vision, founded Himalaya Infra project in 1988 and successfully completed our first project “Diamond Ring” in Ravi Nagar, Nagpur. We have been leading the growth of the company since past four decades.', 1, 1, NULL, NULL),
(2, '02', 'What are the challenges you have had to face in meeting your goals?', 'At the time I started working in construction field, the challenges I faced during my journey were mainly shortage of qualified workers, generational differences, technology adoption, environmental sustainability and project complexity. As the concept was new, there was no system and no perfect guidelines. Many things, we had to invent and learn by ourselves.', 2, 1, NULL, NULL),
(3, '03', 'What prospects do you see for yourself in the near future as an entrepreneur?', 'Construction Industry is one of the growing industries of today that has a great impact on the economy of our nation. The scope of Construction Industry is too broad in the future. My vision is to build beautiful and sustainable cities, thereby improving the quality of public life. At the end of the day, it is great satisfaction for me when I am medium to fulfill the dreams of people to build their homes.', 3, 1, NULL, NULL),
(4, '04', 'What, according to you, has been your mantra for success?', '“Live in the present moment” is my mantra. This is always at the top of my list of essential entrepreneurial qualities. Passion and hard work are at the core of many entrepreneurs. We all need those things. But it is very necessary to keep cool during day-to-day events. Abrupt reactions and decisions don\'t do you or your company any good. To prevent them, I try to plan proactively, calmly and keep the big picture in mind.', 4, 1, NULL, NULL),
(5, '05', 'What role do you see of your sector/industry in nation-building? How do you see yourself contributing to the cause?', 'Construction is an important sector that contributes greatly in the economic growth of a nation. The Construction Industry is an investment-led sector where government shows high interest. Government contracts with Construction Industry to develop infrastructure related to health, transport as well as education sector. For prosperity of any nation, Construction Industry is quintessential.\r\n\r\nHimalaya Infra Project is contributing to this cause by constructing and developing the beautiful, luxurious and comfortable residential projects, apartments, bungalows, row houses and offices.', 5, 1, NULL, NULL),
(6, '06', 'What are your pursuits (apart from your work interests) that help you to unwind?', 'Spending time with family is the great way to unwind myself. I also spend time with nature, listen to silent music and do meditation.', 6, 1, NULL, NULL);

CREATE TABLE `about_accreditations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tag` varchar(80) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about_accreditations` (`id`, `tag`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'INDUSTRY BODY', 'CREDAI Nagpur', 'Active leadership and adherence to ethical real-estate development practices across Vidarbha.', 1, 1, NULL, NULL),
(2, 'SUSTAINABILITY', 'CII-IGBC Vidarbha', 'Championing green building architecture, solar readiness, and water conservation.', 2, 1, NULL, NULL),
(3, 'REGULATORY', 'MahaRERA Compliant', 'Full statutory transparency, clear titles, and milestone-driven project accountability.', 3, 1, NULL, NULL),
(4, 'ENGINEERING', 'Structural Rigor', 'Seismic-resilient RCC design and multi-stage quality audits on every site.', 4, 1, NULL, NULL);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
