-- S A ORNAMENTS - Hostinger MySQL Ready Database Dump
-- Import directly via Hostinger hPanel -> phpMyAdmin -> Import
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `banners`;
DROP TABLE IF EXISTS `showcase_sections`;
DROP TABLE IF EXISTS `company_settings`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `username` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_is_admin_index` (`is_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text,
  `image` varchar(191) DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_sort_order_index` (`sort_order`),
  KEY `categories_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `product_code` varchar(191) NOT NULL,
  `collection_name` varchar(191) DEFAULT NULL,
  `design_type` varchar(191) DEFAULT NULL,
  `description` text,
  `main_image` varchar(191) DEFAULT NULL,
  `video_path` varchar(191) DEFAULT NULL,
  `badge_text` varchar(60) DEFAULT NULL,
  `metal_type` varchar(191) DEFAULT NULL,
  `gold_purity` varchar(191) DEFAULT NULL,
  `gross_weight` decimal(10,3) DEFAULT NULL,
  `net_gold_weight` decimal(10,3) DEFAULT NULL,
  `stone_weight` decimal(10,3) DEFAULT NULL,
  `diamond_weight` decimal(10,3) DEFAULT NULL,
  `stone_type` varchar(191) DEFAULT NULL,
  `stone_colour` varchar(191) DEFAULT NULL,
  `diamond_quality` varchar(191) DEFAULT NULL,
  `making_type` varchar(191) DEFAULT NULL,
  `jewellery_finish` varchar(191) DEFAULT NULL,
  `hallmark_info` varchar(191) DEFAULT NULL,
  `huid` varchar(191) DEFAULT NULL,
  `design_number` varchar(191) DEFAULT NULL,
  `occasion` varchar(191) DEFAULT NULL,
  `gender` varchar(191) DEFAULT NULL,
  `custom_specifications` json DEFAULT NULL,
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT 0,
  `is_bestseller` tinyint(1) NOT NULL DEFAULT 0,
  `is_our_product` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_product_code_unique` (`product_code`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_name_index` (`name`),
  KEY `products_is_new_arrival_index` (`is_new_arrival`),
  KEY `products_is_bestseller_index` (`is_bestseller`),
  KEY `products_is_our_product_index` (`is_our_product`),
  KEY `products_is_active_index` (`is_active`),
  KEY `products_sort_order_index` (`sort_order`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_path` varchar(191) NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  KEY `product_images_sort_order_index` (`sort_order`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `banner_name` varchar(191) NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `desktop_image` varchar(191) DEFAULT NULL,
  `mobile_image` varchar(191) DEFAULT NULL,
  `image_url` varchar(191) DEFAULT NULL,
  `button_text` varchar(191) DEFAULT NULL,
  `button_link` varchar(191) DEFAULT NULL,
  `display_order` int unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_display_order_index` (`display_order`),
  KEY `banners_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `company_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(191) NOT NULL DEFAULT 'S A ORNAMENTS',
  `tagline` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `address` text,
  `logo_path` varchar(191) DEFAULT NULL,
  `favicon_path` varchar(191) DEFAULT NULL,
  `about_title` varchar(191) DEFAULT NULL,
  `about_description` text,
  `copyright_text` varchar(191) DEFAULT NULL,
  `theme_preset` varchar(191) NOT NULL DEFAULT 'rose_gold',
  `primary_color` varchar(20) NOT NULL DEFAULT '#8B2252',
  `secondary_color` varchar(20) NOT NULL DEFAULT '#C9A24A',
  `surface_color` varchar(20) NOT NULL DEFAULT '#FDF2F6',
  `background_color` varchar(20) NOT NULL DEFAULT '#FFFDF9',
  `dark_text_color` varchar(20) NOT NULL DEFAULT '#2A1520',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `showcase_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_key` varchar(60) NOT NULL,
  `slot_key` varchar(60) DEFAULT NULL,
  `title` varchar(191) NOT NULL,
  `image_path` varchar(191) DEFAULT NULL,
  `link_url` varchar(191) DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `showcase_sections_group_key_index` (`group_key`),
  KEY `showcase_sections_sort_order_index` (`sort_order`),
  KEY `showcase_sections_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_01_01_000001_create_categories_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_01_01_000002_create_products_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_01_01_000003_create_product_images_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_01_01_000004_create_banners_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_01_01_000005_create_company_settings_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9, '2026_01_01_000006_add_theme_fields_to_company_settings_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10, '2026_01_01_000007_add_kisna_showcase_fields_to_products_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_01_01_000008_create_showcase_sections_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2026_01_01_000009_add_whatsapp_number_to_company_settings_table', 2);

-- Data for `users`
INSERT INTO `users` (`id`, `name`, `username`, `email`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'S A ORNAMENTS Admin', 'admin12345', 'Bhaiazim10@gmail.com', 1, '2026-12-24 13:29:34', '$2y$12$i.scLX8wrzO6dfsoPZzPp.vJnhOppx0vTajoQkIiXaxL3XSUMHfOS', NULL, '2026-12-24 13:29:34', '2026-12-24 13:29:34');

-- Data for `company_settings`
INSERT INTO `company_settings` (`id`, `company_name`, `tagline`, `phone`, `email`, `address`, `logo_path`, `favicon_path`, `about_title`, `about_description`, `copyright_text`, `created_at`, `updated_at`, `theme_preset`, `primary_color`, `secondary_color`, `surface_color`, `background_color`, `dark_text_color`, `whatsapp_number`) VALUES (1, 'S A ORNAMENTS', 'Signature Gold, Polki & Fine Diamond Showroom', '62943 69976', 'Bhaiazim10@gmail.com', 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.', 'company/sa-ornaments-logo.png', 'company/sa-ornaments-logo.png', 'Crafting Timeless Gold & Royal Heritage in Rajkot', 'S A ORNAMENTS is a premier luxury jewellery showroom situated at Place Road, Mama Sahab Temple, Rajkot, Gujarat.\n\nEvery ornament in our showroom catalogue reflects generations of Indian karigari, BIS-hallmarked purity, and fine diamond craftsmanship.', '© 2026 S A ORNAMENTS. All Rights Reserved.', '2026-12-24 13:29:34', '2026-12-25 14:16:28', 'kisna_royal', '#221361', '#E4A92C', '#F3F1FE', '#FFFFFF', '#1E1930', '62943 69976');

-- Data for `categories`
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Rings', 'rings', 'Solitaire, cocktail, and everyday gold & diamond rings.', 'categories/rings.jpg', 1, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Earrings', 'earrings', 'Studs, drops, jhumkas, and festive earrings.', 'categories/earrings.jpg', 2, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'Pendants', 'pendants', 'Floral, solitaire, and sculptural gold & diamond pendants.', 'categories/pendants.jpg', 3, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'Bangles', 'bangles', 'Handcrafted gold bangles and bridal kadas.', 'categories/bangles.jpg', 4, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'Bracelets', 'bracelets', 'Modern tennis bracelets, kadas, and link designs.', 'categories/bracelets.jpg', 5, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'Mangalsutra', 'mangalsutra', 'Classic and contemporary diamond mangalsutras.', 'categories/mangalsutra.jpg', 6, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (7, 'Necklace', 'necklace', 'Bridal chokers, haar sets, and fine gold necklaces.', 'categories/necklace.jpg', 7, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (8, 'Nose Wear', 'nose-wear', 'Delicate diamond nose pins and bridal naths.', 'categories/nosewear.jpg', 8, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (9, 'Chain', 'chain', 'Solid 22K and 18K handcrafted gold chains.', 'categories/chain.jpg', 9, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');

-- Data for `showcase_sections`
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'discover_special', 'top_left', 'MEN\'S STUDS', 'showcase/discover-studs.jpg', '/collections?category=earrings', 1, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'discover_special', 'top_mid', 'BUY PENDANTS', 'showcase/discover-pendant.jpg', '/collections?category=pendants', 2, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'discover_special', 'bottom_wide', 'MEN\'S KADA & BRACELETS', 'showcase/discover-kada.jpg', '/collections?category=bracelets', 3, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'discover_special', 'right_tall', 'EXPLORE 9KT & FINE JEWELLERY', 'showcase/discover-9kt.jpg', '/collections', 4, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'explore_collection', 'col_1', 'Vienna Collection', 'showcase/collection-vienna.jpg', '/collections?category=pendants', 1, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'explore_collection', 'col_2', 'Esme Collection', 'showcase/collection-esme.jpg', '/collections?category=necklace', 2, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (7, 'explore_collection', 'col_3', 'Mangalyam Collection', 'showcase/collection-mangalyam.jpg', '/collections?category=bangles', 3, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `showcase_sections` (`id`, `group_key`, `slot_key`, `title`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (8, 'explore_collection', 'col_4', 'Nura Collection', 'showcase/collection-nura.jpg', '/collections?category=necklace', 4, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');

-- Data for `banners`
INSERT INTO `banners` (`id`, `banner_name`, `title`, `subtitle`, `desktop_image`, `mobile_image`, `image_url`, `button_text`, `button_link`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Mangalsutra Featured Banner', NULL, NULL, 'banners/kisna-banner-1.jpg', 'banners/kisna-banner-1.jpg', NULL, NULL, '/collections?category=mangalsutra', 1, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `banners` (`id`, `banner_name`, `title`, `subtitle`, `desktop_image`, `mobile_image`, `image_url`, `button_text`, `button_link`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Festive Jewellery Offer Banner', NULL, NULL, 'banners/kisna-banner-2.jpg', 'banners/kisna-banner-2.jpg', NULL, NULL, '/collections', 2, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');

-- Data for `products`
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (1, 1, 'Infinia Sculpted Gold Ring', 'infinia-sculpted-gold-ring', 'SAO-RG-101', 'Signature Gold', 'Infinity Twist Ring', 'Graceful intertwined ribbons of high-polish yellow gold designed for timeless everyday sophistication.', 'products/kisna-ring-3.jpg', 'Yellow Gold', '18K (750)', 3.45, 3.45, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BIS 750 Certified', 'HUID-SAO101', NULL, 'Daily Wear & Gifting', 'Women', 1, 1, 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34', 'products/kisna-ring-video.mp4', 'BEST SELLER', 1, 1, '[{\"label\":\"Ring Size Range\",\"value\":\"8 to 22 (Customisable)\"},{\"label\":\"Finish Warranty\",\"value\":\"Lifetime Complimentary Polish\"}]');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (2, 2, 'Aurelia Floral Diamond Earrings', 'aurelia-floral-diamond-earrings', 'SAO-ER-102', 'Vienna Collection', 'Diamond Stud & Drop', 'Luminous natural diamonds framed in warm 18K gold filigree with smooth motion catch.', 'products/kisna-earring-1.jpg', 'Yellow Gold', '18K (750)', 4.21, 3.98, NULL, 0.42, NULL, NULL, 'VVS-EF Natural Diamonds', NULL, NULL, 'BIS 750 & IGI Certified', 'HUID-SAO102', NULL, 'Office, Party & Gifting', 'Women', 1, 1, 2, '2026-12-24 13:29:34', '2026-12-24 13:29:34', 'products/kisna-earring-video.mp4', 'TRENDING', 1, 1, '[{\"label\":\"Closure Type\",\"value\":\"Bombay Screw Back\"}]');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (3, 5, 'Celeste Diamond & Gold Bracelet', 'celeste-diamond-gold-bracelet', 'SAO-BR-103', 'Nura Collection', 'Modern Tennis & Oval Bracelet', 'Sleek modern bracelet pairing bright natural diamonds with sculpted 18K gold links.', 'products/kisna-bracelet-1.jpg', 'Yellow Gold', '18K (750)', 11.65, 11.12, NULL, 0.85, NULL, NULL, 'VVS1-EF Ideal Cut', NULL, NULL, 'BIS 750 Certified', 'HUID-SAO103', NULL, 'Cocktail & Everyday Luxury', 'Women', 1, 1, 3, '2026-12-24 13:29:35', '2026-12-24 13:29:35', 'products/kisna-bracelet-video.mp4', 'BEST SELLER', 1, 1, '[{\"label\":\"Bracelet Length\",\"value\":\"6.8 Inches (Adjustable)\"}]');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (4, 8, 'Noor Solitaire Diamond Nose Pin', 'noor-solitaire-diamond-nose-pin', 'SAO-NW-104', 'Esme Collection', 'Screw-Fit Diamond Nose Pin', 'Delicate single-stone natural diamond nose pin mounted in 18K yellow gold.', 'products/kisna-nosepin-1.jpg', 'Yellow Gold', '18K (750)', 0.85, 0.81, NULL, 0.12, NULL, NULL, 'VVS-EF', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Daily Wear & Festive', 'Women', 0, 1, 4, '2026-12-24 13:29:35', '2026-12-24 13:29:35', 'products/kisna-nosepin-video.mp4', 'EXCLUSIVE', 1, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (5, 1, 'Round Classic Diamond Band Ring', 'round-classic-diamond-band-ring', 'SAO-RG-105', 'Atelier Diamonds', 'Comfort-Fit Diamond Band', 'Bold satin-polished 18K gold band centered with a flush-set diamond cluster.', 'products/kisna-ring-4.jpg', 'Yellow Gold', '18K (750)', 5.82, 5.72, NULL, 0.25, NULL, NULL, 'VVS-VS EF', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Engagement & Daily Wear', 'Unisex', 0, 1, 5, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'EXCLUSIVE', 1, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (6, 1, 'Danielica Solitaire Twist Ring', 'danielica-solitaire-twist-ring', 'SAO-RG-106', 'Vienna Collection', 'Bypass Solitaire Ring', 'Fluid bypass shank cradling a brilliant-cut solitaire natural diamond.', 'products/kisna-ring-5.jpg', 'Yellow Gold', '18K (750)', 3.92, 3.76, NULL, 0.38, NULL, NULL, 'VVS1-E Certified', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Engagement & Anniversary', 'Women', 1, 1, 6, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'NEW ARRIVAL', 0, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (7, 3, 'Edgar Marquise Diamond Pendant', 'edgar-marquise-diamond-pendant', 'SAO-PD-107', 'Esme Collection', 'Teardrop Diamond Pendant', 'Elongated marquise silhouette suspended on a delicate 18K gold box chain.', 'products/kisna-pendant-1.jpg', 'Yellow Gold', '18K (750)', 3.15, 2.98, NULL, 0.28, NULL, NULL, 'VVS-EF', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Daily Luxury & Gifting', 'Women', 1, 1, 7, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'TRENDING', 1, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (8, 1, 'Solkyra Twin Square Diamond Ring', 'solkyra-twin-square-diamond-ring', 'SAO-RG-108', 'Nura Collection', 'Dual Cushion Cluster Ring', 'Contemporary twin cushion diamond clusters set along a sweeping gold curve.', 'products/kisna-ring-1.jpg', 'Yellow Gold', '18K (750)', 4.88, 4.65, NULL, 0.56, NULL, NULL, 'VVS-EF', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Cocktail & Festive', 'Women', 0, 1, 8, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'BEST SELLER', 1, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (9, 7, 'Rajwadi Noor Kundan Gold Choker', 'rajwadi-noor-kundan-gold-choker', 'SAO-NK-109', 'Mangalyam Collection', 'Bridal Kundan & Gold Choker', 'Opulent 22K yellow gold choker handcrafted with layered rosette filigree and kundan motifs.', 'products/royal-kundan-choker.jpg', 'Yellow Gold', '22K (916)', 68.45, 61.2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BIS 916 Certified', 'HUID-SAO916A1', NULL, 'Bridal & Wedding', 'Women', 1, 1, 9, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'SPECIAL', 0, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (10, 4, 'Surya Nakshi Carved Gold Kada Pair', 'surya-nakshi-carved-gold-kada-pair', 'SAO-BG-110', 'Mangalyam Collection', 'Deep-Relief Nakshi Kadas', 'Matched pair of solid 22K gold kadas sculpted with temple floral scrollwork.', 'products/nakshi-gold-bangles.jpg', 'Yellow Gold', '22K (916)', 54.2, 54.2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BIS 916 Certified', NULL, NULL, 'Bridal & Festive', 'Women', 0, 1, 10, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'BEST SELLER', 0, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (11, 3, 'Kiana Geometric Diamond Pendant', 'kiana-geometric-diamond-pendant', 'SAO-PD-111', 'Vienna Collection', 'Modern Geometric Pendant', 'Minimalist architectural pendant studded with micro-pave natural diamonds.', 'products/kisna-pendant-2.jpg', 'White & Yellow Gold', '18K (750)', 2.75, 2.61, NULL, 0.21, NULL, NULL, 'VVS-EF', NULL, NULL, 'BIS 750 Certified', NULL, NULL, 'Daily Wear & Office', 'Women', 0, 1, 11, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, 'EXCLUSIVE', 1, 1, NULL);
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `product_code`, `collection_name`, `design_type`, `description`, `main_image`, `metal_type`, `gold_purity`, `gross_weight`, `net_gold_weight`, `stone_weight`, `diamond_weight`, `stone_type`, `stone_colour`, `diamond_quality`, `making_type`, `jewellery_finish`, `hallmark_info`, `huid`, `design_number`, `occasion`, `gender`, `is_new_arrival`, `is_active`, `sort_order`, `created_at`, `updated_at`, `video_path`, `badge_text`, `is_bestseller`, `is_our_product`, `custom_specifications`) VALUES (12, 9, 'Imperial Solid Cuban Link Gold Chain', 'imperial-solid-cuban-link-gold-chain', 'SAO-CH-112', 'Sovereign Classics', 'Bevelled Cuban Curb Chain', 'Substantial 22K solid gold curb links diamond-cut for radiant brilliance.', 'products/imperial-cuban-chain.jpg', 'Yellow Gold', '22K (916)', 48.5, 48.5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BIS 916 Certified', 'HUID-SAO916G7', NULL, 'Signature & Groom Wear', 'Unisex / Men', 0, 1, 12, '2026-12-24 13:29:35', '2026-12-24 13:29:35', NULL, NULL, 0, 1, NULL);

-- Data for `product_images`
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 1, 'products/kisna-ring-2.jpg', 1, '2026-12-24 13:29:34', '2026-12-24 13:29:34');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 2, 'products/bridal-jhumka-earrings.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 3, 'products/diamond-tennis-bracelet.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 4, 'products/royal-bridal-nath.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 5, 'products/kisna-ring-5.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 6, 'products/kisna-ring-1.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 7, 'products/kisna-pendant-2.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 8, 'products/kisna-ring-2.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 9, 'products/royal-kundan-choker-detail.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 10, 'products/nakshi-gold-bangles-detail.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 11, 'products/floral-diamond-pendant-set.jpg', 1, '2026-12-24 13:29:35', '2026-12-24 13:29:35');

SET FOREIGN_KEY_CHECKS = 1;
