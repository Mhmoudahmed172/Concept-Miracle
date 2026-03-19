-- Concept Miracle Database Schema
-- Run this file in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS `concept_miracle`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `concept_miracle`;

-- ── Admin Users ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`   VARCHAR(60)  NOT NULL UNIQUE,
  `email`      VARCHAR(120) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `full_name`  VARCHAR(120) NOT NULL DEFAULT 'Admin',
  `role`       ENUM('super','editor') NOT NULL DEFAULT 'editor',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: username=admin  password=Admin@123
INSERT INTO `admin_users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@conceptmiracle.com', '$2y$12$T2y1qJiIKkSYMbFaI0FHb.R3jQwJ3UrLz9TVAD81V9k5FoKU2g1GG', 'المدير العام', 'super');

-- ── Site Settings ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `settings` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key_name`   VARCHAR(100) NOT NULL UNIQUE,
  `value`      TEXT,
  `label`      VARCHAR(200),
  `type`       ENUM('text','textarea','image','email','phone','url','toggle') DEFAULT 'text',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `settings` (`key_name`, `value`, `label`, `type`) VALUES
('site_name',         'Concept Miracle',               'اسم الموقع',               'text'),
('site_tagline',      'حلول رقمية متكاملة',           'الشعار/التاق لاين',        'text'),
('contact_email',     'info@conceptmiracle.com',       'البريد الإلكتروني',        'email'),
('contact_phone',     '+966500000000',                 'رقم الهاتف',               'phone'),
('whatsapp_number',   '966500000000',                  'رقم واتساب (بدون +)',       'phone'),
('hero_title',        'نحوّل أفكارك إلى نجاح رقمي متكامل', 'عنوان الهيرو',      'text'),
('hero_subtitle',     'Concept Miracle هي شركة متخصصة في الحلول الرقمية المتكاملة', 'وصف الهيرو', 'textarea'),
('about_text',        'Concept Miracle هي شركة متخصصة في الحلول الرقمية المتكاملة', 'نص من نحن', 'textarea'),
('vision_text',       'أن نكون من الشركات الرائدة في تقديم الحلول الرقمية',       'نص الرؤية', 'textarea'),
('mission_text',      'تحويل أفكار عملائنا إلى مشاريع رقمية ناجحة',              'نص الرسالة', 'textarea'),
('projects_count',    '150',                           'عدد المشاريع',             'text'),
('clients_count',     '98',                            'نسبة رضا العملاء',         'text'),
('years_count',       '5',                             'سنوات الخبرة',             'text'),
('team_count',        '15',                            'عدد الفريق',               'text'),
('social_instagram',  '#',                             'رابط إنستغرام',            'url'),
('social_twitter',    '#',                             'رابط تويتر/X',             'url'),
('social_linkedin',   '#',                             'رابط لينكدإن',             'url'),
('meta_description',  'Concept Miracle شركة متخصصة في الحلول الرقمية المتكاملة', 'الوصف الميتا', 'textarea'),
('meta_keywords',     'شركة حلول رقمية, تطوير مواقع, برمجة متاجر',              'الكلمات المفتاحية', 'textarea');

-- ── Services ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `services` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category`    ENUM('programming','mobile','marketing') NOT NULL DEFAULT 'programming',
  `title`       VARCHAR(200) NOT NULL,
  `description` TEXT,
  `icon`        VARCHAR(100) DEFAULT 'fa-solid fa-gear',
  `sort_order`  TINYINT UNSIGNED DEFAULT 0,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `services` (`category`, `title`, `description`, `icon`, `sort_order`) VALUES
('programming', 'تطوير مواقع إلكترونية', 'تصميم وتطوير مواقع احترافية سريعة وجذابة.', 'fa-solid fa-globe', 1),
('programming', 'برمجة متاجر إلكترونية', 'بناء متاجر قابلة للنمو مع تجربة تسوق سلسة.', 'fa-solid fa-store', 2),
('programming', 'تطوير أنظمة خاصة', 'برمجة أنظمة ERP وCRM حسب احتياج كل عميل.', 'fa-solid fa-database', 3),
('mobile', 'تطبيقات Android', 'تطوير تطبيقات Android عالية الجودة.', 'fa-brands fa-android', 1),
('mobile', 'تطبيقات iOS', 'بناء تطبيقات iPhone وiPad.', 'fa-brands fa-apple', 2),
('marketing', 'إدارة التواصل الاجتماعي', 'إدارة احترافية لحسابات التواصل الاجتماعي.', 'fa-solid fa-share-nodes', 1),
('marketing', 'تحسين SEO', 'استراتيجية تصدر محركات البحث.', 'fa-solid fa-magnifying-glass', 2);

-- ── Contact Submissions ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(120) NOT NULL,
  `company`    VARCHAR(120),
  `phone`      VARCHAR(30),
  `email`      VARCHAR(120),
  `service`    VARCHAR(80),
  `details`    TEXT,
  `ip_address` VARCHAR(45),
  `status`     ENUM('new','read','replied','archived') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Blog Posts (Future Ready) ───────────────────────────────
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`         VARCHAR(300) NOT NULL,
  `slug`          VARCHAR(300) NOT NULL UNIQUE,
  `excerpt`       TEXT,
  `content`       LONGTEXT,
  `featured_image` VARCHAR(255),
  `meta_title`    VARCHAR(200),
  `meta_desc`     TEXT,
  `is_published`  TINYINT(1) DEFAULT 0,
  `published_at`  TIMESTAMP NULL,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Admin Sessions ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_sessions` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED NOT NULL,
  `token`      VARCHAR(64) NOT NULL UNIQUE,
  `ip_address` VARCHAR(45),
  `user_agent` VARCHAR(300),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` TIMESTAMP NULL,
  FOREIGN KEY (`user_id`) REFERENCES `admin_users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
