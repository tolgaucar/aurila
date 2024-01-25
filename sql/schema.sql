-- Aurila.io Database Schema
-- MySQL 8.0+ with InnoDB

SET FOREIGN_KEY_CHECKS = 0;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `email` varchar(255) NOT NULL UNIQUE,
    `password_hash` varchar(255) NOT NULL,
    `name` varchar(255) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Workspaces table
CREATE TABLE IF NOT EXISTS `workspaces` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `owner_user_id` int(11) NOT NULL,
    `name` varchar(255) NOT NULL,
    `slug` varchar(255) NOT NULL UNIQUE,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_owner` (`owner_user_id`),
    KEY `idx_slug` (`slug`),
    FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Memberships table (many-to-many users and workspaces)
CREATE TABLE IF NOT EXISTS `memberships` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `workspace_id` int(11) NOT NULL,
    `role` enum('owner','admin','editor','writer','viewer') NOT NULL DEFAULT 'viewer',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_membership` (`user_id`, `workspace_id`),
    KEY `idx_user` (`user_id`),
    KEY `idx_workspace` (`workspace_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contents table
CREATE TABLE IF NOT EXISTS `contents` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `title` varchar(500) NOT NULL,
    `slug` varchar(500) NOT NULL,
    `language` varchar(5) NOT NULL DEFAULT 'en',
    `status` enum('draft','scheduled','published') NOT NULL DEFAULT 'draft',
    `markdown` longtext,
    `html` longtext,
    `primary_keyword` varchar(255),
    `meta_title` varchar(255),
    `meta_description` text,
    `og_image` varchar(500),
    `score` int(3) DEFAULT NULL,
    `external_url` varchar(500),
    `scheduled_at` timestamp NULL DEFAULT NULL,
    `published_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_workspace_slug` (`workspace_id`, `slug`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_status` (`status`),
    KEY `idx_language` (`language`),
    KEY `idx_scheduled` (`scheduled_at`),
    KEY `idx_created` (`created_at`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jobs table (for background processing)
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `type` enum('generate','optimize','score','publish','youtube_to_blog') NOT NULL,
    `status` enum('pending','running','done','failed') NOT NULL DEFAULT 'pending',
    `payload_json` json,
    `result_json` json,
    `error_text` text,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_status` (`status`),
    KEY `idx_type` (`type`),
    KEY `idx_created` (`created_at`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Integrations table
CREATE TABLE IF NOT EXISTS `integrations` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `type` enum('wordpress','webflow','ghost') NOT NULL,
    `name` varchar(255) NOT NULL,
    `creds_json` json NOT NULL,
    `is_active` boolean NOT NULL DEFAULT true,
    `last_test_at` timestamp NULL DEFAULT NULL,
    `last_test_status` enum('success','failed') DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_type` (`type`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Autoblog presets table
CREATE TABLE IF NOT EXISTS `autoblog_presets` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `name` varchar(255) NOT NULL,
    `language` varchar(5) NOT NULL DEFAULT 'en',
    `topic` varchar(500) NOT NULL,
    `keywords_text` text,
    `tone` varchar(50) NOT NULL DEFAULT 'professional',
    `length` varchar(20) NOT NULL DEFAULT 'medium',
    `frequency` enum('daily','weekly','monthly') NOT NULL DEFAULT 'weekly',
    `is_active` boolean NOT NULL DEFAULT true,
    `last_run_at` timestamp NULL DEFAULT NULL,
    `next_run_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_active` (`is_active`),
    KEY `idx_next_run` (`next_run_at`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Billing accounts table
CREATE TABLE IF NOT EXISTS `billing_accounts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL UNIQUE,
    `plan` enum('free','starter','pro') NOT NULL DEFAULT 'free',
    `credits_remaining` int(11) NOT NULL DEFAULT 10,
    `credits_used_this_month` int(11) NOT NULL DEFAULT 0,
    `renew_at` date NOT NULL,
    `stripe_customer_id` varchar(255),
    `stripe_subscription_id` varchar(255),
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_plan` (`plan`),
    KEY `idx_renew` (`renew_at`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Audit logs table
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `actor_user_id` int(11),
    `action` varchar(100) NOT NULL,
    `target_type` varchar(50),
    `target_id` int(11),
    `meta_json` json,
    `ip_address` varchar(45),
    `user_agent` text,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_actor` (`actor_user_id`),
    KEY `idx_action` (`action`),
    KEY `idx_target` (`target_type`, `target_id`),
    KEY `idx_created` (`created_at`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Rate limiting table
CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `identifier` varchar(255) NOT NULL,
    `endpoint` varchar(255) NOT NULL,
    `requests` int(11) NOT NULL DEFAULT 1,
    `window_start` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` timestamp NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_rate_limit` (`identifier`, `endpoint`),
    KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Content tags table (for better organization)
CREATE TABLE IF NOT EXISTS `content_tags` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `name` varchar(100) NOT NULL,
    `color` varchar(7) DEFAULT '#3B82F6',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_workspace_tag` (`workspace_id`, `name`),
    KEY `idx_workspace` (`workspace_id`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Content tag relationships
CREATE TABLE IF NOT EXISTS `content_tag_relations` (
    `content_id` int(11) NOT NULL,
    `tag_id` int(11) NOT NULL,
    PRIMARY KEY (`content_id`, `tag_id`),
    KEY `idx_content` (`content_id`),
    KEY `idx_tag` (`tag_id`),
    FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`tag_id`) REFERENCES `content_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- API keys table (for external integrations)
CREATE TABLE IF NOT EXISTS `api_keys` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `workspace_id` int(11) NOT NULL,
    `name` varchar(255) NOT NULL,
    `key_hash` varchar(255) NOT NULL,
    `permissions` json,
    `last_used_at` timestamp NULL DEFAULT NULL,
    `expires_at` timestamp NULL DEFAULT NULL,
    `is_active` boolean NOT NULL DEFAULT true,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_key_hash` (`key_hash`),
    KEY `idx_workspace` (`workspace_id`),
    KEY `idx_active` (`is_active`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Insert default data
-- This will be handled by the application setup