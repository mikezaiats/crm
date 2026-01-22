/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `account_form_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_form_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `account_form_version_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_form_version_user` (
  `account_form_version_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `notified` tinyint(1) NOT NULL DEFAULT '0',
  KEY `account_form_version_user_account_form_version_id_foreign` (`account_form_version_id`),
  KEY `account_form_version_user_user_id_foreign` (`user_id`),
  CONSTRAINT `account_form_version_user_account_form_version_id_foreign` FOREIGN KEY (`account_form_version_id`) REFERENCES `account_form_versions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `account_form_version_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `account_form_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_form_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `account_form_id` int unsigned NOT NULL,
  `new_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `old_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `changes_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `filters` json DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_form_versions_account_form_id_foreign` (`account_form_id`),
  CONSTRAINT `account_form_versions_account_form_id_foreign` FOREIGN KEY (`account_form_id`) REFERENCES `account_forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `account_forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_forms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `account_form_category_id` int unsigned NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `file` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `visibility` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `account_forms_account_form_category_id_foreign` (`account_form_category_id`),
  KEY `account_forms_key_index` (`key`),
  KEY `account_forms_deleted_at_index` (`deleted_at`),
  CONSTRAINT `account_forms_account_form_category_id_foreign` FOREIGN KEY (`account_form_category_id`) REFERENCES `account_form_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `account_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_types_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `account_types_deleted_at_index` (`deleted_at`),
  CONSTRAINT `account_types_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `action_to_client_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `action_to_client_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `client_id` int unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `model_id` int unsigned DEFAULT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `action_to_client_logs_user_id_foreign` (`user_id`),
  KEY `action_to_client_logs_client_id_foreign` (`client_id`),
  CONSTRAINT `action_to_client_logs_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `action_to_client_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adjust_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adjust_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `event_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_unique` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `adjust_events_event_token_unique` (`event_token`),
  UNIQUE KEY `adjust_events_event_name_unique` (`event_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_commissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_commissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `affiliate_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `commission_id` int unsigned NOT NULL,
  `commission` double(8,2) NOT NULL DEFAULT '0.00',
  `currency_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_commissions_application_id_foreign` (`application_id`),
  KEY `affiliate_commissions_currency_id_foreign` (`currency_id`),
  CONSTRAINT `affiliate_commissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `affiliate_commissions_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_link_keywords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_link_keywords` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `group_id` int unsigned DEFAULT NULL,
  `keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_link_keywords_application_id_foreign` (`application_id`),
  KEY `affiliate_link_keywords_group_id_foreign` (`group_id`),
  KEY `affiliate_link_keywords_keyword_index` (`keyword`),
  KEY `affiliate_link_keywords_deleted_at_index` (`deleted_at`),
  CONSTRAINT `affiliate_link_keywords_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `affiliate_link_keywords_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_website_config_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_website_config_keys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `affiliate_website_config_keys_slug_unique` (`slug`),
  KEY `affiliate_website_config_keys_slug_index` (`slug`),
  KEY `affiliate_website_config_keys_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_website_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_website_configs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `affiliate_website_id` int unsigned NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_website_configs_affiliate_website_id_key_unique` (`affiliate_website_id`) USING BTREE,
  KEY `affiliate_website_configs_key_index` (`key`),
  KEY `affiliate_website_configs_deleted_at_index` (`deleted_at`),
  CONSTRAINT `affiliate_website_configurations_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_website_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_website_exceptions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `affiliate_website_id` int unsigned NOT NULL,
  `country_ids` json NOT NULL,
  `redirect_affiliate_website_id` int unsigned DEFAULT NULL,
  `source` enum('all','referral','organic') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'all',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_website_exceptions_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `aff_website_exceptions_redirect_aff_website_id_fk` (`redirect_affiliate_website_id`),
  KEY `affiliate_website_exceptions_deleted_at_index` (`deleted_at`),
  CONSTRAINT `aff_website_exceptions_redirect_aff_website_id_fk` FOREIGN KEY (`redirect_affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `affiliate_website_exceptions_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_website_has_config_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_website_has_config_keys` (
  `affiliate_website_id` int unsigned NOT NULL,
  `key_id` bigint unsigned NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  KEY `affiliate_website_has_config_keys_key_id_foreign` (`key_id`),
  KEY `affiliate_website_has_config_keys_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `affiliate_website_has_config_keys_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE,
  CONSTRAINT `affiliate_website_has_config_keys_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `affiliate_website_config_keys` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_website_translatable_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_website_translatable_configs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'text',
  `affiliate_website_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aff_website_trans_configs_aff_website_id_foreign` (`affiliate_website_id`),
  KEY `affiliate_website_translatable_configs_key_index` (`key`),
  KEY `affiliate_website_translatable_configs_deleted_at_index` (`deleted_at`),
  CONSTRAINT `aff_website_trans_configs_aff_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `affiliate_websites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `affiliate_websites` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `crm_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `site_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `aliases` json DEFAULT NULL,
  `iso` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `regulation_entity_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_websites_regulation_entity_id_foreign` (`regulation_entity_id`),
  KEY `affiliate_websites_name_crm_name_site_name_index` (`name`,`crm_name`,`site_name`),
  KEY `affiliate_websites_iso_index` (`iso`),
  KEY `affiliate_websites_deleted_at_index` (`deleted_at`),
  CONSTRAINT `affiliate_websites_regulation_entity_id_foreign` FOREIGN KEY (`regulation_entity_id`) REFERENCES `regulation_entities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `agent_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agent_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `min_accounts` smallint NOT NULL,
  `max_accounts` smallint NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aml_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aml_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `result` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aml_results_user_id_foreign` (`user_id`),
  CONSTRAINT `aml_results_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question_id` int unsigned NOT NULL,
  `content` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `answers_question_id_foreign` (`question_id`),
  CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_key_access_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_key_access_events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `api_key_id` int unsigned NOT NULL,
  `url` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `request` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_key_access_events_api_key_id_foreign` (`api_key_id`),
  KEY `ip_address` (`ip_address`),
  CONSTRAINT `api_key_access_events_api_key_id_foreign` FOREIGN KEY (`api_key_id`) REFERENCES `api_keys` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_keys` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `key` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_keys_name_index` (`name`),
  KEY `api_keys_key_index` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'api',
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `resource` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_permissions_name_guard_name_unique` (`name`,`guard_name`),
  KEY `api_permissions_resource_index` (`resource`),
  KEY `api_permissions_action_index` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_role_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_role_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'api',
  `parent_id` bigint unsigned DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_roles_name_guard_name_unique` (`name`,`guard_name`),
  KEY `api_roles_parent_id_foreign` (`parent_id`),
  CONSTRAINT `api_roles_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `api_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_available_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_available_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mt_group_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_available_groups_mt_group_id_foreign` (`mt_group_id`),
  KEY `app_available_groups_application_id_foreign` (`application_id`),
  CONSTRAINT `app_available_groups_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_available_groups_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_available_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_available_offers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `app_offer_id` int unsigned DEFAULT NULL,
  `app_offer_scenario_group_id` int unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_available_offers_application_id_foreign` (`application_id`),
  KEY `app_available_offers_app_offer_id_foreign` (`app_offer_id`),
  KEY `app_available_offers_app_offer_scenario_group_id_foreign` (`app_offer_scenario_group_id`),
  CONSTRAINT `app_available_offers_app_offer_id_foreign` FOREIGN KEY (`app_offer_id`) REFERENCES `app_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_available_offers_app_offer_scenario_group_id_foreign` FOREIGN KEY (`app_offer_scenario_group_id`) REFERENCES `app_offer_scenario_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_available_offers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_classifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_classifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `classification_option_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_classifications_application_id_foreign` (`application_id`),
  KEY `app_classifications_classification_option_id_foreign` (`classification_option_id`),
  KEY `app_classifications_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_classifications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_classifications_classification_option_id_foreign` FOREIGN KEY (`classification_option_id`) REFERENCES `classification_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_offer_scenario_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_offer_scenario_groups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `app_offer_id` int unsigned NOT NULL,
  `offer_scenario_group_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_offer_scenario_groups_app_offer_id_foreign` (`app_offer_id`),
  KEY `app_offer_scenario_groups_offer_scenario_group_id_foreign` (`offer_scenario_group_id`),
  CONSTRAINT `app_offer_scenario_groups_app_offer_id_foreign` FOREIGN KEY (`app_offer_id`) REFERENCES `app_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offer_scenario_groups_offer_scenario_group_id_foreign` FOREIGN KEY (`offer_scenario_group_id`) REFERENCES `offer_scenario_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_offers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `trading_platform_ids` json DEFAULT NULL,
  `currency_id` int unsigned NOT NULL,
  `status` smallint NOT NULL DEFAULT '0',
  `approval_date` datetime DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `deduct_scalping` smallint NOT NULL DEFAULT '0',
  `commission_model` enum('shared_commission','fixed_percent') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `categorization_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agent_category_id` int unsigned DEFAULT NULL,
  `offer_terms_id` int unsigned DEFAULT NULL,
  `created_by` int unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_offers_application_id_foreign` (`application_id`),
  KEY `app_offers_currency_id_foreign` (`currency_id`),
  KEY `app_offers_offer_terms_id_foreign` (`offer_terms_id`),
  KEY `app_offers_agent_category_id_foreign` (`agent_category_id`),
  KEY `app_offers_created_by_foreign` (`created_by`),
  CONSTRAINT `app_offers_agent_category_id_foreign` FOREIGN KEY (`agent_category_id`) REFERENCES `agent_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_offer_terms_id_foreign` FOREIGN KEY (`offer_terms_id`) REFERENCES `offer_terms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_offers_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_offers_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `app_offer_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `trading_platform_ids` json DEFAULT NULL,
  `currency_id` int unsigned NOT NULL,
  `status` smallint NOT NULL DEFAULT '0',
  `approval_date` datetime DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `deduct_scalping` smallint NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_offers_log_app_offer_id_foreign` (`app_offer_id`),
  KEY `app_offers_log_application_id_foreign` (`application_id`),
  KEY `app_offers_log_currency_id_foreign` (`currency_id`),
  CONSTRAINT `app_offers_log_app_offer_id_foreign` FOREIGN KEY (`app_offer_id`) REFERENCES `app_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_log_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_offers_log_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_opportunity_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_opportunity_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `opportunity_option_id` int unsigned NOT NULL,
  `comment` text COLLATE utf8mb3_unicode_ci,
  `application_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_opportunity_options_opportunity_option_id_foreign` (`opportunity_option_id`),
  KEY `app_opportunity_options_application_id_foreign` (`application_id`),
  CONSTRAINT `app_opportunity_options_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_opportunity_options_opportunity_option_id_foreign` FOREIGN KEY (`opportunity_option_id`) REFERENCES `opportunity_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_parent_relations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_parent_relations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_app_id` int unsigned NOT NULL,
  `child_app_ids` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_parent_relations_parent_app_id_foreign` (`parent_app_id`),
  KEY `app_parent_relations_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_parent_relations_parent_app_id_foreign` FOREIGN KEY (`parent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_payment_banks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_payment_banks` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `account_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `iban` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `routing` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `swift_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `bsb_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `beneficiary_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `payment_gateway_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `currency_id` int unsigned DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `withdraw_option` int DEFAULT NULL,
  `mobile_provider` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `bank_statement` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_payment_banks_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `app_payment_banks_application_id_index` (`application_id`),
  KEY `app_payment_banks_currency_id_foreign` (`currency_id`),
  KEY `app_payment_banks_country_id_foreign` (`country_id`),
  KEY `app_payment_banks_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_payment_banks_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_payment_banks_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_payment_banks_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_payment_banks_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_payment_gateways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_payment_gateways` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `account_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payment_gateway_id` int unsigned NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT '1',
  `extra_data` json DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `qr_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_payment_gateways_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `app_payment_gateways_application_id_index` (`application_id`),
  KEY `app_payment_gateways_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_payment_gateways_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_payment_gateways_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_relation_country_assigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_relation_country_assigns` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_app_id` int unsigned DEFAULT NULL,
  `acquisition_app_ids` json DEFAULT NULL,
  `retention_app_ids` json DEFAULT NULL,
  `country_ids` json NOT NULL,
  `citizenship_ids` json NOT NULL,
  `language_ids` json DEFAULT NULL,
  `app_type_ids` json DEFAULT NULL,
  `entities` json DEFAULT NULL,
  `referral_ids` json DEFAULT NULL,
  `assign_role` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `relation_type` enum('exactly','contains') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'exactly',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_relation_country_assigns_parent_app_id_foreign` (`parent_app_id`),
  KEY `app_relation_country_assigns_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_relation_country_assigns_parent_app_id_foreign` FOREIGN KEY (`parent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_relation_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_relation_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `app_relation_id` int unsigned NOT NULL,
  `parent_app_id` int unsigned DEFAULT NULL,
  `child_app_id` int unsigned DEFAULT NULL,
  `closer_app_id` int unsigned DEFAULT NULL,
  `follower_app_id` int unsigned DEFAULT NULL,
  `comment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `follower_updated_at` datetime DEFAULT NULL,
  `closer_updated_at` datetime DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_relation_logs_app_relation_id_foreign` (`app_relation_id`),
  KEY `app_relation_logs_parent_app_id_foreign` (`parent_app_id`),
  KEY `app_relation_logs_child_app_id_foreign` (`child_app_id`),
  KEY `app_relation_logs_closer_app_id_foreign` (`closer_app_id`),
  KEY `app_relation_logs_follower_app_id_foreign` (`follower_app_id`),
  KEY `app_relation_logs_executed_by_foreign` (`executed_by`),
  CONSTRAINT `app_relation_logs_app_relation_id_foreign` FOREIGN KEY (`app_relation_id`) REFERENCES `app_relations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relation_logs_child_app_id_foreign` FOREIGN KEY (`child_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relation_logs_closer_app_id_foreign` FOREIGN KEY (`closer_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relation_logs_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relation_logs_follower_app_id_foreign` FOREIGN KEY (`follower_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relation_logs_parent_app_id_foreign` FOREIGN KEY (`parent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_relations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_relations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_app_id` int unsigned DEFAULT NULL,
  `child_app_id` int unsigned NOT NULL,
  `closer_app_id` int unsigned DEFAULT NULL,
  `follower_app_id` int unsigned DEFAULT NULL,
  `comment` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `follower_updated_at` datetime DEFAULT NULL,
  `closer_updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_relations_parent_app_id_foreign` (`parent_app_id`),
  KEY `app_relations_child_app_id_foreign` (`child_app_id`),
  KEY `app_relations_closer_app_id_foreign` (`closer_app_id`),
  KEY `app_relations_follower_app_id_foreign` (`follower_app_id`),
  KEY `app_relations_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_relations_child_app_id_foreign` FOREIGN KEY (`child_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relations_closer_app_id_foreign` FOREIGN KEY (`closer_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relations_follower_app_id_foreign` FOREIGN KEY (`follower_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_relations_parent_app_id_foreign` FOREIGN KEY (`parent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_types_name_index` (`name`),
  KEY `app_types_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_wallet_dailies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_wallet_dailies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_wallet_id` int unsigned NOT NULL,
  `balance` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '00.00',
  `currency_id` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_wallet_dailies_app_wallet_id_foreign` (`app_wallet_id`),
  KEY `app_wallet_dailies_currency_id_foreign` (`currency_id`),
  KEY `app_wallet_dailies_created_at_index` (`created_at`),
  KEY `app_wallet_dailies_created_at_balance_index` (`created_at`,`balance`),
  CONSTRAINT `app_wallet_dailies_app_wallet_id_foreign` FOREIGN KEY (`app_wallet_id`) REFERENCES `app_wallets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_wallet_dailies_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `app_wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_wallets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `balance` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '00.00',
  `application_id` int unsigned NOT NULL,
  `currency_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_wallets_application_id_foreign` (`application_id`),
  KEY `app_wallets_currency_id_foreign` (`currency_id`),
  KEY `app_wallets_deleted_at_index` (`deleted_at`),
  CONSTRAINT `app_wallets_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `app_wallets_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_manager`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_manager` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `manager_id` int unsigned NOT NULL,
  `manager_type_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_manager_type` (`application_id`,`manager_id`,`manager_type_id`),
  KEY `application_manager_manager_id_foreign` (`manager_id`),
  KEY `application_manager_manager_type_id_foreign` (`manager_type_id`),
  CONSTRAINT `application_manager_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `application_manager_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `application_manager_manager_type_id_foreign` FOREIGN KEY (`manager_type_id`) REFERENCES `application_manager_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_manager_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_manager_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_mt_account_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_mt_account_limits` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned DEFAULT NULL,
  `mt_account_limit` smallint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_mt_account_limits_application_id_foreign` (`application_id`),
  CONSTRAINT `application_mt_account_limits_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_promotion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_promotion` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `promotion_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_promotion_promotion_id_foreign` (`promotion_id`),
  KEY `application_promotion_application_id_foreign` (`application_id`),
  CONSTRAINT `application_promotion_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `application_promotion_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_sales_commissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_sales_commissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `sales_commissions` double DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_sales_commissions_application_id_foreign` (`application_id`),
  CONSTRAINT `application_sales_commissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_status_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_status_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('disabled','suspended','archived') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_utm_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_utm_data` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `utm_data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_utm_data_application_id_foreign` (`application_id`),
  KEY `application_utm_data_deleted_at_index` (`deleted_at`),
  CONSTRAINT `application_utm_data_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `app_type_id` int unsigned NOT NULL,
  `approved` enum('-1','0','1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `completed` enum('0','1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `profile_strength` json DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `referral_id` int unsigned DEFAULT NULL,
  `referral_value_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `referral_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_referral_hash_unique` (`referral_hash`),
  KEY `applications_app_type_id_foreign` (`app_type_id`),
  KEY `applications_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `applications_referral_id_foreign` (`referral_id`),
  KEY `applications_approved_index` (`approved`),
  KEY `applications_completed_index` (`completed`),
  KEY `applications_deleted_at_index` (`deleted_at`),
  CONSTRAINT `applications_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`),
  CONSTRAINT `applications_app_type_id_foreign` FOREIGN KEY (`app_type_id`) REFERENCES `app_types` (`id`),
  CONSTRAINT `applications_referral_id_foreign` FOREIGN KEY (`referral_id`) REFERENCES `referrals` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `archived_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `archived_applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `application_status_tag_id` int unsigned DEFAULT NULL,
  `by_request` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `retainable` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `archived_applications_application_id_foreign` (`application_id`),
  KEY `archived_applications_application_status_tag_id_foreign` (`application_status_tag_id`),
  KEY `archived_applications_deleted_at_index` (`deleted_at`),
  CONSTRAINT `archived_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `archived_applications_application_status_tag_id_foreign` FOREIGN KEY (`application_status_tag_id`) REFERENCES `application_status_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `archived_mt_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `archived_mt_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trading_server_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `archived_mt_accounts_trading_server_id_foreign` (`trading_server_id`),
  CONSTRAINT `archived_mt_accounts_trading_server_id_foreign` FOREIGN KEY (`trading_server_id`) REFERENCES `trading_servers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asic_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `asic_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asic_question_id` int NOT NULL,
  `question_answer` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `correct` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_text` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `is_selected` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `select_question_id` int DEFAULT NULL,
  `asic_answer` int DEFAULT NULL,
  `sort_order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asic_answers_asic_question_id_index` (`asic_question_id`),
  KEY `asic_answers_select_question_id_index` (`select_question_id`),
  KEY `asic_answers_asic_answer_index` (`asic_answer`),
  KEY `asic_answers_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asic_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `asic_questions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` tinyint DEFAULT NULL,
  `is_numeric` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `note` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `sort_order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asic_questions_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_transfer_specs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_transfer_specs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int unsigned NOT NULL,
  `account_number` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `bsb_code` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `swift_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `iban` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `routing` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bank_transfer_specs_country_id_foreign` (`country_id`),
  KEY `bank_transfer_specs_deleted_at_index` (`deleted_at`),
  CONSTRAINT `bank_transfer_specs_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bitcoin_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bitcoin_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `extra_details` json DEFAULT NULL,
  `created` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `breezy_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `breezy_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `authenticatable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `authenticatable_id` bigint unsigned NOT NULL,
  `panel_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guard` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `expires_at` timestamp NULL DEFAULT NULL,
  `two_factor_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `business_sectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `business_sectors` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `risk_rate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `cache_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `calls_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calls_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `call_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `source` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `agent_user_id` int DEFAULT NULL,
  `client_user_id` int DEFAULT NULL,
  `agent_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `client_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `direction` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `duration` int NOT NULL DEFAULT '0',
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `record_file` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `calls_history_start_at_index` (`start_at`),
  KEY `calls_history_end_at_index` (`end_at`),
  KEY `calls_history_record_file_index` (`record_file`),
  KEY `calls_history_status_index` (`status`),
  KEY `calls_history_created_at_index` (`created_at`),
  KEY `calls_history_deleted_at_index` (`deleted_at`),
  KEY `calls_history_client_user_id_index` (`client_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaign_lead_temporaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_lead_temporaries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `campaign_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `referral_id` int unsigned DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `account_manager` int unsigned DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `utm_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_lead_temporaries_country_id_foreign` (`country_id`),
  KEY `campaign_lead_temporaries_user_id_foreign` (`user_id`),
  KEY `campaign_lead_temporaries_referral_id_foreign` (`referral_id`),
  KEY `campaign_lead_temporaries_account_manager_foreign` (`account_manager`),
  KEY `campaign_lead_temporaries_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `campaign_lead_temporaries_account_manager_foreign` FOREIGN KEY (`account_manager`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_lead_temporaries_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_lead_temporaries_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_lead_temporaries_referral_id_foreign` FOREIGN KEY (`referral_id`) REFERENCES `referrals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_lead_temporaries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaign_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_leads` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `campaign_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `referral_id` int unsigned DEFAULT NULL,
  `message` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `account_manager` int unsigned DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `status` tinyint DEFAULT '0',
  `utm_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_leads_referral_id_foreign` (`referral_id`),
  KEY `campaign_leads_country_id_foreign` (`country_id`),
  KEY `campaign_leads_email_index` (`email`),
  KEY `campaign_leads_account_manager_foreign` (`account_manager`),
  KEY `campaign_leads_user_id_foreign` (`user_id`),
  KEY `campaign_leads_deleted_at_index` (`deleted_at`),
  CONSTRAINT `campaign_leads_account_manager_foreign` FOREIGN KEY (`account_manager`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_leads_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_leads_referral_id_foreign` FOREIGN KEY (`referral_id`) REFERENCES `referrals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_leads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaign_referral`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_referral` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `referral_id` int unsigned NOT NULL,
  `campaign_id` int unsigned NOT NULL,
  `referral_hash` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_referral_referral_id_foreign` (`referral_id`),
  KEY `campaign_referral_campaign_id_foreign` (`campaign_id`),
  CONSTRAINT `campaign_referral_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_referral_referral_id_foreign` FOREIGN KEY (`referral_id`) REFERENCES `referrals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaign_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_templates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaign_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_views` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `referral_id` int unsigned NOT NULL,
  `referral_value` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `extention` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `campaign_id` int unsigned NOT NULL,
  `ip` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `count` int NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_views_referral_id_foreign` (`referral_id`),
  KEY `campaign_views_campaign_id_foreign` (`campaign_id`),
  CONSTRAINT `campaign_views_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaign_views_referral_id_foreign` FOREIGN KEY (`referral_id`) REFERENCES `referrals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaigns` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `campaign_template_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `with_crypto` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `start_at` date NOT NULL,
  `end_at` date NOT NULL,
  `websites` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaigns_campaign_template_id_foreign` (`campaign_template_id`),
  KEY `campaigns_user_id_foreign` (`user_id`),
  CONSTRAINT `campaigns_campaign_template_id_foreign` FOREIGN KEY (`campaign_template_id`) REFERENCES `campaign_templates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `campaigns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `careers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `careers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `department_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `url` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `website_ids` json NOT NULL,
  `countries_ids` json NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `external_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `linkedin_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `careers_department_id_foreign` (`department_id`),
  CONSTRAINT `careers_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cellxpert_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cellxpert_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `affiliate_id` int NOT NULL,
  `wallet_balance` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cellxpert_applications_application_id_foreign` (`application_id`),
  CONSTRAINT `cellxpert_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cellxpert_default_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cellxpert_default_rules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_type_id` int unsigned NOT NULL,
  `country_ids` json NOT NULL,
  `affiliate_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cellxpert_default_rules_app_type_id_foreign` (`app_type_id`),
  CONSTRAINT `cellxpert_default_rules_app_type_id_foreign` FOREIGN KEY (`app_type_id`) REFERENCES `app_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cellxpert_sales_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cellxpert_sales_rules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `affiliate_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cellxpert_sales_rules_application_id_foreign` (`application_id`),
  CONSTRAINT `cellxpert_sales_rules_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `check_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `check_lists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_gateways` json DEFAULT NULL,
  `mandatory` tinyint(1) NOT NULL DEFAULT '0',
  `countries` json DEFAULT NULL,
  `entities` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `province_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cities_province_id_index` (`province_id`),
  CONSTRAINT `cities_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `classification_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `classification_options` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `classification_options_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `comment_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comment_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` int unsigned NOT NULL,
  `model_id` int unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `admin_user_id` int unsigned NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `action_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'comment',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comment_logs_comment_id_foreign` (`comment_id`),
  KEY `comment_logs_admin_user_id_foreign` (`admin_user_id`),
  CONSTRAINT `comment_logs_admin_user_id_foreign` FOREIGN KEY (`admin_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `comment_logs_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `model_id` int unsigned NOT NULL,
  `admin_user_id` int unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `action_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'comment',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_comments_admin_user_id_foreign` (`admin_user_id`),
  KEY `comments_deleted_at_index` (`deleted_at`),
  KEY `comments_model_type_model_id_index` (`model_type`,`model_id`),
  CONSTRAINT `app_comments_admin_user_id_foreign` FOREIGN KEY (`admin_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commission_system_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commission_system_configs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commission_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commission_transactions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` int unsigned NOT NULL,
  `position_id` int unsigned DEFAULT NULL,
  `mt_account_id` int unsigned NOT NULL,
  `symbol_id` int unsigned NOT NULL,
  `security_id` int unsigned NOT NULL,
  `agent_app_id` int unsigned NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `commission` double NOT NULL,
  `usd_amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `wallet_balance_after_transaction` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `wallet_currency_after_transaction` int unsigned DEFAULT NULL,
  `hedging_scalping` smallint NOT NULL DEFAULT '0',
  `scalping` smallint NOT NULL DEFAULT '0',
  `trade_volume` double NOT NULL,
  `trade_time` datetime NOT NULL,
  `ib_offer_scenario_details_id` int unsigned NOT NULL,
  `app_available_offer_id` int unsigned NOT NULL,
  `commission_receiver` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `order_type` smallint NOT NULL,
  `trade_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `entry` tinyint NOT NULL,
  `price` double NOT NULL,
  `contract_size` double NOT NULL,
  `paid` smallint NOT NULL DEFAULT '0',
  `paid_at` datetime DEFAULT NULL,
  `offer_currency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commission_transactions_mt_account_id_foreign` (`mt_account_id`),
  KEY `commission_transactions_symbol_id_foreign` (`symbol_id`),
  KEY `commission_transactions_security_id_foreign` (`security_id`),
  KEY `commission_transactions_ib_offer_config_details_id_foreign` (`ib_offer_scenario_details_id`),
  KEY `commission_transactions_trading_platform_id_foreign` (`trading_platform_id`),
  KEY `commission_transactions_agent_app_id_foreign` (`agent_app_id`),
  KEY `commission_transactions_app_available_offer_id_foreign` (`app_available_offer_id`),
  KEY `commission_txr_wallet_currency_after_txr` (`wallet_currency_after_transaction`),
  CONSTRAINT `commission_transactions_agent_app_id_foreign` FOREIGN KEY (`agent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_app_available_offer_id_foreign` FOREIGN KEY (`app_available_offer_id`) REFERENCES `app_available_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_ib_offer_scenario_details_id_foreign` FOREIGN KEY (`ib_offer_scenario_details_id`) REFERENCES `ib_offer_scenario_details` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_security_id_foreign` FOREIGN KEY (`security_id`) REFERENCES `securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_symbol_id_foreign` FOREIGN KEY (`symbol_id`) REFERENCES `symbols` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_transactions_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commission_txr_wallet_currency_after_txr` FOREIGN KEY (`wallet_currency_after_transaction`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `company_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_type_id` int unsigned DEFAULT NULL,
  `company_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `registered_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `business_phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `lei_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `companies_country_id_foreign` (`country_id`),
  KEY `companies_application_id_index` (`application_id`),
  KEY `companies_country_id_index` (`country_id`),
  KEY `companies_company_type_id_foreign` (`company_type_id`),
  KEY `companies_deleted_at_index` (`deleted_at`),
  KEY `companies_company_name_index` (`company_name`),
  CONSTRAINT `companies_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `companies_company_type_id_foreign` FOREIGN KEY (`company_type_id`) REFERENCES `company_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `companies_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_authorized_individual_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_authorized_individual_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_authorized_individual_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_individual_id` (`company_authorized_individual_id`),
  CONSTRAINT `company_individual_id` FOREIGN KEY (`company_authorized_individual_id`) REFERENCES `company_authorized_individuals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_authorized_individuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_authorized_individuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `occupation` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `nationality_id` int unsigned NOT NULL,
  `identification` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_authorized_individuals_company_id_foreign` (`company_id`),
  KEY `company_authorized_individuals_nationality_id_foreign` (`nationality_id`),
  CONSTRAINT `company_authorized_individuals_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_authorized_individuals_nationality_id_foreign` FOREIGN KEY (`nationality_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_authorized_signatories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_authorized_signatories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `occupation` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `nationality_id` int unsigned NOT NULL,
  `identification` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_authorized_signatories_company_id_foreign` (`company_id`),
  KEY `company_authorized_signatories_nationality_id_foreign` (`nationality_id`),
  CONSTRAINT `company_authorized_signatories_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_authorized_signatories_nationality_id_foreign` FOREIGN KEY (`nationality_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_authorized_signatory_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_authorized_signatory_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_authorized_signatory_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_signatory_id` (`company_authorized_signatory_id`),
  CONSTRAINT `company_signatory_id` FOREIGN KEY (`company_authorized_signatory_id`) REFERENCES `company_authorized_signatories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_documents_company_id_foreign` (`company_id`),
  CONSTRAINT `company_documents_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_extras` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `company_sector_id` int unsigned DEFAULT NULL,
  `company_sector` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_trade_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `is_parent` tinyint(1) DEFAULT NULL,
  `nationality_id` int unsigned DEFAULT NULL,
  `company_national_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `registration_authority` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `parent_registration_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `parent_registration_date` date DEFAULT NULL,
  `is_operating_subsidiary` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `registration_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `registration_date` date DEFAULT NULL,
  `main_operation_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `parent_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `mail_box` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `mail_city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `postal_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `website` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_mobile` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_telephone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_fax` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `profession_license_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `profession_license_issue_date` date DEFAULT NULL,
  `profession_license_expiry_date` date DEFAULT NULL,
  `capital` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_objectives` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `stock_market_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `list_in_stock_market` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `company_extras_company_id_foreign` (`company_id`),
  KEY `company_extras_company_sector_id_foreign` (`company_sector_id`),
  KEY `company_extras_nationality_id_foreign` (`nationality_id`),
  CONSTRAINT `company_extras_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_extras_company_sector_id_foreign` FOREIGN KEY (`company_sector_id`) REFERENCES `business_sectors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_extras_nationality_id_foreign` FOREIGN KEY (`nationality_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_holders_owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_holders_owners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `gender_id` int unsigned DEFAULT NULL,
  `birthdate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `citizenship_id` int unsigned DEFAULT NULL,
  `address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `percentage_shareholding` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_holders_company_id_foreign` (`company_id`),
  KEY `company_holders_country_id_foreign` (`country_id`),
  KEY `company_holders_citizenship_id_foreign` (`citizenship_id`),
  KEY `company_holders_country_id_index` (`country_id`),
  KEY `company_holders_citizenship_id_index` (`citizenship_id`),
  KEY `company_holders_user_id_foreign` (`user_id`),
  KEY `company_holders_gender_id_index` (`gender_id`),
  CONSTRAINT `company_holders_citizenship_id_foreign` FOREIGN KEY (`citizenship_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `company_holders_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_holders_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `company_holders_gender_id_foreign` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_holders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_holders_owners_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_holders_owners_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_holders_owners_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `holder_document` (`company_holders_owners_id`),
  CONSTRAINT `holder_document` FOREIGN KEY (`company_holders_owners_id`) REFERENCES `company_holders_owners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_holders_owners_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_holders_owners_extras` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_holders_owners_id` int unsigned NOT NULL,
  `subsidiary_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `province_id` int unsigned DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `equity` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `identification` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `issue_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `extra_work_in_public_sector` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `not_politically_exposed` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `trading_on_behalf` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `real_beneficiary_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `politically_person` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `political_position` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `name_as_per_id` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `residence_address` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `apartment` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `street` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `town` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `signature` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `address_confirm` enum('0','1') COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `citizenship_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_holders_owners_extras_company_holders_owners_id_foreign` (`company_holders_owners_id`),
  KEY `company_holders_owners_extras_province_id_foreign` (`province_id`),
  CONSTRAINT `company_holders_owners_extras_company_holders_owners_id_foreign` FOREIGN KEY (`company_holders_owners_id`) REFERENCES `company_holders_owners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_holders_owners_extras_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_manager_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_manager_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_manager_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_manager_documents_company_manager_id_foreign` (`company_manager_id`),
  CONSTRAINT `company_manager_documents_company_manager_id_foreign` FOREIGN KEY (`company_manager_id`) REFERENCES `company_managers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_managers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_managers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `occupation` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `nationality_id` int unsigned NOT NULL,
  `identification` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_managers_company_id_foreign` (`company_id`),
  KEY `company_managers_nationality_id_foreign` (`nationality_id`),
  CONSTRAINT `company_managers_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `company_managers_nationality_id_foreign` FOREIGN KEY (`nationality_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `company_types_key_unique` (`key`),
  KEY `company_types_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_conversation_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_conversation_attachments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `complaint_conversation_id` int unsigned NOT NULL,
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_conversation_attachments_complaint_conversation_id` (`complaint_conversation_id`),
  CONSTRAINT `complaint_conversation_attachments_complaint_conversation_id` FOREIGN KEY (`complaint_conversation_id`) REFERENCES `complaint_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_conversations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_conversations_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_conversations_user_id_foreign` (`user_id`),
  CONSTRAINT `complaint_conversations_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaint_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `complaint_id` int unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `status` enum('0','4','2','3','6','5','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_logs_user_id_foreign` (`user_id`),
  KEY `complaint_logs_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_logs_role_id_foreign` (`role_id`),
  CONSTRAINT `complaint_logs_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaint_logs_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaint_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `complaint_id` int unsigned NOT NULL,
  `rate` enum('1','2','3','4','5') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '1',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_rates_user_id_foreign` (`user_id`),
  KEY `complaint_rates_complaint_id_foreign` (`complaint_id`),
  CONSTRAINT `complaint_rates_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaint_rates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `subject_id` int unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('0','4','2','3','6','5','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaints_number_unique` (`number`),
  KEY `complaints_user_id_foreign` (`user_id`),
  KEY `complaints_subject_id_foreign` (`subject_id`),
  KEY `complaints_role_id_foreign` (`role_id`),
  CONSTRAINT `complaints_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaints_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `contact_request_subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contact_branch_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_branch_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `branch_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_branch_details_branch_type_branch_id_index` (`branch_type`,`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contact_reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_reminders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `model_id` int unsigned DEFAULT NULL,
  `admin_application_id` int unsigned DEFAULT NULL,
  `contact_time` timestamp NULL DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `model` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Application',
  `recipient_application_id` int unsigned DEFAULT NULL,
  `status` enum('-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_reminders_user_application_id_foreign` (`model_id`),
  KEY `contact_reminders_admin_application_id_foreign` (`admin_application_id`),
  KEY `contact_reminders_recipient_application_id_foreign` (`recipient_application_id`),
  CONSTRAINT `contact_reminders_admin_application_id_foreign` FOREIGN KEY (`admin_application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contact_reminders_recipient_application_id_foreign` FOREIGN KEY (`recipient_application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contact_request_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_request_subjects` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `subject` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `types` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_requests_subjects_subject_index` (`subject`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contact_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `contact_request_subject_id` int unsigned DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `contact_time` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `assigned_user_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_requests_contact_request_subject_id_foreign` (`contact_request_subject_id`),
  KEY `contact_requests_country_id_foreign` (`country_id`),
  KEY `contact_requests_assigned_user_id_foreign` (`assigned_user_id`),
  CONSTRAINT `contact_requests_assigned_user_id_foreign` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `contact_requests_contact_request_subject_id_foreign` FOREIGN KEY (`contact_request_subject_id`) REFERENCES `contact_request_subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contact_requests_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `gender_id` int unsigned DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `citizenship_id` int unsigned DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `passport_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `profile_pic` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `pref_lang` int unsigned DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `comment` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `country` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `rate` int DEFAULT NULL,
  `contact_category` enum('individual','broker','ib') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `assigned_user_id` int unsigned DEFAULT NULL,
  `channels` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `social_links` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `company_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `company_size` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `equity` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `website_url` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `capital` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `license_type_legal_status` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `gm_info` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `ceo_info` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `sales_manager_info` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `sales_executive_info` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `main_specialty` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `bio` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `followers_count` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `engagement` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contacts_country_id_foreign` (`country_id`),
  KEY `contacts_citizenship_id_foreign` (`citizenship_id`),
  KEY `contacts_pref_lang_foreign` (`pref_lang`),
  KEY `contacts_user_id_foreign` (`user_id`),
  KEY `contacts_assigned_user_id_foreign` (`assigned_user_id`),
  KEY `contacts_gender_id_foreign` (`gender_id`),
  CONSTRAINT `contacts_assigned_user_id_foreign` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `contacts_citizenship_id_foreign` FOREIGN KEY (`citizenship_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contacts_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contacts_gender_id_foreign` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contacts_pref_lang_foreign` FOREIGN KEY (`pref_lang`) REFERENCES `languages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contracts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `instrument_id` int unsigned NOT NULL,
  `account_type_id` bigint unsigned DEFAULT NULL,
  `offer_account_type_id` int unsigned DEFAULT NULL,
  `sector` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `aum` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `contract_size` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `commission` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `margin` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `margin_call` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `spread` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `order_level` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `minimum_fluctuation` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trading_months` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trading_days` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trading_hours` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `execution` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'spot',
  `country_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `tick_price` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `listed_companies` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contracts_country_id_index` (`country_id`),
  KEY `contracts_instrument_id_foreign` (`instrument_id`),
  KEY `contracts_offer_account_type_id_foreign` (`offer_account_type_id`),
  KEY `contracts_account_type_id_foreign` (`account_type_id`),
  CONSTRAINT `contracts_account_type_id_foreign` FOREIGN KEY (`account_type_id`) REFERENCES `account_types` (`id`),
  CONSTRAINT `contracts_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `contracts_offer_account_type_id_foreign` FOREIGN KEY (`offer_account_type_id`) REFERENCES `offer_account_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `convers_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `convers_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `convers_accounts_phone_number_unique` (`phone_number`),
  KEY `convers_accounts_application_id_foreign` (`application_id`),
  CONSTRAINT `convers_accounts_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `convers_chat_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `convers_chat_conversations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `cid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `uid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `typ` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bot` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_app_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `convers_chat_conversations_client_app_id_foreign` (`client_app_id`),
  CONSTRAINT `convers_chat_conversations_client_app_id_foreign` FOREIGN KEY (`client_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `convers_chats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `convers_chats` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `convers_chat_conversation_id` int unsigned DEFAULT NULL,
  `msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `aid` bigint unsigned DEFAULT NULL,
  `agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agentemail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `convers_account_id` int unsigned DEFAULT NULL,
  `dt` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `convers_chats_convers_chat_conversation_id_foreign` (`convers_chat_conversation_id`),
  KEY `convers_chats_convers_account_id_foreign` (`convers_account_id`),
  CONSTRAINT `convers_chats_convers_account_id_foreign` FOREIGN KEY (`convers_account_id`) REFERENCES `convers_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `convers_chats_convers_chat_conversation_id_foreign` FOREIGN KEY (`convers_chat_conversation_id`) REFERENCES `convers_chat_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `corporate_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `corporate_events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_category_id` int unsigned NOT NULL,
  `instrument_id` int unsigned NOT NULL,
  `status` tinyint(1) NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `distribution_date` date DEFAULT NULL,
  `notes` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `corporate_events_product_category_id_foreign` (`product_category_id`),
  KEY `corporate_events_instrument_id_foreign` (`instrument_id`),
  CONSTRAINT `corporate_events_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `corporate_events_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `nationality` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `nationality_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `iso_country_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `phone_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `mt_region` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `region` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `timezone_id` int unsigned DEFAULT NULL,
  `sms_sender_name` tinyint(1) NOT NULL DEFAULT '1',
  `websites` json DEFAULT NULL,
  `nationalities_websites` json DEFAULT NULL,
  `otp_verification_channels` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `countries_timezone_id_foreign` (`timezone_id`),
  KEY `countries_country_code_index` (`country_code`),
  KEY `countries_deleted_at_index` (`deleted_at`),
  CONSTRAINT `countries_timezone_id_foreign` FOREIGN KEY (`timezone_id`) REFERENCES `timezones` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `country_entity_risk_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `country_entity_risk_levels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int unsigned DEFAULT NULL,
  `affiliate_website_id` int unsigned NOT NULL,
  `risk_level` enum('1','2','3','4','5') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `country_entity_risk_levels_country_id_foreign` (`country_id`),
  KEY `country_entity_risk_levels_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `country_entity_risk_levels_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `country_entity_risk_levels_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `covering_mt_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `covering_mt_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `covered_mt_account_id` int unsigned NOT NULL,
  `covering_mt_account_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `covering_mt_accounts_covered_mt_account_id_foreign` (`covered_mt_account_id`),
  KEY `covering_mt_accounts_covering_mt_account_id_foreign` (`covering_mt_account_id`),
  CONSTRAINT `covering_mt_accounts_covered_mt_account_id_foreign` FOREIGN KEY (`covered_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `covering_mt_accounts_covering_mt_account_id_foreign` FOREIGN KEY (`covering_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `covering_symbols`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `covering_symbols` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `covering_mt_account_id` int unsigned NOT NULL,
  `fifty_covered_symbol_ids` json DEFAULT NULL,
  `excluded_symbol_ids` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `covering_symbols_covering_mt_account_id_foreign` (`covering_mt_account_id`),
  CONSTRAINT `covering_symbols_covering_mt_account_id_foreign` FOREIGN KEY (`covering_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cron_job_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cron_job_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `command` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payload` json DEFAULT NULL,
  `execution_time` datetime NOT NULL DEFAULT '2022-11-08 10:18:31',
  `status` enum('completed','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'failed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cronjob_configurations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cronjob_configurations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `command` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `schedule` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crypto_internal_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crypto_internal_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `executed_by` int unsigned DEFAULT NULL,
  `type` enum('funding','internal-transfer','swaps','settlements') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `from` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tx_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_gateway_id` int unsigned DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `crypto_internal_transactions_executed_by_foreign` (`executed_by`),
  KEY `crypto_internal_transactions_payment_gateway_id_foreign` (`payment_gateway_id`),
  CONSTRAINT `crypto_internal_transactions_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `crypto_internal_transactions_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `currency` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `is_walletable` tinyint(1) NOT NULL DEFAULT '0',
  `change_wallet_currency` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `currency_code_index` (`code`),
  KEY `currencies_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `daily_app_wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daily_app_wallets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_wallet_id` int unsigned NOT NULL,
  `balance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '00.00',
  `currency_id` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `daily_app_wallets_app_wallet_id_foreign` (`app_wallet_id`),
  KEY `daily_app_wallets_currency_id_foreign` (`currency_id`),
  KEY `daily_app_wallets_created_at_balance_index` (`created_at`,`balance`),
  KEY `daily_app_wallets_created_at_index` (`created_at`),
  CONSTRAINT `daily_app_wallets_app_wallet_id_foreign` FOREIGN KEY (`app_wallet_id`) REFERENCES `app_wallets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `daily_app_wallets_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `disable_application_feature_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disable_application_feature_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `disable_application_feature_types_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `disable_application_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disable_application_features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `app_feature_type_id` int unsigned NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `executed_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `disable_application_features_application_id_foreign` (`application_id`),
  KEY `disable_application_features_app_feature_type_id_foreign` (`app_feature_type_id`),
  KEY `disable_application_features_executed_by_foreign` (`executed_by`),
  CONSTRAINT `disable_application_features_app_feature_type_id_foreign` FOREIGN KEY (`app_feature_type_id`) REFERENCES `disable_application_feature_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `disable_application_features_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `disable_application_features_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `disabled_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `disabled_applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `application_status_tag_id` int unsigned DEFAULT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `token_expires_at` timestamp NULL DEFAULT NULL,
  `token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `disabled_applications_application_id_foreign` (`application_id`),
  KEY `disabled_applications_application_status_tag_id_foreign` (`application_status_tag_id`),
  KEY `disabled_applications_deleted_at_index` (`deleted_at`),
  CONSTRAINT `disabled_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `disabled_applications_application_status_tag_id_foreign` FOREIGN KEY (`application_status_tag_id`) REFERENCES `application_status_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_types_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamic_email_contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamic_email_contents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `content` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `mjml` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `template_id` bigint unsigned DEFAULT NULL,
  `mail_key_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dynamic_email_contents_mail_key_id_unique` (`mail_key_id`),
  KEY `dynamic_email_contents_template_id_foreign` (`template_id`),
  CONSTRAINT `dynamic_email_contents_mail_key_id_foreign` FOREIGN KEY (`mail_key_id`) REFERENCES `dynamic_email_keys` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dynamic_email_contents_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `dynamic_email_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamic_email_key_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamic_email_key_tag` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dynamic_email_key_tag_key_id_tag_id_unique` (`key_id`,`tag_id`),
  KEY `dynamic_email_key_tag_tag_id_foreign` (`tag_id`),
  CONSTRAINT `dynamic_email_key_tag_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `dynamic_email_keys` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dynamic_email_key_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `dynamic_email_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamic_email_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamic_email_keys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dynamic_email_keys_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamic_email_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamic_email_tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dynamic_email_tags_tag_unique` (`tag`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamic_email_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamic_email_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `banner_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `educational_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `experience_level` enum('beginner','intermediate','expert') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `reding_time` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `overview` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `outcome` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `educational_material_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_material_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `educational_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_materials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `educational_material_category_id` int unsigned NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `link` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `educational_materials_educational_material_category_id_foreign` (`educational_material_category_id`),
  CONSTRAINT `educational_materials_educational_material_category_id_foreign` FOREIGN KEY (`educational_material_category_id`) REFERENCES `educational_material_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `email_tag_sub_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_tag_sub_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email_tag_id` int unsigned NOT NULL,
  `model_id` int unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_tag_sub_types_email_tag_id_foreign` (`email_tag_id`),
  KEY `email_tag_sub_types_sub_type_id_foreign` (`model_id`),
  KEY `email_tag_sub_types_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `email_tag_sub_types_email_tag_id_foreign` FOREIGN KEY (`email_tag_id`) REFERENCES `email_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `email_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites_ids` json NOT NULL,
  `department_ids` json DEFAULT NULL,
  `text` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_tags_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `error_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `error_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `table_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `url` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `error` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `file` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `line` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `request` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `debug` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `error_logs_user_id_foreign` (`user_id`),
  KEY `error_logs_application_id_foreign` (`application_id`),
  CONSTRAINT `error_logs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `error_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `event_logger`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_logger` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reference_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `details` json DEFAULT NULL,
  `last_run_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `exchangers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exchangers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `alias` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `contact_details` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exchangers_application_id_foreign` (`application_id`),
  CONSTRAINT `exchangers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expo_campaign_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expo_campaign_leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `expo_campaign_slot_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expo_campaign_leads_expo_campaign_slot_id_foreign` (`expo_campaign_slot_id`),
  CONSTRAINT `expo_campaign_leads_expo_campaign_slot_id_foreign` FOREIGN KEY (`expo_campaign_slot_id`) REFERENCES `expo_campaign_slots` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expo_campaign_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expo_campaign_slots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `expo_campaign_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expo_campaign_slots_expo_campaign_id_foreign` (`expo_campaign_id`),
  CONSTRAINT `expo_campaign_slots_expo_campaign_id_foreign` FOREIGN KEY (`expo_campaign_id`) REFERENCES `expo_campaigns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expo_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expo_campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `max_capacity_per_slot` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expo_campaigns_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `facebook_leads_forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facebook_leads_forms` (
  `form_id` bigint unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `leads_count` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `previous_leads_count` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`form_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `faq_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order_cat` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `answer` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `faq_category_id` int unsigned DEFAULT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_faq_category_id_foreign` (`faq_category_id`),
  KEY `faqs_deleted_at_index` (`deleted_at`),
  CONSTRAINT `faqs_faq_category_id_foreign` FOREIGN KEY (`faq_category_id`) REFERENCES `faq_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flag_pers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flag_pers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `entity_id` int unsigned DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `payment_gateway_id` int unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flag_pers_entity_id_foreign` (`entity_id`),
  KEY `flag_pers_country_id_foreign` (`country_id`),
  KEY `flag_pers_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `flag_pers_executed_by_foreign` (`executed_by`),
  CONSTRAINT `flag_pers_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flag_pers_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flag_pers_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flag_pers_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flag_type_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flag_type_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_user_id` int unsigned DEFAULT NULL,
  `flag_type_id` bigint unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` tinyint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flag_type_logs_flag_type_id_foreign` (`flag_type_id`),
  KEY `flag_type_logs_admin_user_id_foreign` (`admin_user_id`),
  KEY `flag_type_logs_model_type_model_id_index` (`model_type`,`model_id`),
  CONSTRAINT `flag_type_logs_admin_user_id_foreign` FOREIGN KEY (`admin_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flag_type_logs_flag_type_id_foreign` FOREIGN KEY (`flag_type_id`) REFERENCES `flag_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flag_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flag_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_user_id` int unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` tinyint DEFAULT NULL,
  `all_client` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flag_types_admin_user_id_foreign` (`admin_user_id`),
  KEY `flag_types_model_type_model_id_index` (`model_type`,`model_id`),
  CONSTRAINT `flag_types_admin_user_id_foreign` FOREIGN KEY (`admin_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `genders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `genders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `glossary_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `glossary_terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `term` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `definition` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `glossary_terms_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_tag_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_tag_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `group_tag_id` int unsigned NOT NULL,
  `group_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `group_tag_categories_group_tag_id_foreign` (`group_tag_id`),
  KEY `group_tag_categories_group_id_foreign` (`group_id`),
  CONSTRAINT `group_tag_categories_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `group_tag_categories_group_tag_id_foreign` FOREIGN KEY (`group_tag_id`) REFERENCES `group_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hidden_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hidden_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hidden_transactions_transaction_id_unique` (`transaction_id`),
  KEY `hidden_transactions_deleted_at_index` (`deleted_at`),
  CONSTRAINT `hidden_transactions_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ib_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ib_codes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` smallint NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ib_codes_application_id_foreign` (`application_id`),
  KEY `ib_codes_trading_platform_id_foreign` (`trading_platform_id`),
  CONSTRAINT `ib_codes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ib_codes_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ib_offer_scenario_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ib_offer_scenario_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `app_offer_id` int unsigned NOT NULL,
  `parent_app_id` int unsigned DEFAULT NULL,
  `offer_scenario_detail_id` int unsigned DEFAULT NULL,
  `offer_scenario_id` int unsigned DEFAULT NULL,
  `ib_commission` double DEFAULT '0',
  `agent_category_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ib_offer_config_details_app_offer_id_foreign` (`app_offer_id`),
  KEY `ib_offer_config_details_parent_app_id_foreign` (`parent_app_id`),
  KEY `ib_offer_scenario_details_agent_category_id_foreign` (`agent_category_id`),
  KEY `ib_offer_scenario_details_offer_scenario_id_foreign` (`offer_scenario_id`),
  KEY `ib_offer_scenario_details_offer_scenario_detail_id_foreign` (`offer_scenario_detail_id`),
  CONSTRAINT `ib_offer_config_details_app_offer_id_foreign` FOREIGN KEY (`app_offer_id`) REFERENCES `app_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ib_offer_config_details_parent_app_id_foreign` FOREIGN KEY (`parent_app_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ib_offer_scenario_details_agent_category_id_foreign` FOREIGN KEY (`agent_category_id`) REFERENCES `agent_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ib_offer_scenario_details_offer_scenario_detail_id_foreign` FOREIGN KEY (`offer_scenario_detail_id`) REFERENCES `offer_scenario_details` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ib_offer_scenario_details_offer_scenario_id_foreign` FOREIGN KEY (`offer_scenario_id`) REFERENCES `offer_scenarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ib_offer_scenarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ib_offer_scenarios` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `offer_scenario_id` int unsigned DEFAULT NULL,
  `app_offer_id` int unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ib_offer_scenarios_offer_scenario_id_foreign` (`offer_scenario_id`),
  KEY `ib_offer_scenarios_app_offer_id_foreign` (`app_offer_id`),
  CONSTRAINT `ib_offer_scenarios_app_offer_id_foreign` FOREIGN KEY (`app_offer_id`) REFERENCES `app_offers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ib_offer_scenarios_offer_scenario_id_foreign` FOREIGN KEY (`offer_scenario_id`) REFERENCES `offer_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ib_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ib_offers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `mt_account_id` int unsigned DEFAULT NULL,
  `offer_document` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `accounts_limit` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ib_offers_application_id_foreign` (`application_id`),
  KEY `ib_offers_mt_account_id_foreign` (`mt_account_id`),
  CONSTRAINT `ib_offers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ib_offers_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `index_dividends`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `index_dividends` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `instrument_id` int unsigned NOT NULL,
  `amount` double(8,2) NOT NULL,
  `distribution_date` date DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `index_dividends_instrument_id_foreign` (`instrument_id`),
  CONSTRAINT `index_dividends_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `institutional_contact_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institutional_contact_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `services` json NOT NULL,
  `company_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_website` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `assigned_user_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `institutional_contact_requests_country_id_foreign` (`country_id`),
  KEY `institutional_contact_requests_assigned_user_id_foreign` (`assigned_user_id`),
  CONSTRAINT `institutional_contact_requests_assigned_user_id_foreign` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `institutional_contact_requests_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `institutional_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institutional_services` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instrument_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instrument_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instrument_category_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instrument_category_tiers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `instrument_category_id` bigint unsigned NOT NULL,
  `volume_from` double(8,2) NOT NULL,
  `volume_to` double(8,2) NOT NULL,
  `max_leverage` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `instrument_category_tiers_instrument_category_id_foreign` (`instrument_category_id`),
  CONSTRAINT `instrument_category_tiers_instrument_category_id_foreign` FOREIGN KEY (`instrument_category_id`) REFERENCES `instrument_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instruments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instruments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `symbol` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `product_category_id` int unsigned NOT NULL,
  `instrument_category_id` bigint unsigned DEFAULT NULL,
  `stop_level` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `digits` int NOT NULL DEFAULT '0',
  `icon` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `instruments_product_category_id_foreign` (`product_category_id`),
  KEY `instruments_instrument_category_id_foreign` (`instrument_category_id`),
  CONSTRAINT `instruments_instrument_category_id_foreign` FOREIGN KEY (`instrument_category_id`) REFERENCES `instrument_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `instruments_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `internal_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internal_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `event_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internal_events_application_id_foreign` (`application_id`),
  CONSTRAINT `internal_events_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `internal_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internal_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `status` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internal_notifications_from_date_index` (`from_date`),
  KEY `internal_notifications_to_date_index` (`to_date`),
  KEY `internal_notifications_status_index` (`status`),
  KEY `internal_notifications_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `internal_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internal_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int unsigned NOT NULL,
  `order_type_id` int unsigned NOT NULL,
  `status` enum('-1','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internal_requests_role_id_foreign` (`role_id`),
  KEY `internal_requests_order_type_id_foreign` (`order_type_id`),
  CONSTRAINT `internal_requests_order_type_id_foreign` FOREIGN KEY (`order_type_id`) REFERENCES `order_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `internal_requests_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_positions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_positions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `attempts` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`),
  KEY `jobs_reserved_at_index` (`reserved_at`),
  KEY `jobs_available_at_index` (`available_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kyc_questionnaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kyc_questionnaire` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `affiliate_website_id` int unsigned NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `has_answer` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_required` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `politically_person_questions_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `politically_person_questions_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kyc_questionnaire_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kyc_questionnaire_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `kyc_questionnaire_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `politically_question_answer` (`kyc_questionnaire_id`),
  CONSTRAINT `politically_question_answer` FOREIGN KEY (`kyc_questionnaire_id`) REFERENCES `kyc_questionnaire` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `abbreviation` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `direction` enum('ltr','rtl') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `countable` json DEFAULT NULL,
  `country_ids` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `languages_deleted_at_index` (`deleted_at`),
  KEY `languages_abbreviation_index` (`abbreviation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mail_notifiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mail_notifiers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `app_types` json DEFAULT NULL,
  `payment_gateways` json DEFAULT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
  `filters` json DEFAULT NULL,
  `target` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '0',
  `sent` smallint unsigned DEFAULT '0',
  `has_notified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mail_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mail_templates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `text` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mail_templates_user_id_foreign` (`user_id`),
  CONSTRAINT `mail_templates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `manaf_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manaf_activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `manaf_activity_logs_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `manaf_activity_logs_model_type_index` (`model_type`),
  KEY `manaf_activity_logs_action_index` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `manaf_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manaf_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned DEFAULT NULL,
  `manaf_application_id` int unsigned NOT NULL,
  `individual_kyc_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `manaf_applications_application_id_foreign` (`application_id`),
  CONSTRAINT `manaf_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `manaf_bank_account_lookups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manaf_bank_account_lookups` (
  `id` bigint unsigned NOT NULL,
  `manaf_bank_account_id` bigint unsigned NOT NULL,
  `manaf_bank_lookup_id` bigint unsigned NOT NULL,
  `account_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `iban` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `currency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'JOD',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `manaf_bank_account_lookups_manaf_bank_lookup_id_foreign` (`manaf_bank_lookup_id`),
  CONSTRAINT `manaf_bank_account_lookups_manaf_bank_lookup_id_foreign` FOREIGN KEY (`manaf_bank_lookup_id`) REFERENCES `manaf_bank_lookups` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `manaf_bank_lookups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manaf_bank_lookups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `manaf_bank_id` bigint unsigned NOT NULL,
  `bank_name_en` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bank_name_ar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bank_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `marital_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marital_statuses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `market_report_instruments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `market_report_instruments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `market_report_id` int unsigned NOT NULL,
  `instrument_id` int unsigned DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `fundamental` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `outlook` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `technical_analysis` json DEFAULT NULL,
  `outlook_analysis` json DEFAULT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `close_price` double DEFAULT NULL,
  `low_price` double DEFAULT NULL,
  `high_price` double DEFAULT NULL,
  `price_now` double DEFAULT NULL,
  `support_level` double DEFAULT NULL,
  `image` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trend` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `columns` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `market_report_instruments_market_report_id_foreign` (`market_report_id`),
  KEY `market_report_instruments_instrument_id_foreign` (`instrument_id`),
  CONSTRAINT `market_report_instruments_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `market_report_instruments_market_report_id_foreign` FOREIGN KEY (`market_report_id`) REFERENCES `market_reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `market_report_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `market_report_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `multi_section` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `mailable` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `market_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `market_reports` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `email_sent` tinyint(1) NOT NULL DEFAULT '0',
  `contents` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sub_contents` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `report_date` date DEFAULT NULL,
  `market_report_type_id` int unsigned NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `market_reports_market_report_type_id_foreign` (`market_report_type_id`),
  CONSTRAINT `market_reports_market_report_type_id_foreign` FOREIGN KEY (`market_report_type_id`) REFERENCES `market_report_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `marketing_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marketing_materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `material_category_id` bigint unsigned NOT NULL,
  `material_dimension_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `marketing_materials_material_category_id_foreign` (`material_category_id`),
  KEY `marketing_materials_material_dimension_id_foreign` (`material_dimension_id`),
  CONSTRAINT `marketing_materials_material_category_id_foreign` FOREIGN KEY (`material_category_id`) REFERENCES `material_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `marketing_materials_material_dimension_id_foreign` FOREIGN KEY (`material_dimension_id`) REFERENCES `material_dimensions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `material_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `material_dimensions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_dimensions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `height` int NOT NULL,
  `width` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_allowed_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_allowed_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_action_allowed_roles_action_id_foreign` (`action_id`),
  KEY `meta_trader_action_allowed_roles_role_id_index` (`role_id`),
  CONSTRAINT `meta_trader_action_allowed_roles_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_action_allowed_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_approval_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_approval_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `order` int unsigned NOT NULL DEFAULT '0',
  `transaction_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_daily_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_monthly_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_yearly_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_action_approval_roles_action_id_foreign` (`action_id`),
  KEY `meta_trader_action_approval_roles_role_id_index` (`role_id`),
  CONSTRAINT `meta_trader_action_approval_roles_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_action_approval_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_approval_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_approval_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `transaction_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_daily_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_monthly_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transaction_yearly_limit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_action_approval_users_action_id_foreign` (`action_id`),
  KEY `meta_trader_action_approval_users_user_id_index` (`user_id`),
  CONSTRAINT `meta_trader_action_approval_users_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_action_approval_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_fallback_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_fallback_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meta_trader_action_fallback_roles_action_id_role_id_unique` (`action_id`,`role_id`),
  KEY `meta_trader_action_fallback_roles_role_id_index` (`role_id`),
  CONSTRAINT `meta_trader_action_fallback_roles_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_action_fallback_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_review_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_review_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_action_review_roles_action_id_foreign` (`action_id`),
  KEY `meta_trader_action_review_roles_role_id_index` (`role_id`),
  CONSTRAINT `meta_trader_action_review_roles_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_action_review_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_action_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_action_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_incremental` tinyint(1) NOT NULL DEFAULT '1',
  `operation_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meta_trader_action_types_slug_operation_id_unique` (`slug`,`operation_id`),
  KEY `meta_trader_action_types_operation_id_foreign` (`operation_id`),
  CONSTRAINT `meta_trader_action_types_operation_id_foreign` FOREIGN KEY (`operation_id`) REFERENCES `meta_trader_operations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_actions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `action_type_id` bigint unsigned NOT NULL,
  `required_fields` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'only_receiver',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meta_trader_actions_slug_action_type_id_unique` (`slug`,`action_type_id`),
  KEY `meta_trader_actions_action_type_id_foreign` (`action_type_id`),
  CONSTRAINT `meta_trader_actions_action_type_id_foreign` FOREIGN KEY (`action_type_id`) REFERENCES `meta_trader_action_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_operations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_operations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mt_code` smallint DEFAULT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meta_trader_operations_slug_trading_platform_id_unique` (`slug`,`trading_platform_id`),
  KEY `meta_trader_operations_trading_platform_id_foreign` (`trading_platform_id`),
  CONSTRAINT `meta_trader_operations_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_transaction_flows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_transaction_flows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `status` smallint NOT NULL DEFAULT '1',
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `flowable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `flowable_id` bigint unsigned NOT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_transaction_flows_transaction_id_foreign` (`transaction_id`),
  KEY `meta_trader_transaction_flows_user_id_foreign` (`user_id`),
  KEY `meta_trader_transaction_flows_flowable_type_flowable_id_index` (`flowable_type`,`flowable_id`),
  CONSTRAINT `meta_trader_transaction_flows_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `meta_trader_transactions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transaction_flows_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meta_trader_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meta_trader_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `sender_mt_account_id` int unsigned DEFAULT NULL,
  `rec_mt_account_id` int unsigned NOT NULL,
  `requested_by` int unsigned DEFAULT NULL,
  `req_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rec_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `req_currency_id` int unsigned DEFAULT NULL,
  `rec_currency_id` int unsigned DEFAULT NULL,
  `exchange_rate` decimal(5,5) DEFAULT NULL,
  `status` smallint NOT NULL DEFAULT '1',
  `executed_by` int unsigned DEFAULT NULL,
  `executed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_trader_transactions_action_id_foreign` (`action_id`),
  KEY `meta_trader_transactions_sender_mt_account_id_foreign` (`sender_mt_account_id`),
  KEY `meta_trader_transactions_rec_mt_account_id_foreign` (`rec_mt_account_id`),
  KEY `meta_trader_transactions_requested_by_foreign` (`requested_by`),
  KEY `meta_trader_transactions_req_currency_id_foreign` (`req_currency_id`),
  KEY `meta_trader_transactions_rec_currency_id_foreign` (`rec_currency_id`),
  KEY `meta_trader_transactions_executed_by_foreign` (`executed_by`),
  CONSTRAINT `meta_trader_transactions_action_id_foreign` FOREIGN KEY (`action_id`) REFERENCES `meta_trader_actions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_rec_currency_id_foreign` FOREIGN KEY (`rec_currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_rec_mt_account_id_foreign` FOREIGN KEY (`rec_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_req_currency_id_foreign` FOREIGN KEY (`req_currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `meta_trader_transactions_sender_mt_account_id_foreign` FOREIGN KEY (`sender_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `api_permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `api_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_account_mam_attacheds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_account_mam_attacheds` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned NOT NULL,
  `mam_account_id` int unsigned NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_account_mam_attacheds_mt_account_id_foreign` (`mt_account_id`),
  KEY `mt_account_mam_attacheds_mam_account_id_foreign` (`mam_account_id`),
  CONSTRAINT `mt_account_mam_attacheds_mam_account_id_foreign` FOREIGN KEY (`mam_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_account_mam_attacheds_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_account_mam_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_account_mam_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned NOT NULL,
  `frequency` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `commission_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `performance_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_account_mam_details_mt_account_id_foreign` (`mt_account_id`),
  CONSTRAINT `mt_account_mam_details_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_account_margin_calls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_account_margin_calls` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_account_margin_calls_mt_account_id_foreign` (`mt_account_id`),
  CONSTRAINT `mt_account_margin_calls_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `login` bigint NOT NULL,
  `application_id` int unsigned NOT NULL,
  `mt_group_id` int unsigned DEFAULT NULL,
  `send_reports` tinyint(1) NOT NULL,
  `label` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `hidden` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `disabled_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_accounts_application_id_foreign` (`application_id`),
  KEY `mt_accounts_mt_group_id_foreign` (`mt_group_id`),
  KEY `mt_accounts_login_index` (`login`),
  KEY `mt_accounts_deleted_at_index` (`deleted_at`),
  KEY `mt_accounts_disabled_at_index` (`disabled_at`),
  CONSTRAINT `mt_accounts_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_accounts_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_actions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `model_id` int unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email_tag_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_actions_user_id_foreign` (`user_id`),
  KEY `mt_actions_email_tag_id_foreign` (`email_tag_id`),
  CONSTRAINT `mt_actions_email_tag_id_foreign` FOREIGN KEY (`email_tag_id`) REFERENCES `email_tags` (`id`),
  CONSTRAINT `mt_actions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_agent_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_agent_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `restrictions` json DEFAULT NULL,
  `permissions` json DEFAULT NULL,
  `exception_app_ids` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `ib_restrictions` json DEFAULT NULL,
  `ib_permissions` json DEFAULT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `exception_group_ids` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_agent_restrictions_application_id_index` (`application_id`),
  CONSTRAINT `mt_agent_restrictions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_campaign_participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_campaign_participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned NOT NULL,
  `campaign_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `achievement_date` date NOT NULL,
  `is_winner` tinyint(1) NOT NULL DEFAULT '0',
  `winner_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `traded_lots` decimal(8,2) NOT NULL DEFAULT '0.00',
  `details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_campaign_participants_mt_account_id_foreign` (`mt_account_id`),
  CONSTRAINT `mt_campaign_participants_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_group_allocations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_group_allocations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_group_allocations_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_group_commissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_group_commissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_group_id` int unsigned NOT NULL,
  `referral` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `close_deal` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `follow_deal` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `manager` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_group_commissions_mt_group_id_foreign` (`mt_group_id`),
  CONSTRAINT `mt_group_commissions_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_group_forwards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_group_forwards` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `old_mt_group_id` int unsigned NOT NULL,
  `new_mt_group_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_group_forwards_old_mt_group_id_foreign` (`old_mt_group_id`),
  KEY `mt_group_forwards_new_mt_group_id_foreign` (`new_mt_group_id`),
  CONSTRAINT `mt_group_forwards_new_mt_group_id_foreign` FOREIGN KEY (`new_mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_group_forwards_old_mt_group_id_foreign` FOREIGN KEY (`old_mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_group_spec_swaps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_group_spec_swaps` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_group_spec_id` int unsigned NOT NULL,
  `symbol` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `grace_period` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `storage_fee` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_group_spec_swaps_mt_group_spec_id_foreign` (`mt_group_spec_id`),
  CONSTRAINT `mt_group_spec_swaps_mt_group_spec_id_foreign` FOREIGN KEY (`mt_group_spec_id`) REFERENCES `offer_account_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_groups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned DEFAULT NULL,
  `account_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `trading_server_id` bigint unsigned DEFAULT NULL,
  `currency_id` int unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `internal_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `notify_margin_call` tinyint(1) NOT NULL DEFAULT '1',
  `margin_level` int unsigned DEFAULT NULL,
  `margin_level_type` enum('percentage','fixed') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `notify_big_deposit` tinyint(1) NOT NULL DEFAULT '0',
  `mt_group_allocation_id` int unsigned DEFAULT NULL,
  `execution_type` enum('instant','request') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'instant',
  `upload_document` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `allow_change_leverage` smallint NOT NULL DEFAULT '0',
  `allow_leverage_on_reg` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `allow_swap_free_request` enum('1','0') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `default_on_register` tinyint(1) NOT NULL DEFAULT '0',
  `report_to_traction` tinyint(1) NOT NULL DEFAULT '0',
  `cashback` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `first_free_trader` tinyint(1) NOT NULL DEFAULT '0',
  `incentive` tinyint(1) NOT NULL DEFAULT '0',
  `zero_risk_free_cutoff_date` date DEFAULT NULL,
  `leverages` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `balances` json DEFAULT NULL,
  `default_balance` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `default_leverage` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '100',
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `covering_login` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sync_accounts` tinyint(1) NOT NULL DEFAULT '1',
  `disable_inactive` tinyint DEFAULT '1',
  `limit_account_count` enum('1','0') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `ib_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '1: Active, 0: Inactive',
  `enabled_for` tinyint NOT NULL DEFAULT '3' COMMENT '1: Web, 2: Mobile App, 3: All',
  `classification` enum('retail','wholesales','testing') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'retail',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `mt_group_spec_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_groups_mt_account_id_foreign` (`mt_account_id`),
  KEY `mt_groups_trading_platform_id_foreign` (`trading_platform_id`),
  KEY `mt_groups_currency_id_foreign` (`currency_id`),
  KEY `mt_groups_mt_group_spec_id_foreign` (`mt_group_spec_id`),
  KEY `mt_groups_name_index` (`name`),
  KEY `mt_groups_mt_group_allocation_id_foreign` (`mt_group_allocation_id`),
  KEY `mt_groups_account_type_index` (`account_type`),
  KEY `mt_groups_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `mt_groups_trading_server_id_foreign` (`trading_server_id`),
  KEY `mt_groups_deleted_at_index` (`deleted_at`),
  KEY `mt_groups_enabled_for_index` (`enabled_for`),
  KEY `mt_groups_first_free_trader_index` (`first_free_trader`),
  KEY `mt_groups_zero_risk_free_cutoff_date_index` (`zero_risk_free_cutoff_date`),
  CONSTRAINT `mt_groups_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_mt_group_allocation_id_foreign` FOREIGN KEY (`mt_group_allocation_id`) REFERENCES `mt_group_allocations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_mt_group_spec_id_foreign` FOREIGN KEY (`mt_group_spec_id`) REFERENCES `offer_account_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_trading_server_id_foreign` FOREIGN KEY (`trading_server_id`) REFERENCES `trading_servers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_groups_shared`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_groups_shared` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_account_id` int unsigned DEFAULT NULL,
  `mt_group_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_groups_shared_mt_account_id_foreign` (`mt_account_id`),
  KEY `mt_groups_shared_mt_group_id_foreign` (`mt_group_id`),
  KEY `mt_groups_shared_application_id_foreign` (`application_id`),
  KEY `mt_groups_shared_deleted_at_index` (`deleted_at`),
  CONSTRAINT `mt_groups_shared_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_shared_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mt_groups_shared_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mt_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mt_tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `new_license_confirmations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `new_license_confirmations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `new_license_confirmations_user_id_foreign` (`user_id`),
  CONSTRAINT `new_license_confirmations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `text` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `language` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `url` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `main_image` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `published` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `website` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FULLTEXT KEY `fulltext_index` (`title`,`text`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `newsrooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsrooms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `article_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notified_frozen_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notified_frozen_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notified_frozen_applications_application_id_foreign` (`application_id`),
  CONSTRAINT `notified_frozen_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_auth_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_client_config_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_client_config_keys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `oauth_client_config_keys_slug_unique` (`slug`),
  KEY `oauth_client_config_keys_group_index` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_client_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_client_configs` (
  `oauth_client_id` bigint unsigned NOT NULL,
  `key_id` bigint unsigned NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  KEY `oauth_client_configs_key_id_foreign` (`key_id`),
  KEY `oauth_client_configs_oauth_client_id_foreign` (`oauth_client_id`),
  CONSTRAINT `oauth_client_configs_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `oauth_client_config_keys` (`id`) ON DELETE CASCADE,
  CONSTRAINT `oauth_client_configs_oauth_client_id_foreign` FOREIGN KEY (`oauth_client_id`) REFERENCES `oauth_clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whitelisted_ips` json DEFAULT NULL,
  `public_key` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `private_key` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `provider` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_personal_access_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_refresh_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `odoo_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odoo_companies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `odoo_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `regulation_entity_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `odoo_companies_regulation_entity_id_odoo_id_unique` (`regulation_entity_id`,`odoo_id`),
  CONSTRAINT `odoo_companies_regulation_entity_id_foreign` FOREIGN KEY (`regulation_entity_id`) REFERENCES `regulation_entities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `odoo_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odoo_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `odoo_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `odoo_contacts_model_id_model_type_unique` (`model_id`,`model_type`),
  KEY `odoo_contacts_model_type_model_id_index` (`model_type`,`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `odoo_currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odoo_currencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `odoo_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `currency_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `odoo_currencies_currency_id_odoo_id_unique` (`currency_id`,`odoo_id`),
  CONSTRAINT `odoo_currencies_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `odoo_payment_gateways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odoo_payment_gateways` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `odoo_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `odoo_currency_id` bigint unsigned NOT NULL,
  `odoo_company_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `is_ready` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `odoo_payment_gateways_odoo_id_unique` (`odoo_id`),
  KEY `odoo_payment_gateways_odoo_currency_id_foreign` (`odoo_currency_id`),
  KEY `odoo_payment_gateways_odoo_company_id_foreign` (`odoo_company_id`),
  KEY `odoo_payment_gateways_model_type_model_id_index` (`model_type`,`model_id`),
  CONSTRAINT `odoo_payment_gateways_odoo_company_id_foreign` FOREIGN KEY (`odoo_company_id`) REFERENCES `odoo_companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `odoo_payment_gateways_odoo_currency_id_foreign` FOREIGN KEY (`odoo_currency_id`) REFERENCES `odoo_currencies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `odoo_transaction_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odoo_transaction_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `odoo_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `transaction_type_id` int unsigned NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `odoo_transaction_types_odoo_id_transaction_type_id_unique` (`odoo_id`,`transaction_type_id`),
  KEY `odoo_transaction_types_transaction_type_id_foreign` (`transaction_type_id`),
  CONSTRAINT `odoo_transaction_types_transaction_type_id_foreign` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_account_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_account_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `account_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `account_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `internal_account_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `min_deposit` double(8,2) NOT NULL,
  `currencies` json NOT NULL,
  `spread_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `trading_platform_ids` json NOT NULL,
  `products` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `commissions` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0.00',
  `commissions_future` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0.00',
  `min_lot_size` double unsigned NOT NULL,
  `leverage` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ea_allowed` tinyint(1) NOT NULL,
  `hedg_allowed` tinyint(1) NOT NULL,
  `change_leverage_allowed` tinyint NOT NULL DEFAULT '0',
  `neg_balance_protection` tinyint(1) NOT NULL,
  `swap_free` tinyint(1) DEFAULT NULL,
  `stop_level` int NOT NULL,
  `authorized_regions` json DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `featured` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `offerable` tinyint NOT NULL DEFAULT '0',
  `classification` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `brief` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mt_group_specs_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `mt_group_specs_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_scenario_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_scenario_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `security_id` int unsigned DEFAULT NULL,
  `symbol_id` int unsigned DEFAULT NULL,
  `markup` double DEFAULT '0',
  `lp` double DEFAULT '0',
  `max_commission` double DEFAULT '0',
  `values_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `offer_scenario_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offer_config_details_security_id_foreign` (`security_id`),
  KEY `offer_config_details_symbol_id_foreign` (`symbol_id`),
  KEY `offer_scenario_details_offer_scenario_id_foreign` (`offer_scenario_id`),
  CONSTRAINT `offer_config_details_security_id_foreign` FOREIGN KEY (`security_id`) REFERENCES `securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offer_config_details_symbol_id_foreign` FOREIGN KEY (`symbol_id`) REFERENCES `symbols` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offer_scenario_details_offer_scenario_id_foreign` FOREIGN KEY (`offer_scenario_id`) REFERENCES `offer_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_scenario_group_application`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_scenario_group_application` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `offer_scenario_group_id` int unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offer_scenario_group_application_application_id_foreign` (`application_id`),
  KEY `offer_scenario_group_application_offer_scenario_group_id_foreign` (`offer_scenario_group_id`),
  CONSTRAINT `offer_scenario_group_application_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offer_scenario_group_application_offer_scenario_group_id_foreign` FOREIGN KEY (`offer_scenario_group_id`) REFERENCES `offer_scenario_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_scenario_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_scenario_groups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `terms_id` int unsigned DEFAULT NULL,
  `custom_terms` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offer_scenario_groups_terms_id_foreign` (`terms_id`),
  CONSTRAINT `offer_scenario_groups_terms_id_foreign` FOREIGN KEY (`terms_id`) REFERENCES `offer_terms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_scenarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_scenarios` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `calculation_model` smallint NOT NULL DEFAULT '1',
  `currency_id` int unsigned DEFAULT NULL,
  `mt_group_id` int unsigned DEFAULT NULL,
  `offer_scenario_group_id` int unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offer_scenarios_offer_scenario_group_id_foreign` (`offer_scenario_group_id`),
  KEY `offer_scenarios_currency_id_foreign` (`currency_id`),
  KEY `offer_scenarios_mt_group_id_foreign` (`mt_group_id`),
  CONSTRAINT `offer_scenarios_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offer_scenarios_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offer_scenarios_offer_scenario_group_id_foreign` FOREIGN KEY (`offer_scenario_group_id`) REFERENCES `offer_scenario_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offer_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_terms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `text` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` smallint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `offers_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offers_config` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `offer_scenario_id` int unsigned NOT NULL,
  `currency_id` int unsigned NOT NULL,
  `status` smallint NOT NULL DEFAULT '1',
  `created_by` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offers_config_offer_scenario_id_foreign` (`offer_scenario_id`),
  KEY `offers_config_currency_id_foreign` (`currency_id`),
  KEY `offers_config_created_by_foreign` (`created_by`),
  CONSTRAINT `offers_config_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offers_config_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `offers_config_offer_scenario_id_foreign` FOREIGN KEY (`offer_scenario_id`) REFERENCES `offer_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `opportunity_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opportunity_options` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `active` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `comment_required` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `order_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `mt_account_id` int unsigned DEFAULT NULL,
  `role_id` int unsigned NOT NULL,
  `order_type_id` int unsigned NOT NULL,
  `status` enum('-2','-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `extra_data` json DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `email_tag_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_logs_order_id_foreign` (`order_id`),
  KEY `order_logs_user_id_foreign` (`user_id`),
  KEY `order_logs_application_id_foreign` (`application_id`),
  KEY `order_logs_mt_account_id_foreign` (`mt_account_id`),
  KEY `order_logs_role_id_index` (`role_id`),
  KEY `order_logs_executed_by_foreign` (`executed_by`),
  KEY `order_logs_order_type_id_foreign` (`order_type_id`),
  KEY `order_logs_email_tag_id_foreign` (`email_tag_id`),
  CONSTRAINT `order_logs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_logs_email_tag_id_foreign` FOREIGN KEY (`email_tag_id`) REFERENCES `email_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_logs_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_logs_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  CONSTRAINT `order_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_logs_order_type_id_foreign` FOREIGN KEY (`order_type_id`) REFERENCES `order_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_logs_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `order_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `order_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `cancelable` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_types_key_index` (`key`),
  KEY `order_types_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_type_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `role_id` int unsigned NOT NULL,
  `mt_account_id` int unsigned DEFAULT NULL,
  `status` enum('-2','-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `extra_data` json DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `email_tag_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_application_id_order_type_id_status_created_at_unique` (`application_id`,`order_type_id`,`status`,`created_at`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_application_id_foreign` (`application_id`),
  KEY `orders_mt_account_id_foreign` (`mt_account_id`),
  KEY `orders_role_id_index` (`role_id`),
  KEY `orders_executed_by_foreign` (`executed_by`),
  KEY `orders_order_type_id_foreign` (`order_type_id`),
  KEY `orders_email_tag_id_foreign` (`email_tag_id`),
  KEY `orders_deleted_at_index` (`deleted_at`),
  KEY `orders_status_index` (`status`),
  CONSTRAINT `orders_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_email_tag_id_foreign` FOREIGN KEY (`email_tag_id`) REFERENCES `email_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_order_type_id_foreign` FOREIGN KEY (`order_type_id`) REFERENCES `order_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `original_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `original_transactions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `rec_currency` int unsigned DEFAULT NULL,
  `rec_amount` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `wallet_balance_after_transaction` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `wallet_currency_after_transaction` int unsigned DEFAULT NULL,
  `exchange_rate` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `original_transactions_transaction_id_foreign` (`transaction_id`),
  KEY `original_transactions_rec_currency_foreign` (`rec_currency`),
  KEY `original_transactions_wallet_currency_after_transaction_foreign` (`wallet_currency_after_transaction`),
  CONSTRAINT `original_transactions_rec_currency_foreign` FOREIGN KEY (`rec_currency`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `original_transactions_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `original_transactions_wallet_currency_after_transaction_foreign` FOREIGN KEY (`wallet_currency_after_transaction`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `page_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_views` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `viewable_id` int unsigned NOT NULL,
  `viewable_type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `page_views_viewable_id_viewable_type_index` (`viewable_id`,`viewable_type`),
  KEY `page_views_user_id_foreign` (`user_id`),
  KEY `page_views_deleted_at_index` (`deleted_at`),
  CONSTRAINT `page_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `partnership_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partnership_leads` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `partnership_leads_user_id_foreign` (`user_id`),
  CONSTRAINT `partnership_leads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_gateway_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_gateway_configs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `payment_gateway_id` int unsigned NOT NULL,
  `affiliate_website_id` int unsigned NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_gateway_configs_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `payment_gateway_configs_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `payment_gateway_configs_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payment_gateway_configs_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_gateway_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_gateway_exceptions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `payment_gateway_id` int unsigned NOT NULL,
  `alternative_payment_id` int unsigned DEFAULT NULL,
  `country_id` int unsigned NOT NULL,
  `deposit_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `withdrawal_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `min_deposit` int DEFAULT NULL,
  `max_deposit` int DEFAULT NULL,
  `min_withdrawal` int DEFAULT NULL,
  `max_withdrawal` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_gateway_exceptions_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `payment_gateway_exceptions_country_id_foreign` (`country_id`),
  KEY `payment_gateway_exceptions_alternative_payment_id_foreign` (`alternative_payment_id`),
  CONSTRAINT `payment_gateway_exceptions_alternative_payment_id_foreign` FOREIGN KEY (`alternative_payment_id`) REFERENCES `payment_gateways` (`id`),
  CONSTRAINT `payment_gateway_exceptions_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payment_gateway_exceptions_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_gateway_withdrawal_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_gateway_withdrawal_limits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_gateway_id` int unsigned NOT NULL,
  `countries` json DEFAULT NULL,
  `limit_type` enum('amount','count') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `limit_interval` enum('daily','weekly','monthly') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `limit_value` decimal(15,5) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '1',
  `notify_on_limit_reached` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_gateway_withdrawal_limits_payment_gateway_id_foreign` (`payment_gateway_id`),
  CONSTRAINT `payment_gateway_withdrawal_limits_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_gateways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_gateways` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `alternative_payment_gateway_id` int unsigned DEFAULT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `min_deposit` int DEFAULT NULL,
  `max_deposit` int DEFAULT NULL,
  `min_withdrawal` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `max_withdrawal` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deposit_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `withdrawal_fees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `icon` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `withdrawal_icon` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `currencies` json NOT NULL,
  `wallet_currencies` json DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `countries_withdraw` json DEFAULT NULL,
  `allow_withdraw` tinyint(1) NOT NULL DEFAULT '0',
  `withdraw_require_otp` tinyint(1) NOT NULL DEFAULT '0',
  `withdraw_with_no_deposit` tinyint(1) NOT NULL DEFAULT '0',
  `withdraw_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `financeable` tinyint DEFAULT '1',
  `show_on_website` tinyint NOT NULL DEFAULT '1',
  `deposit_type` tinyint(1) NOT NULL DEFAULT '0',
  `require_verification` tinyint(1) NOT NULL DEFAULT '0',
  `deposit_execution_period` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `withdrawal_execution_period` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_gateways_alternative_payment_gateway_id_foreign` (`alternative_payment_gateway_id`),
  KEY `payment_gateways_slug_index` (`slug`),
  KEY `mt5_deals_allow_withdraw_index` (`allow_withdraw`),
  KEY `mt5_deals_financeable_index` (`financeable`),
  CONSTRAINT `payment_gateways_alternative_payment_gateway_id_foreign` FOREIGN KEY (`alternative_payment_gateway_id`) REFERENCES `payment_gateways` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_method_webhook_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_method_webhook_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_gateway_id` int unsigned DEFAULT NULL,
  `response` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_method_webhook_logs_payment_gateway_id_foreign` (`payment_gateway_id`),
  CONSTRAINT `payment_method_webhook_logs_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `permission` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `table` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `popular_instruments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `popular_instruments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `instrument_id` int unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `popular_instruments_instrument_id_unique` (`instrument_id`),
  CONSTRAINT `popular_instruments_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `parent_category_id` int unsigned DEFAULT NULL,
  `bg_icon` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `bg_banner` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `featured` tinyint(1) DEFAULT NULL,
  `order` int unsigned NOT NULL DEFAULT '0',
  `websites` json DEFAULT NULL,
  `theme` enum('white','light','dark') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'dark',
  `notes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `body_content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `footer_content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `product_categories_parent_category_id_foreign` (`parent_category_id`),
  CONSTRAINT `product_categories_parent_category_id_foreign` FOREIGN KEY (`parent_category_id`) REFERENCES `product_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `professionalisms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `professionalisms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `promotion_sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotion_sliders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `link` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `alignment` enum('left','center','right') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'center',
  `websites` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `app_types` json DEFAULT NULL,
  `order_type_id` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `brief_description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `terms_and_conditions` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email_banner` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `citizenship` json DEFAULT NULL,
  `excluded_citizenship` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `mt_groups` json DEFAULT NULL,
  `agent_app_ids` json DEFAULT NULL,
  `entity_id` int unsigned DEFAULT NULL,
  `enabled_by_default` tinyint(1) NOT NULL DEFAULT '1',
  `filters` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `promotions_deleted_at_index` (`deleted_at`),
  KEY `promotions_entity_id_index` (`entity_id`),
  CONSTRAINT `promotions_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `regulation_entities` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `iso` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `provinces_country_id_foreign` (`country_id`),
  CONSTRAINT `provinces_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `question_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `question_dependencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_dependencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question_id` int unsigned NOT NULL,
  `answer_id` int unsigned NOT NULL,
  `dependent_question_id` int unsigned NOT NULL,
  `dependent_answer_id` int unsigned NOT NULL,
  `dependent_question_id_second` int unsigned DEFAULT NULL,
  `dependent_answer_id_second` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `question_dependencies_question_id_foreign` (`question_id`),
  KEY `question_dependencies_answer_id_foreign` (`answer_id`),
  KEY `question_dependencies_dependent_question_id_foreign` (`dependent_question_id`),
  KEY `question_dependencies_dependent_answer_id_foreign` (`dependent_answer_id`),
  KEY `question_dependencies_dependent_question_id_second_foreign` (`dependent_question_id_second`),
  KEY `question_dependencies_dependent_answer_id_second_foreign` (`dependent_answer_id_second`),
  CONSTRAINT `question_dependencies_answer_id_foreign` FOREIGN KEY (`answer_id`) REFERENCES `asic_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_dependencies_dependent_answer_id_foreign` FOREIGN KEY (`dependent_answer_id`) REFERENCES `asic_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_dependencies_dependent_answer_id_second_foreign` FOREIGN KEY (`dependent_answer_id_second`) REFERENCES `asic_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_dependencies_dependent_question_id_foreign` FOREIGN KEY (`dependent_question_id`) REFERENCES `asic_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_dependencies_dependent_question_id_second_foreign` FOREIGN KEY (`dependent_question_id_second`) REFERENCES `asic_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `question_dependencies_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `asic_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `questions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question_category_id` int unsigned NOT NULL,
  `content` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_closed` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `has_multiple_answers` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `questions_question_category_id_foreign` (`question_category_id`),
  CONSTRAINT `questions_question_category_id_foreign` FOREIGN KEY (`question_category_id`) REFERENCES `question_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_links_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_links_configs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `type` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_links_configs_application_id_foreign` (`application_id`),
  CONSTRAINT `referral_links_configs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referrals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referrals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ref_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `registration_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registration_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registration_tokens_user_id_foreign` (`user_id`),
  CONSTRAINT `registration_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `regulation_entities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regulation_entities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `country_ids` json DEFAULT NULL,
  `allowed_entities` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `regulation_entities_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_has_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_groups` (
  `role_id` bigint unsigned NOT NULL,
  `group_id` bigint unsigned NOT NULL,
  KEY `role_has_groups_role_id_foreign` (`role_id`),
  KEY `role_has_groups_group_id_foreign` (`group_id`),
  CONSTRAINT `role_has_groups_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `api_role_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_groups_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `api_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `api_permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `api_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ip_addresses` json DEFAULT NULL,
  `is_department` tinyint(1) NOT NULL,
  `department_email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `is_manager` tinyint(1) NOT NULL,
  `permissions` json DEFAULT NULL,
  `settings` json DEFAULT NULL,
  `website_ids` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `authorized_regions` json DEFAULT NULL,
  `authorized_roles` json DEFAULT NULL,
  `authorized_ams` json DEFAULT NULL,
  `registrable` tinyint(1) NOT NULL DEFAULT '0',
  `managed_roles` json NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_deleted_at_unique` (`name`,`deleted_at`),
  KEY `roles_name_index` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sales_targets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales_targets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned DEFAULT NULL,
  `total_calls` int DEFAULT '100',
  `total_deposits` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_targets_application_id_foreign` (`application_id`),
  CONSTRAINT `sales_targets_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `securities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `exchangeable` smallint NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `security_symbol_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `security_symbol_groups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `security_id` int unsigned NOT NULL,
  `symbol_group_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `security_symbol_groups_security_id_foreign` (`security_id`),
  KEY `security_symbol_groups_symbol_group_id_foreign` (`symbol_group_id`),
  CONSTRAINT `security_symbol_groups_security_id_foreign` FOREIGN KEY (`security_id`) REFERENCES `securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `security_symbol_groups_symbol_group_id_foreign` FOREIGN KEY (`symbol_group_id`) REFERENCES `symbol_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `seminar_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seminar_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `seminar_id` int unsigned NOT NULL,
  `first_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `mobile` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_id` int unsigned NOT NULL,
  `account_manager` int unsigned DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `attend` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `source` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` tinyint DEFAULT NULL,
  `email_sent` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seminar_users_seminar_id_foreign` (`seminar_id`),
  KEY `seminar_users_country_id_foreign` (`country_id`),
  KEY `seminar_users_account_manager_foreign` (`account_manager`),
  KEY `seminar_users_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `seminar_users_account_manager_foreign` FOREIGN KEY (`account_manager`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `seminar_users_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `seminar_users_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `seminar_users_seminar_id_foreign` FOREIGN KEY (`seminar_id`) REFERENCES `seminars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `seminars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seminars` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `agenda` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `has_qr` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `language_id` int unsigned DEFAULT NULL,
  `timezone_id` int unsigned DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `start_time` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seminars_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `seminars_language_id_foreign` (`language_id`),
  KEY `seminars_timezone_id_foreign` (`timezone_id`),
  CONSTRAINT `seminars_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`),
  CONSTRAINT `seminars_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`),
  CONSTRAINT `seminars_timezone_id_foreign` FOREIGN KEY (`timezone_id`) REFERENCES `timezones` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `seos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `model_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `model_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `keywords` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `payload` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sessions_id_unique` (`id`),
  KEY `sessions_user_id_foreign` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`),
  CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_banking_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_banking_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `beneficiary_bank` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `beneficiary_account_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `real_account_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `bank_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `beneficiary_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `swift_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trading_account_bsb` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `currency_id` int unsigned NOT NULL,
  `websites` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `qr_code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `bank_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'bank',
  `cliq_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_banking_details_currency_id_foreign` (`currency_id`),
  CONSTRAINT `site_banking_details_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sliders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `countries` json DEFAULT NULL,
  `alignment` enum('start','center','end') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT 'center',
  `allow_reg_buttons` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `social_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `provider_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `provider` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `access_token` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `social_accounts_user_id_foreign` (`user_id`),
  CONSTRAINT `social_accounts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `source_of_fund_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `source_of_fund_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `source_of_fund_question_id` int unsigned NOT NULL,
  `is_text` tinyint(1) NOT NULL DEFAULT '0',
  `placeholder` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `source_of_fund_answers_source_of_fund_question_id_foreign` (`source_of_fund_question_id`),
  CONSTRAINT `source_of_fund_answers_source_of_fund_question_id_foreign` FOREIGN KEY (`source_of_fund_question_id`) REFERENCES `source_of_fund_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `source_of_fund_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `source_of_fund_questions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `has_answer` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `is_required` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `source_of_fund_questions_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `source_of_fund_questions_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `storage_folders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `storage_folders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `storage_folders_path_unique` (`path`),
  UNIQUE KEY `storage_folders_token_unique` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sub_branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_branches` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `coordinates` json DEFAULT NULL,
  `branch_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_branches_branch_id_foreign` (`branch_id`),
  CONSTRAINT `sub_branches_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `suspended_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suspended_applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `application_status_tag_id` int unsigned DEFAULT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `suspended_applications_application_id_foreign` (`application_id`),
  KEY `suspended_applications_application_status_tag_id_foreign` (`application_status_tag_id`),
  KEY `suspended_applications_deleted_at_index` (`deleted_at`),
  CONSTRAINT `suspended_applications_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `suspended_applications_application_status_tag_id_foreign` FOREIGN KEY (`application_status_tag_id`) REFERENCES `application_status_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `swap_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `swap_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `product_category_id` int unsigned NOT NULL,
  `websites` json DEFAULT NULL,
  `swap_type` smallint DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `limit_notes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `types` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `swap_categories_product_category_id_foreign` (`product_category_id`),
  CONSTRAINT `swap_categories_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `swaps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `swaps` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `swap_category_id` int unsigned NOT NULL,
  `symbol` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json DEFAULT NULL,
  `volume` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `grace_period` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `short_admin_fee` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `long_admin_fee` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `swaps_swap_category_id_foreign` (`swap_category_id`),
  CONSTRAINT `swaps_swap_category_id_foreign` FOREIGN KEY (`swap_category_id`) REFERENCES `swap_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `symbol_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `symbol_groups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `symbols`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `symbols` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `profit_currency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `base_currency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `digits` smallint DEFAULT NULL,
  `contract_size` double DEFAULT NULL,
  `symbol_group_id` int unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `symbols_symbol_group_id_foreign` (`symbol_group_id`),
  CONSTRAINT `symbols_symbol_group_id_foreign` FOREIGN KEY (`symbol_group_id`) REFERENCES `symbol_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tax_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tax_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reference_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `amount` double(15,5) unsigned NOT NULL,
  `quantity` decimal(15,5) unsigned NOT NULL DEFAULT '1.00000',
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `issue_date` date NOT NULL,
  `status` smallint NOT NULL DEFAULT '0',
  `origin_invoice_id` bigint unsigned DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `return_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `qr_code` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tax_invoices_origin_invoice_id_foreign` (`origin_invoice_id`),
  CONSTRAINT `tax_invoices_origin_invoice_id_foreign` FOREIGN KEY (`origin_invoice_id`) REFERENCES `tax_invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temporary_assigned_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temporary_assigned_leads` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `from_id` int unsigned NOT NULL,
  `to_id` int unsigned NOT NULL,
  `from_date` datetime NOT NULL,
  `to_date` datetime NOT NULL,
  `canceled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temporary_assigned_leads_from_id_foreign` (`from_id`),
  KEY `temporary_assigned_leads_to_id_foreign` (`to_id`),
  CONSTRAINT `temporary_assigned_leads_from_id_foreign` FOREIGN KEY (`from_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_assigned_leads_to_id_foreign` FOREIGN KEY (`to_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temporary_datas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temporary_datas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `table_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `old` json DEFAULT NULL,
  `new` json DEFAULT NULL,
  `ip_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `order_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temporary_datas_user_id_foreign` (`user_id`),
  KEY `temporary_datas_application_id_foreign` (`application_id`),
  KEY `temporary_datas_deleted_at_index` (`deleted_at`),
  CONSTRAINT `temporary_datas_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_datas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temporary_funds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temporary_funds` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `attempts` int NOT NULL DEFAULT '0',
  `type` enum('deposit','withdrawal') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'deposit',
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `payment_gateway_id` int unsigned NOT NULL,
  `app_payment_id` int unsigned DEFAULT NULL,
  `site_bank_id` int unsigned DEFAULT NULL,
  `req_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `rec_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `exchange_rate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `fund_token` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `partial_currency` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `partial_amount` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` enum('-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `extra_transaction_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `req_currency` int unsigned NOT NULL,
  `rec_currency` int unsigned DEFAULT NULL,
  `order_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `sender_mt_account_id` int unsigned DEFAULT NULL,
  `rec_mt_account_id` int unsigned DEFAULT NULL,
  `extra_data` json DEFAULT NULL,
  `transaction_id` int unsigned DEFAULT NULL,
  `comment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temporary_funds_user_id_foreign` (`user_id`),
  KEY `temporary_funds_application_id_foreign` (`application_id`),
  KEY `temporary_funds_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `temporary_funds_app_payment_id_index` (`app_payment_id`),
  KEY `temporary_funds_req_currency_foreign` (`req_currency`),
  KEY `temporary_funds_rec_currency_foreign` (`rec_currency`),
  KEY `temporary_funds_sender_mt_account_id_foreign` (`sender_mt_account_id`),
  KEY `temporary_funds_rec_mt_account_id_foreign` (`rec_mt_account_id`),
  KEY `temporary_funds_transaction_id_foreign` (`transaction_id`),
  KEY `temporary_funds_site_bank_id_foreign` (`site_bank_id`),
  CONSTRAINT `temporary_funds_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_funds_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`),
  CONSTRAINT `temporary_funds_rec_currency_foreign` FOREIGN KEY (`rec_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `temporary_funds_rec_mt_account_id_foreign` FOREIGN KEY (`rec_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_funds_req_currency_foreign` FOREIGN KEY (`req_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `temporary_funds_sender_mt_account_id_foreign` FOREIGN KEY (`sender_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_funds_site_bank_id_foreign` FOREIGN KEY (`site_bank_id`) REFERENCES `site_banking_details` (`id`),
  CONSTRAINT `temporary_funds_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `temporary_funds_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temporary_user_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temporary_user_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `document_type_id` bigint unsigned DEFAULT NULL,
  `documentable_type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `documentable_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temporary_user_documents_document_type_id_foreign` (`document_type_id`),
  KEY `temporary_user_documents_documentable_type_documentable_id_index` (`documentable_type`,`documentable_id`),
  CONSTRAINT `temporary_user_documents_document_type_id_foreign` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_conversation_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_conversation_attachments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ticket_conversation_id` int unsigned NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_conversation_attachments_ticket_conversation_id_foreign` (`ticket_conversation_id`),
  CONSTRAINT `ticket_conversation_attachments_ticket_conversation_id_foreign` FOREIGN KEY (`ticket_conversation_id`) REFERENCES `ticket_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_conversations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_conversations_ticket_id_foreign` (`ticket_id`),
  KEY `ticket_conversations_user_id_foreign` (`user_id`),
  CONSTRAINT `ticket_conversations_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ticket_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `ticket_id` int unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `status` enum('0','1','2','3','4','5') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_logs_user_id_foreign` (`user_id`),
  KEY `ticket_logs_ticket_id_foreign` (`ticket_id`),
  KEY `ticket_logs_role_id_foreign` (`role_id`),
  CONSTRAINT `ticket_logs_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ticket_logs_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ticket_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `ticket_id` int unsigned NOT NULL,
  `rate` enum('0','1','2','3') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_rates_user_id_foreign` (`user_id`),
  KEY `ticket_rates_ticket_id_foreign` (`ticket_id`),
  CONSTRAINT `ticket_rates_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ticket_rates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ticket_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tickets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `subject_id` int unsigned NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `role_id` int unsigned NOT NULL,
  `status` enum('0','1','2','3','4','5','6') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `closed_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tickets_number_unique` (`number`),
  KEY `tickets_user_id_foreign` (`user_id`),
  KEY `tickets_subject_id_foreign` (`subject_id`),
  KEY `tickets_role_id_foreign` (`role_id`),
  KEY `tickets_closed_by_foreign` (`closed_by`),
  CONSTRAINT `tickets_closed_by_foreign` FOREIGN KEY (`closed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tickets_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tickets_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `contact_request_subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `timezones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `timezones` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `timezones_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `track_affiliate_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `track_affiliate_links` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mt_group_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `count` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `track_affiliate_links_mt_group_id_foreign` (`mt_group_id`),
  KEY `track_affiliate_links_application_id_foreign` (`application_id`),
  CONSTRAINT `track_affiliate_links_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `track_affiliate_links_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `track_email_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `track_email_links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `track_email_id` bigint unsigned NOT NULL,
  `link` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `click_count` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `track_email_links_track_email_id_foreign` (`track_email_id`),
  CONSTRAINT `track_email_links_track_email_id_foreign` FOREIGN KEY (`track_email_id`) REFERENCES `track_emails` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `track_emails`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `track_emails` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `target_count` bigint unsigned NOT NULL DEFAULT '0',
  `open_count` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trading_platform_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trading_platform_configs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trading_platform_id` int unsigned NOT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trading_platform_configs_affiliate_website_id_foreign` (`affiliate_website_id`),
  KEY `trading_platform_configurations_trading_platform_id_key_unique` (`trading_platform_id`) USING BTREE,
  CONSTRAINT `trading_platform_configs_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trading_platform_configurations_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trading_platform_numberings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trading_platform_numberings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `regulation_entity_id` int unsigned NOT NULL,
  `minimum` int NOT NULL,
  `maximum` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trading_platform_numberings_regulation_entity_id_foreign` (`regulation_entity_id`),
  CONSTRAINT `trading_platform_numberings_regulation_entity_id_foreign` FOREIGN KEY (`regulation_entity_id`) REFERENCES `regulation_entities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trading_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trading_platforms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `websites` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trading_platforms_name_index` (`name`),
  KEY `trading_platforms_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trading_server_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trading_server_configs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `trading_server_id` bigint unsigned NOT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trading_server_configs_trading_server_id_foreign` (`trading_server_id`),
  KEY `trading_server_configs_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `trading_server_configs_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE,
  CONSTRAINT `trading_server_configs_trading_server_id_foreign` FOREIGN KEY (`trading_server_id`) REFERENCES `trading_servers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trading_servers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trading_servers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `limit` int unsigned NOT NULL,
  `prefix` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `activated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trading_servers_trading_platform_id_foreign` (`trading_platform_id`),
  KEY `trading_servers_name_deleted_at_index` (`name`,`deleted_at`),
  CONSTRAINT `trading_servers_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_attachements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_attachements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `attachement` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_attachements_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `transaction_attachements_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_check_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_check_lists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `check_list_id` bigint unsigned NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `employee_id` int unsigned DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_check_lists_transaction_id_foreign` (`transaction_id`),
  KEY `transaction_check_lists_check_list_id_foreign` (`check_list_id`),
  KEY `transaction_check_lists_employee_id_foreign` (`employee_id`),
  CONSTRAINT `transaction_check_lists_check_list_id_foreign` FOREIGN KEY (`check_list_id`) REFERENCES `check_lists` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_check_lists_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_check_lists_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_hash_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_hash_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `transaction_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_hash_attempts_transaction_id_foreign` (`transaction_id`),
  KEY `transaction_hash_attempts_application_id_foreign` (`application_id`),
  CONSTRAINT `transaction_hash_attempts_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `transaction_hash_attempts_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_internal_systems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_internal_systems` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `recorded_by` int unsigned DEFAULT NULL,
  `recorded_at` timestamp NULL DEFAULT NULL,
  `posted_by` int unsigned DEFAULT NULL,
  `posted_at` timestamp NULL DEFAULT NULL,
  `reference_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_internal_systems_transaction_id_foreign` (`transaction_id`),
  KEY `transaction_internal_systems_recorded_by_foreign` (`recorded_by`),
  KEY `transaction_internal_systems_posted_by_foreign` (`posted_by`),
  CONSTRAINT `transaction_internal_systems_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_internal_systems_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_internal_systems_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int unsigned NOT NULL,
  `sender_mt_account_id` int unsigned DEFAULT NULL,
  `rec_mt_account_id` int unsigned DEFAULT NULL,
  `app_wallet_id` int unsigned DEFAULT NULL,
  `transaction_type_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `app_payment_id` int unsigned DEFAULT NULL,
  `site_bank_id` int unsigned DEFAULT NULL,
  `source` int unsigned DEFAULT NULL,
  `status` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ip_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `req_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `req_currency` int unsigned NOT NULL,
  `rec_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `rec_currency` int unsigned DEFAULT NULL,
  `usd_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `exchange_rate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `extra_transaction_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `proceed_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_logs_transaction_id_foreign` (`transaction_id`),
  KEY `transaction_logs_user_id_foreign` (`user_id`),
  KEY `transaction_logs_application_id_foreign` (`application_id`),
  KEY `transaction_logs_req_currency_foreign` (`req_currency`),
  KEY `transaction_logs_rec_currency_foreign` (`rec_currency`),
  KEY `transaction_logs_app_payment_id_index` (`app_payment_id`),
  KEY `transaction_logs_role_id_index` (`role_id`),
  KEY `transaction_logs_source_index` (`source`),
  KEY `transaction_logs_sender_mt_account_id_foreign` (`sender_mt_account_id`),
  KEY `transaction_logs_rec_mt_account_id_foreign` (`rec_mt_account_id`),
  KEY `transaction_logs_executed_by_foreign` (`executed_by`),
  KEY `transaction_logs_app_wallet_id_foreign` (`app_wallet_id`),
  KEY `transaction_logs_transaction_type_id_foreign` (`transaction_type_id`),
  KEY `transaction_logs_site_bank_id_foreign` (`site_bank_id`),
  KEY `transaction_logs_proceed_by_foreign` (`proceed_by`),
  CONSTRAINT `transaction_logs_app_wallet_id_foreign` FOREIGN KEY (`app_wallet_id`) REFERENCES `app_wallets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_proceed_by_foreign` FOREIGN KEY (`proceed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_rec_currency_foreign` FOREIGN KEY (`rec_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `transaction_logs_rec_mt_account_id_foreign` FOREIGN KEY (`rec_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_req_currency_foreign` FOREIGN KEY (`req_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `transaction_logs_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `transaction_logs_sender_mt_account_id_foreign` FOREIGN KEY (`sender_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_site_bank_id_foreign` FOREIGN KEY (`site_bank_id`) REFERENCES `site_banking_details` (`id`),
  CONSTRAINT `transaction_logs_source_foreign` FOREIGN KEY (`source`) REFERENCES `payment_gateways` (`id`),
  CONSTRAINT `transaction_logs_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_transaction_type_id_foreign` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaction_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transaction_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaction_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `cancelable` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `direction` enum('in','out') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_types_key_index` (`key`),
  KEY `transaction_types_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `sender_mt_account_id` int unsigned DEFAULT NULL,
  `rec_mt_account_id` int unsigned DEFAULT NULL,
  `app_wallet_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned NOT NULL,
  `account_manager_id` int unsigned DEFAULT NULL,
  `transaction_type_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `role_id` int unsigned NOT NULL,
  `app_payment_id` int unsigned DEFAULT NULL,
  `site_bank_id` int unsigned DEFAULT NULL,
  `source` int unsigned DEFAULT NULL,
  `status` enum('-3','-2','-1','0','1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `ip_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `ticket_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `req_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `req_currency` int unsigned NOT NULL,
  `rec_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `rec_currency` int unsigned DEFAULT NULL,
  `usd_amount` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `wallet_balance_after_transaction` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `wallet_currency_after_transaction` int unsigned DEFAULT NULL,
  `exchange_rate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `fee` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0.00',
  `extra_transaction_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `executed_by` int unsigned DEFAULT NULL,
  `proceed_by` int unsigned DEFAULT NULL,
  `extra_details` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `executed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_user_id_foreign` (`user_id`),
  KEY `transactions_application_id_foreign` (`application_id`),
  KEY `transactions_req_currency_foreign` (`req_currency`),
  KEY `transactions_rec_currency_foreign` (`rec_currency`),
  KEY `transactions_role_id_index` (`role_id`),
  KEY `transactions_app_payment_id_index` (`app_payment_id`),
  KEY `transactions_source_index` (`source`),
  KEY `transactions_sender_mt_account_id_foreign` (`sender_mt_account_id`),
  KEY `transactions_rec_mt_account_id_foreign` (`rec_mt_account_id`),
  KEY `transactions_executed_by_foreign` (`executed_by`),
  KEY `transactions_app_wallet_id_foreign` (`app_wallet_id`),
  KEY `transactions_wallet_currency_after_transaction_foreign` (`wallet_currency_after_transaction`),
  KEY `transactions_transaction_type_id_foreign` (`transaction_type_id`),
  KEY `transactions_site_bank_id_foreign` (`site_bank_id`),
  KEY `transactions_proceed_by_foreign` (`proceed_by`),
  KEY `transactions_account_manager_id_foreign` (`account_manager_id`),
  KEY `transactions_created_at_index` (`created_at`),
  KEY `transactions_status_index` (`status`),
  CONSTRAINT `transactions_account_manager_id_foreign` FOREIGN KEY (`account_manager_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_app_wallet_id_foreign` FOREIGN KEY (`app_wallet_id`) REFERENCES `app_wallets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_executed_by_foreign` FOREIGN KEY (`executed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_proceed_by_foreign` FOREIGN KEY (`proceed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_rec_currency_foreign` FOREIGN KEY (`rec_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `transactions_rec_mt_account_id_foreign` FOREIGN KEY (`rec_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_req_currency_foreign` FOREIGN KEY (`req_currency`) REFERENCES `currencies` (`id`),
  CONSTRAINT `transactions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `transactions_sender_mt_account_id_foreign` FOREIGN KEY (`sender_mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_site_bank_id_foreign` FOREIGN KEY (`site_bank_id`) REFERENCES `site_banking_details` (`id`),
  CONSTRAINT `transactions_source_foreign` FOREIGN KEY (`source`) REFERENCES `payment_gateways` (`id`),
  CONSTRAINT `transactions_transaction_type_id_foreign` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_wallet_currency_after_transaction_foreign` FOREIGN KEY (`wallet_currency_after_transaction`) REFERENCES `currencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `translations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `model_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `field_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `object_id` int unsigned NOT NULL,
  `locale` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translations_model_name_field_name_object_id_locale_unique` (`model_name`,`field_name`,`object_id`,`locale`),
  KEY `model_name` (`model_name`,`field_name`,`object_id`,`locale`),
  KEY `object_id` (`object_id`),
  KEY `translations_model_name_index` (`model_name`),
  KEY `translations_object_id_index` (`object_id`),
  KEY `translations_locale_index` (`locale`),
  KEY `translations_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tutorial_videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tutorial_videos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `link` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `thumbnail` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `countries` json DEFAULT NULL,
  `websites` json DEFAULT NULL,
  `featured` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `universities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `universities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `universities_country_id_foreign` (`country_id`),
  CONSTRAINT `universities_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `university_colleges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `university_colleges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `university_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `university_colleges_university_id_foreign` (`university_id`),
  CONSTRAINT `university_colleges_university_id_foreign` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `university_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `university_leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_type` smallint DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `university_id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `university_id` bigint unsigned DEFAULT NULL,
  `college_id` bigint unsigned DEFAULT NULL,
  `academic_year` smallint unsigned DEFAULT NULL,
  `id_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `university_id_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `campaign_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `promo_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `university_leads_university_id_foreign` (`university_id`),
  KEY `university_leads_college_id_foreign` (`college_id`),
  CONSTRAINT `university_leads_college_id_foreign` FOREIGN KEY (`college_id`) REFERENCES `university_colleges` (`id`),
  CONSTRAINT `university_leads_university_id_foreign` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_2fa_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_2fa_devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `confirmed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_2fa_devices_user_id_foreign` (`user_id`),
  CONSTRAINT `user_2fa_devices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_access_country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_access_country` (
  `user_id` int unsigned NOT NULL,
  `country_id` int unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  KEY `user_access_country_user_id_foreign` (`user_id`),
  KEY `user_access_country_country_id_foreign` (`country_id`),
  CONSTRAINT `user_access_country_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_access_country_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_access_website`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_access_website` (
  `user_id` int unsigned NOT NULL,
  `website_id` int unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  KEY `user_access_website_user_id_foreign` (`user_id`),
  KEY `user_access_website_website_id_foreign` (`website_id`),
  CONSTRAINT `user_access_website_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_access_website_website_id_foreign` FOREIGN KEY (`website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_adjust_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_adjust_devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `device_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `device_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_adjust_devices_device_token_unique` (`device_token`),
  KEY `user_adjust_devices_user_id_foreign` (`user_id`),
  CONSTRAINT `user_adjust_devices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_adjust_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_adjust_events` (
  `user_id` int unsigned NOT NULL,
  `adjust_event_id` bigint unsigned NOT NULL,
  KEY `user_adjust_events_user_id_foreign` (`user_id`),
  KEY `user_adjust_events_adjust_event_id_foreign` (`adjust_event_id`),
  CONSTRAINT `user_adjust_events_adjust_event_id_foreign` FOREIGN KEY (`adjust_event_id`) REFERENCES `adjust_events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_adjust_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_archived_chat_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_archived_chat_conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_archived_chat_id` bigint unsigned NOT NULL,
  `thread_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_archived_chat_conversations_user_archived_chat_id_foreign` (`user_archived_chat_id`),
  KEY `user_archived_chat_conversations_user_id_foreign` (`user_id`),
  KEY `user_archived_chat_conversations_thread_idx` (`user_archived_chat_id`,`thread_id`),
  KEY `user_archived_chat_conversations_thread_created_idx` (`user_archived_chat_id`,`thread_id`,`created_at`),
  CONSTRAINT `user_archived_chat_conversations_user_archived_chat_id_foreign` FOREIGN KEY (`user_archived_chat_id`) REFERENCES `user_archived_chats` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_archived_chat_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_archived_chats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_archived_chats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `chat_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_archived_chats_application_id_foreign` (`application_id`),
  CONSTRAINT `user_archived_chats_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_complaint_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_complaint_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `complaint_tag_id` int unsigned NOT NULL,
  `complaint_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_complaint_tags_complaint_tag_id_foreign` (`complaint_tag_id`),
  KEY `user_complaint_tags_complaint_id_foreign` (`complaint_id`),
  CONSTRAINT `user_complaint_tags_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_complaint_tags_complaint_tag_id_foreign` FOREIGN KEY (`complaint_tag_id`) REFERENCES `complaint_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_document_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_document_reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `review` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_document_reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `user_document_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_documents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `document_type_id` bigint unsigned DEFAULT NULL,
  `path` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `issue_date` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `expiry_date` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `document_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_documents_user_id_foreign` (`user_id`),
  KEY `user_documents_document_type_id_foreign` (`document_type_id`),
  CONSTRAINT `user_documents_document_type_id_foreign` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`),
  CONSTRAINT `user_documents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_eligibilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_eligibilities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `asic_question_id` int unsigned NOT NULL,
  `asic_answer_id` int unsigned DEFAULT NULL,
  `answer_text` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_eligibilities_application_id_foreign` (`application_id`),
  KEY `user_eligibilities_asic_question_id_foreign` (`asic_question_id`),
  KEY `user_eligibilities_asic_answer_id_foreign` (`asic_answer_id`),
  CONSTRAINT `user_eligibilities_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_eligibilities_asic_answer_id_foreign` FOREIGN KEY (`asic_answer_id`) REFERENCES `asic_answers` (`id`),
  CONSTRAINT `user_eligibilities_asic_question_id_foreign` FOREIGN KEY (`asic_question_id`) REFERENCES `asic_questions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_eligibility_trials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_eligibility_trials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `count` int NOT NULL,
  `type` tinyint DEFAULT NULL,
  `pass` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `changed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_eligibility_trials_application_id_foreign` (`application_id`),
  CONSTRAINT `user_eligibility_trials_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_extras` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `user_title_id` int unsigned DEFAULT NULL,
  `first_name_en` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `second_name_en` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `third_name_en` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `last_name_en` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `first_name_ar` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `second_name_ar` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `third_name_ar` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `last_name_ar` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `contact_method` json DEFAULT NULL,
  `passport_id` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `province_id` int unsigned DEFAULT NULL,
  `mother_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `educational_major` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `marital_status_id` int unsigned DEFAULT NULL,
  `professionalism_id` int unsigned DEFAULT NULL,
  `residency_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `document_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `academic_qualification` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `job_position_id` int unsigned DEFAULT NULL,
  `business_sector_id` int unsigned DEFAULT NULL,
  `institution_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `business_nature` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `business_address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `business_country_id` int unsigned DEFAULT NULL,
  `business_province_id` int unsigned DEFAULT NULL,
  `business_city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `employment_source_of_fund` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `eligible_to_have_citizenship` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `other_nationalities` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `stayed_in_usa` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `w8_form` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `id_number` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `place_of_issue` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `date_of_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `place_of_birth` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `job_title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `politically_person` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `political_position` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `politically_exposed_person` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `receive_calls` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `us_citizen` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `trading_on_behalf` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `real_beneficiary_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trading_poa` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `company` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `website` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `additional_info` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `citizenship_confirmed_at` timestamp NULL DEFAULT NULL,
  `interests` json DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `experience_level` enum('no','beginner','intermediate','expert') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `idwise_journey_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `documents_verification` enum('Approved','Rejected','Incomplete','Pending') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Pending',
  `legal_docs_signed_at` timestamp NULL DEFAULT NULL,
  `name_as_per_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `residence_address` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `apartment` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `street` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `town` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `signature` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `address_confirm` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `electrical_meter_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `water_meter_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `work_in_public_sector` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `public_sector_position` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `public_sector_confirm` timestamp NULL DEFAULT NULL,
  `country_of_tax_residence` int unsigned DEFAULT NULL,
  `ssn_tin_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `info_declaration` tinyint(1) NOT NULL DEFAULT '0',
  `contact_consent` tinyint(1) NOT NULL DEFAULT '0',
  `acknowledgment_of_risk` tinyint(1) NOT NULL DEFAULT '0',
  `residence_permit_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `residence_permit_expiry_date` date DEFAULT NULL,
  `sustainability_acknowledgment` tinyint(1) NOT NULL DEFAULT '0',
  `no_ssn_tin_reason` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `age_risk_acknowledged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_jscs_user_id_foreign` (`user_id`),
  KEY `user_jscs_user_title_id_foreign` (`user_title_id`),
  KEY `user_jscs_marital_statuse_id_foreign` (`marital_status_id`),
  KEY `user_jscs_professionalism_id_foreign` (`professionalism_id`),
  KEY `user_jscs_occupation_id_foreign` (`job_position_id`),
  KEY `user_jscs_business_sector_id_foreign` (`business_sector_id`),
  KEY `user_jscs_educational_major_id_foreign` (`educational_major`),
  KEY `user_jscs_business_country_id_foreign` (`business_country_id`),
  KEY `user_extras_province_id_foreign` (`province_id`),
  KEY `user_extras_business_province_id_foreign` (`business_province_id`),
  KEY `user_extras_username_index` (`username`),
  KEY `user_extras_deleted_at_index` (`deleted_at`),
  KEY `user_extras_country_of_tax_residence_foreign` (`country_of_tax_residence`),
  CONSTRAINT `user_extras_business_province_id_foreign` FOREIGN KEY (`business_province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_extras_country_of_tax_residence_foreign` FOREIGN KEY (`country_of_tax_residence`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_extras_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_business_country_id_foreign` FOREIGN KEY (`business_country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_business_sector_id_foreign` FOREIGN KEY (`business_sector_id`) REFERENCES `business_sectors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_marital_statuse_id_foreign` FOREIGN KEY (`marital_status_id`) REFERENCES `marital_statuses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_occupation_id_foreign` FOREIGN KEY (`job_position_id`) REFERENCES `job_positions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_professionalism_id_foreign` FOREIGN KEY (`professionalism_id`) REFERENCES `professionalisms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_jscs_user_title_id_foreign` FOREIGN KEY (`user_title_id`) REFERENCES `user_titles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_favorite_instruments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_favorite_instruments` (
  `user_id` int unsigned NOT NULL,
  `instrument_id` int unsigned NOT NULL,
  KEY `user_favorite_instruments_user_id_index` (`user_id`),
  KEY `user_favorite_instruments_instrument_id_index` (`instrument_id`),
  CONSTRAINT `user_favorite_instruments_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_favorite_instruments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_has_affiliate_websites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_has_affiliate_websites` (
  `user_id` int unsigned NOT NULL,
  `affiliate_website_id` int unsigned NOT NULL,
  KEY `user_has_affiliate_websites_user_id_foreign` (`user_id`),
  KEY `user_has_affiliate_websites_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `user_has_affiliate_websites_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_has_affiliate_websites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_has_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_has_countries` (
  `user_id` int unsigned NOT NULL,
  `country_id` int unsigned NOT NULL,
  KEY `user_has_countries_user_id_foreign` (`user_id`),
  KEY `user_has_countries_country_id_foreign` (`country_id`),
  CONSTRAINT `user_has_countries_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_has_countries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_kyc_questionnaire_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_kyc_questionnaire_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `kyc_questionnaire_id` int unsigned NOT NULL,
  `kyc_questionnaire_answer_id` int unsigned DEFAULT NULL,
  `answer_text` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_politically_person_answers_user_id_foreign` (`user_id`),
  KEY `politically_question` (`kyc_questionnaire_id`),
  KEY `politically_answer` (`kyc_questionnaire_answer_id`),
  CONSTRAINT `politically_answer` FOREIGN KEY (`kyc_questionnaire_answer_id`) REFERENCES `kyc_questionnaire_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `politically_question` FOREIGN KEY (`kyc_questionnaire_id`) REFERENCES `kyc_questionnaire` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_politically_person_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_login_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_login_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `browser` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `version` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `platform` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `device_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `device_family` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `isp` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_login_logs_user_id_foreign` (`user_id`),
  KEY `user_login_logs_application_id_foreign` (`application_id`),
  KEY `user_login_logs_created_at_index` (`created_at`),
  KEY `user_login_logs_ip_address_index` (`ip_address`),
  CONSTRAINT `user_login_logs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_login_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_mobile_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_mobile_devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `device_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `device_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_mobile_devices_device_token_unique` (`device_token`),
  KEY `user_mobile_devices_user_id_foreign` (`user_id`),
  CONSTRAINT `user_mobile_devices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_otps` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `attempts` mediumint NOT NULL DEFAULT '5',
  `key` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `expire_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_otps_user_id_foreign` (`user_id`),
  CONSTRAINT `user_otps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_passwords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_passwords` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_passwords_user_id_foreign` (`user_id`),
  CONSTRAINT `user_passwords_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_phones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_phones` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `default` tinyint(1) NOT NULL DEFAULT '0',
  `regulation_entity_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_phones_user_id_foreign` (`user_id`),
  KEY `user_phones_regulation_entity_id_foreign` (`regulation_entity_id`),
  CONSTRAINT `user_phones_regulation_entity_id_foreign` FOREIGN KEY (`regulation_entity_id`) REFERENCES `regulation_entities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_phones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `preferences` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_preferences_user_id_foreign` (`user_id`),
  CONSTRAINT `user_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_promotion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_promotion` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `promotion_id` int unsigned NOT NULL,
  `mt_group_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_promotion_application_id_foreign` (`application_id`),
  KEY `user_promotion_promotion_id_foreign` (`promotion_id`),
  KEY `user_promotion_mt_group_id_foreign` (`mt_group_id`),
  CONSTRAINT `user_promotion_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_promotion_mt_group_id_foreign` FOREIGN KEY (`mt_group_id`) REFERENCES `mt_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_promotion_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_question_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_question_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `question_category_id` int unsigned NOT NULL,
  `question_id` int unsigned NOT NULL,
  `answer_id` int unsigned DEFAULT NULL,
  `text_answer` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_question_answers_user_id_foreign` (`user_id`),
  KEY `user_question_answers_question_category_id_foreign` (`question_category_id`),
  KEY `user_question_answers_question_id_foreign` (`question_id`),
  KEY `user_question_answers_answer_id_foreign` (`answer_id`),
  CONSTRAINT `user_question_answers_answer_id_foreign` FOREIGN KEY (`answer_id`) REFERENCES `answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_question_answers_question_category_id_foreign` FOREIGN KEY (`question_category_id`) REFERENCES `question_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_question_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_question_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_restrictions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_restrictions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `actions_bitmask` int unsigned NOT NULL DEFAULT '0',
  `ip_addresses` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_restrictions_user_id_foreign` (`user_id`),
  CONSTRAINT `user_restrictions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_source_of_fund_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_source_of_fund_answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `source_of_fund_question_id` int unsigned NOT NULL,
  `source_of_fund_answer_id` int unsigned DEFAULT NULL,
  `answer_text` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_source_of_fund_answers_user_id_foreign` (`user_id`),
  KEY `user_source_of_fund_answers_source_of_fund_question_id_foreign` (`source_of_fund_question_id`),
  KEY `user_source_of_fund_answers_source_of_fund_answer_id_foreign` (`source_of_fund_answer_id`),
  CONSTRAINT `user_source_of_fund_answers_source_of_fund_answer_id_foreign` FOREIGN KEY (`source_of_fund_answer_id`) REFERENCES `source_of_fund_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_source_of_fund_answers_source_of_fund_question_id_foreign` FOREIGN KEY (`source_of_fund_question_id`) REFERENCES `source_of_fund_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_source_of_fund_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_term_confirmations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_term_confirmations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_term_confirmations_user_id_foreign` (`user_id`),
  CONSTRAINT `user_term_confirmations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_ticket_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_ticket_tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ticket_tag_id` int unsigned NOT NULL,
  `ticket_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_ticket_tags_ticket_tag_id_foreign` (`ticket_tag_id`),
  KEY `user_ticket_tags_ticket_id_foreign` (`ticket_id`),
  CONSTRAINT `user_ticket_tags_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_ticket_tags_ticket_tag_id_foreign` FOREIGN KEY (`ticket_tag_id`) REFERENCES `ticket_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_titles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_titles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_verifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_verifications_user_id_foreign` (`user_id`),
  CONSTRAINT `user_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `gender_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `citizenship_id` int unsigned DEFAULT NULL,
  `zip_code` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `city` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `address` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `profile_pic` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `role_id` int unsigned NOT NULL,
  `verified` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `pref_lang` int unsigned DEFAULT NULL,
  `timezone_id` int unsigned DEFAULT NULL,
  `not_deleted` tinyint(1) GENERATED ALWAYS AS (if((`deleted_at` is null),1,NULL)) VIRTUAL,
  PRIMARY KEY (`id`),
  KEY `users_application_id_foreign` (`application_id`),
  KEY `users_country_id_foreign` (`country_id`),
  KEY `users_citizenship_id_foreign` (`citizenship_id`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_pref_lang_foreign` (`pref_lang`),
  KEY `users_first_name_index` (`first_name`),
  KEY `users_last_name_index` (`last_name`),
  KEY `users_email_index` (`email`),
  KEY `users_gender_id_foreign` (`gender_id`),
  KEY `users_timezone_id_foreign` (`timezone_id`),
  KEY `users_deleted_at_index` (`deleted_at`),
  KEY `users_role_id_index` (`role_id`),
  KEY `users_application_id_index` (`application_id`),
  KEY `users_country_id_index` (`country_id`),
  KEY `users_citizenship_id_index` (`citizenship_id`),
  CONSTRAINT `users_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `users_citizenship_id_foreign` FOREIGN KEY (`citizenship_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `users_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `users_gender_id_foreign` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `users_pref_lang_foreign` FOREIGN KEY (`pref_lang`) REFERENCES `languages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `users_timezone_id_foreign` FOREIGN KEY (`timezone_id`) REFERENCES `timezones` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `verify_crypto_wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `verify_crypto_wallets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int unsigned NOT NULL,
  `payment_gateway_id` int unsigned NOT NULL,
  `app_payment_gateway_id` int unsigned DEFAULT NULL,
  `number` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `verify_crypto_wallets_application_id_foreign` (`application_id`),
  KEY `verify_crypto_wallets_payment_gateway_id_foreign` (`payment_gateway_id`),
  KEY `verify_crypto_wallets_app_payment_gateway_id_foreign` (`app_payment_gateway_id`),
  CONSTRAINT `verify_crypto_wallets_app_payment_gateway_id_foreign` FOREIGN KEY (`app_payment_gateway_id`) REFERENCES `app_payment_gateways` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verify_crypto_wallets_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verify_crypto_wallets_payment_gateway_id_foreign` FOREIGN KEY (`payment_gateway_id`) REFERENCES `payment_gateways` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `watch_list_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `watch_list_applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watch_list_id` int unsigned NOT NULL,
  `application_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `watch_list_accounts_watch_list_id_foreign` (`watch_list_id`),
  KEY `watch_list_accounts_application_id_foreign` (`application_id`),
  CONSTRAINT `watch_list_accounts_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `watch_list_accounts_watch_list_id_foreign` FOREIGN KEY (`watch_list_id`) REFERENCES `watch_lists` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `watch_list_mt_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `watch_list_mt_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watch_list_id` int unsigned NOT NULL,
  `mt_account_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `watch_list_mt_accounts_watch_list_id_foreign` (`watch_list_id`),
  KEY `watch_list_mt_accounts_mt_account_id_foreign` (`mt_account_id`),
  CONSTRAINT `watch_list_mt_accounts_mt_account_id_foreign` FOREIGN KEY (`mt_account_id`) REFERENCES `mt_accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `watch_list_mt_accounts_watch_list_id_foreign` FOREIGN KEY (`watch_list_id`) REFERENCES `watch_lists` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `watch_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `watch_lists` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `watch_lists_user_id_foreign` (`user_id`),
  CONSTRAINT `watch_lists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webhook_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webhook_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `webhook_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `webhook_url` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `response` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webinar_assignees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webinar_assignees` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `webinar_id` int unsigned NOT NULL,
  `assignee_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webinar_assignees_webinar_id_foreign` (`webinar_id`),
  KEY `webinar_assignees_assignee_id_foreign` (`assignee_id`),
  CONSTRAINT `webinar_assignees_assignee_id_foreign` FOREIGN KEY (`assignee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `webinar_assignees_webinar_id_foreign` FOREIGN KEY (`webinar_id`) REFERENCES `webinars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webinar_entities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webinar_entities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `webinar_id` int unsigned NOT NULL,
  `entity_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webinar_entities_webinar_id_foreign` (`webinar_id`),
  KEY `webinar_entities_entity_id_foreign` (`entity_id`),
  CONSTRAINT `webinar_entities_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `regulation_entities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `webinar_entities_webinar_id_foreign` FOREIGN KEY (`webinar_id`) REFERENCES `webinars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webinar_guest_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webinar_guest_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `mobile` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `country_id` int unsigned NOT NULL,
  `account_manager` int unsigned DEFAULT NULL,
  `confirm_disclaimer` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webinar_guest_users_country_id_foreign` (`country_id`),
  KEY `webinar_guest_users_account_manager_foreign` (`account_manager`),
  CONSTRAINT `webinar_guest_users_account_manager_foreign` FOREIGN KEY (`account_manager`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `webinar_guest_users_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webinar_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webinar_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `webinar_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `guest_id` int unsigned DEFAULT NULL,
  `rate` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `feedback_text` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email_sent` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `source` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `affiliate_website_id` int unsigned DEFAULT NULL,
  `status` tinyint DEFAULT '0',
  `confirm_disclaimer` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_webinars_webinar_id_foreign` (`webinar_id`),
  KEY `user_webinars_user_id_foreign` (`user_id`),
  KEY `user_webinars_guest_id_foreign` (`guest_id`),
  KEY `webinar_users_affiliate_website_id_foreign` (`affiliate_website_id`),
  CONSTRAINT `user_webinars_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `webinar_guest_users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_webinars_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_webinars_webinar_id_foreign` FOREIGN KEY (`webinar_id`) REFERENCES `webinars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `webinar_users_affiliate_website_id_foreign` FOREIGN KEY (`affiliate_website_id`) REFERENCES `affiliate_websites` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webinars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webinars` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `banner` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `influencer_name` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `speaker_brief` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `speaker_avatar` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `duration` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `language_id` int unsigned NOT NULL,
  `agenda` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `url` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `youtube_link` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `limit` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `actual_attendees` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('-1','0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webinars_language_id_foreign` (`language_id`),
  CONSTRAINT `webinars_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `whitelabel_trading_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `whitelabel_trading_platforms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `whitelabel_id` bigint unsigned NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `cash_account` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agent_account` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trading_server_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `whitelabel_trading_platforms_whitelabel_id_foreign` (`whitelabel_id`),
  KEY `whitelabel_trading_platforms_trading_platform_id_foreign` (`trading_platform_id`),
  KEY `whitelabel_trading_platforms_trading_server_id_foreign` (`trading_server_id`),
  CONSTRAINT `whitelabel_trading_platforms_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_trading_platforms_trading_server_id_foreign` FOREIGN KEY (`trading_server_id`) REFERENCES `trading_servers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_trading_platforms_whitelabel_id_foreign` FOREIGN KEY (`whitelabel_id`) REFERENCES `whitelabels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `whitelabel_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `whitelabel_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `whitelabel_id` bigint unsigned NOT NULL,
  `account_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `to_account_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `account_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `amount` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` int NOT NULL DEFAULT '2',
  `transaction_type_id` int unsigned NOT NULL,
  `transaction_id` int unsigned DEFAULT NULL,
  `application_id` int unsigned NOT NULL,
  `trading_platform_id` int unsigned NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `whitelabel_transactions_whitelabel_id_foreign` (`whitelabel_id`),
  KEY `whitelabel_transactions_transaction_type_id_foreign` (`transaction_type_id`),
  KEY `whitelabel_transactions_transaction_id_foreign` (`transaction_id`),
  KEY `whitelabel_transactions_application_id_foreign` (`application_id`),
  KEY `whitelabel_transactions_trading_platform_id_foreign` (`trading_platform_id`),
  CONSTRAINT `whitelabel_transactions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_transactions_trading_platform_id_foreign` FOREIGN KEY (`trading_platform_id`) REFERENCES `trading_platforms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_transactions_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_transactions_transaction_type_id_foreign` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_transactions_whitelabel_id_foreign` FOREIGN KEY (`whitelabel_id`) REFERENCES `whitelabels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `whitelabel_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `whitelabel_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `whitelabel_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `whitelabel_users_whitelabel_id_foreign` (`whitelabel_id`),
  KEY `whitelabel_users_user_id_foreign` (`user_id`),
  CONSTRAINT `whitelabel_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `whitelabel_users_whitelabel_id_foreign` FOREIGN KEY (`whitelabel_id`) REFERENCES `whitelabels` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `whitelabels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `whitelabels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `whitelabels_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1,'2014_10_12_100000_create_password_resets_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (2,'2018_11_01_121347_create_roles_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (3,'2018_11_01_122556_create_contracts_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (4,'2018_11_01_131609_create_app_types_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (5,'2018_11_01_131711_create_affiliate_websites_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (6,'2018_11_01_133502_create_referrals_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (7,'2018_11_01_133900_create_search_engines_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (8,'2018_11_01_134010_create_applications_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (9,'2018_11_01_134206_create_countries_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (10,'2018_11_01_134419_create_languages_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (11,'2018_11_01_134839_create_users_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (12,'2018_11_01_134947_create_subscriptions_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (13,'2018_11_01_135256_create_feedback_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (14,'2018_11_01_135338_create_companies_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (15,'2018_11_01_140048_create_pages_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (16,'2018_11_01_142001_create_currencies_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (17,'2018_11_01_143954_create_app_wallets_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (18,'2018_11_01_144229_create_payment_gateways_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (19,'2018_11_01_144403_create_app_payment_gateways_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (20,'2018_11_01_144720_create_app_payment_banks_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (21,'2018_11_01_145741_create_product_categories_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (22,'2018_11_01_145958_create_user_documents_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (23,'2018_11_04_065720_create_asic_questions_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (24,'2018_11_04_065919_create_asic_answers_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (25,'2018_11_04_070033_create_user_eligibilities_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (26,'2018_11_04_071425_create_trading_platforms_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (27,'2018_11_04_071538_create_mt_accounts_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (28,'2018_11_04_074259_create_orders_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (29,'2018_11_04_074512_create_company_owners_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (30,'2018_11_04_075052_create_company_holders_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (31,'2018_11_04_080256_create_temporary_funds_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (32,'2018_11_04_081005_create_swap_categories_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (33,'2018_11_04_083117_create_index_dividends_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (34,'2018_11_04_083537_create_ib_offers_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (35,'2018_11_04_085052_create_account_form_categories_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (36,'2018_11_04_085255_create_account_forms_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (37,'2018_11_04_085935_create_sliders_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (38,'2018_11_04_090753_create_transactions_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (39,'2018_11_04_090945_create_mt_groups_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (40,'2018_11_04_091749_create_market_report_types_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (41,'2018_11_04_092702_create_market_reports_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (42,'2018_11_04_100541_create_instruments_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (43,'2018_11_04_101442_create_swaps_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (44,'2018_11_04_102142_create_market_report_instruments_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (45,'2018_11_04_102609_create_permissions_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (46,'2018_11_10_083537_create_translations_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (47,'2018_11_12_103710_create_order_logs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (48,'2018_11_12_111202_create_transaction_logs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (49,'2018_11_13_094551_alter_mt_accounts_table_add_mt_group_id',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (50,'2018_11_18_140825_alter_temporary_funds_add_rec_currency_id',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (51,'2018_11_20_080239_alter_contracts_table_add_instrument_id',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (52,'2018_11_20_080554_alter_index_dividends_table_add_instrument_id',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (53,'2018_11_21_111634_alter_roles_add_authorized_regions',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (54,'2018_11_22_133705_create_app_relations_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (55,'2018_11_27_095951_create_temporary_datas_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (56,'2018_11_28_122611_create_user_login_logs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (57,'2018_12_02_120336_alter_categories_products_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (58,'2018_12_04_123916_create_error_logs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (59,'2018_12_04_145434_create_seos_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (60,'2018_12_10_070731_alter_market_report_instruments_add_support_level',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (61,'2018_12_18_073205_create_news_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (62,'2018_12_20_145532_create_symbols_dictionary_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (63,'2018_12_21_142105_create_social_accounts_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (64,'2018_12_31_073540_create_loyality_actions_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (65,'2018_12_31_073629_create_membership_types_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (66,'2018_12_31_073651_create_ingoters_logs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (67,'2019_01_16_130117_create_watch_lists_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (68,'2019_01_16_130237_create_watch_list_accounts_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (69,'2019_01_21_145229_create_faqs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (70,'2019_01_29_073633_create_contact_requests_subjects_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (71,'2019_01_29_083633_create_contact_requests_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (74,'2019_02_05_100156_create_themes_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (75,'2019_02_07_084430_alter_transactions_add_from_mt_account_id',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (76,'2019_02_10_070839_alter_mt_groups_add_country_ids',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (77,'2019_03_03_102052_alter_contracts_table_remove_future_or_spot',2,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (78,'2019_03_10_081309_alter_error_logs_table_add_status',3,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (79,'2019_03_11_074855_add_pref_lang_to_users_table',4,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (80,'2019_03_11_163314_alter_transaction_log',4,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (81,'2019_03_12_102939_create_affiliate_website_configurations_table',5,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (82,'2019_03_13_132511_alter_account_form_catig',5,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (83,'2019_03_17_140853_alter_roles_table_add_email',6,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (84,'2019_03_17_120335_create_user_logs_table',7,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (85,'2019_03_18_101313_alter_order_logs_cascade',7,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (86,'2019_03_18_102451_alter_orders_cascade',7,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (87,'2019_03_18_122330_alter_user_logs_table',7,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (89,'2019_03_24_054520_alter_error_logs_table_add_message_code_line',8,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (90,'2019_03_24_055656_alter_error_logs_edit_table_name_nullable',8,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (91,'2019_03_24_091856_alter_product_categories_add_slug_name',9,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (92,'2019_03_26_062526_alter_currencies_add_wallet_currency',10,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (93,'2019_03_28_065940_alter_contracts_edit_instrument_id',11,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (94,'2019_03_28_070040_alter_instruments_make_name_symbol_unique',12,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (95,'2019_03_28_113019_alter_error_logs_table_add_url',13,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (96,'2019_03_31_070748_alter_countries_table_add_mt_region',14,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (97,'2019_04_03_081924_create_application_comments_table',15,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (98,'2019_04_03_072150_create_mt_group_specs_table',16,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (99,'2019_04_09_102604_edit_mt_group_specs_add_account_type',16,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (100,'2019_04_09_102701_edit_mt_groups_add_foriegn_key',16,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (102,'2019_04_15_102437_alter_orders_change_comment_type',18,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (103,'2019_04_15_073500_alter_market_report_add_image',19,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (104,'2019_04_14_070400_create_ticket_table',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (105,'2019_04_15_055543_create_ticket_logs_table',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (106,'2019_04_21_093645_alter_watch_list_accounts_delete_',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (107,'2019_04_21_093708_alter_watch_list_accounts_delete__mt_account_id',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (108,'2019_04_21_135806_alter_application_comments_edit_app_id_cascade',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (109,'2019_04_22_074658_create_ticket_conversations',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (110,'2019_04_22_114251_alter_watch_lists_add_user_id',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (111,'2019_04_24_073957_alter_slider_table_add_aligh_allow_reg_buttons',20,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (112,'2019_04_28_093356_alter_temporary_funds_add_order_id',21,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (113,'2019_04_28_113100_create_app_points_table',22,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (114,'2019_04_29_100015_alter_ingoterslog_drop_user_id',22,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (115,'2019_05_07_092151_alter_orders_log_table_edit_comment',22,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (116,'2019_05_07_093107_alter_transaction_logs_edit_comment',22,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (117,'2019_05_07_093120_alter_transaction_edit_comment',22,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (118,'2019_05_08_064422_create_user_eligibility_trials_table',23,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (119,'2019_05_09_113548_alter_payment_gateways_add_countries',23,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (120,'2019_05_13_063427_alter_table_application_edit_approved_enum',23,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (121,'2019_05_13_112816_alter_table_account_forms_add_countries',23,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (122,'2019_05_14_081934_alter_table_news_add_website',24,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (123,'2019_05_14_102659_create_corporate_events_table',24,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (124,'2019_05_19_065428_create_shop_categories_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (125,'2019_05_19_065504_create_shop_brands_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (126,'2019_05_19_065523_create_shop_products_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (127,'2019_05_19_065545_create_shop_images_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (128,'2019_05_19_065559_create_shop_orders_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (129,'2019_05_19_065734_create_shopping_carts_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (130,'2019_05_19_071958_create_shop_order_logs_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (131,'2019_05_29_111807_create_contacts_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (132,'2019_05_30_065806_alter_faqs_table_add_affiliate_websites',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (133,'2019_06_06_205743_create_push_subscriptions_table',25,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (134,'2019_06_12_111858_alter_table_contact_requests_add_cascase_on_delete',26,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (135,'2019_06_13_080806_alter_affiliate_website_configurations_make_value_nullabe',27,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (136,'2019_06_13_135132_create_jobs_table',27,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (137,'2019_06_16_065126_alter_table_product_categories_add_main_banner',27,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (138,'2019_06_16_124247_alter_product_categories_table_remove_unique_slug',27,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (139,'2019_06_19_045515_alter_error_log_table_edit_error',28,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (140,'2019_06_24_135802_create_trading_platform_configurations_table',29,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (141,'2019_06_30_100852_alter_roles_table_add_settings',30,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (142,'2019_07_10_135140_alter_affiliate_websites_table_remove_deleted_at',31,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (143,'2019_07_10_135800_alter_trading_platforms_table_remove_deleted_at',31,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (144,'2019_07_11_141418_alter_companies_table_add_timestamps',31,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (145,'2019_07_21_093319_alter_swap_categories_add_timestamps',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (146,'2019_07_22_110232_create_site_banking_details_table',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (147,'2019_07_23_065512_instruments_edit_stop_level',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (148,'2019_07_23_125516_alter_symbols_dictionary_table_edit_table_name',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (149,'2019_07_23_135358_alter_table_membership_types_add_soft_delete',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (150,'2019_07_24_061501_alter_table_themes_add_deleted_at',32,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (151,'2019_07_24_092436_alter_contact_requests_subjects_table_add_soft_delete',33,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (152,'2019_07_24_092648_alter_contact_requests_subjects_table_rename_table_name',33,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (153,'2019_07_24_143024_alter_table_mt_group_specs_add_soft_delete',34,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (154,'2019_07_25_051811_alter_table_application_comments_rename_table_name',35,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (155,'2019_07_25_101345_alter_corporate_events_table_add_sft_delete',36,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (156,'2019_07_25_113951_alter_table_shop_categories_add_soft_delete',37,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (157,'2019_07_25_121417_alter_table_shop_brands_add_soft_delete',38,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (158,'2019_07_25_123207_alter_table_shop_products_add_soft_delete',38,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (159,'2019_07_25_132122_alter_table_shop_images_add_soft_delete',38,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (160,'2019_07_29_132650_alter_app_relations_table_add_soft_delete',39,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (161,'2019_07_29_135840_alter_user_login_logs_table_add_soft_delete',39,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (162,'2019_08_15_121042_create_failed_jobs_table',40,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (164,'2019_09_04_104010_add_institutional_services_table',42,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (165,'2019_09_04_104012_add_institutional_contact_requests_table',42,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (166,'2019_09_05_153234_create_transaction_attachements_table',43,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (167,'2019_09_08_150709_create_old_swaps_table',43,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (168,'2019_09_09_110142_alter_shop_products_make_specs_nullable',43,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (169,'2019_09_09_123625_alter_market_report_instruments_make_nullable',43,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (170,'2019_09_10_143130_alter_trannsaction_table_remove_attachment',44,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (171,'2019_09_10_143315_alter_trannsaction_logs_table_remove_attachment',44,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (172,'2019_09_17_125836_alter_seo_drop_constraint',45,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (173,'2019_09_18_162651_create_track_emails_table',45,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (174,'2019_09_18_162728_create_track_email_links_table',45,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (175,'2019_09_26_094120_create_track_affiliate_links_table',46,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (176,'2019_09_29_153952_alter_contact_requests_table_add_country_id',46,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (177,'2019_10_01_103702_mt_group_specs_rename_product_cat_ids_column',46,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (178,'2019_10_06_080746_alter_market_report_instruments_remove_stop_level',46,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (179,'2019_10_06_091629_alter_table_instruments_add_digits',46,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (180,'2019_10_13_140647_alter_table_market_report_types_add_display_name',47,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (181,'2019_10_10_093244_create_contact_reminders_table',48,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (182,'2019_10_24_092256_alter_table_contacts_add_new_feilds',49,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (183,'2019_10_27_143257_alter_contact_requests_add_assigned_user_id',49,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (184,'2019_10_28_125933_alter_market_report_types_add_mailable',50,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (185,'2019_10_28_144454_alter_applications_add_archived',51,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (186,'2019_11_07_092710_alter_table_mt_groups_add_display_name',52,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (187,'2019_11_07_115636_alter_affiliate_website_configurations_table_edit_value_type',52,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (188,'2019_11_13_092327_alter_transactions_add_ticket_number',53,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (189,'2019_11_18_151734_alter_contacts_add_status',54,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (190,'2019_11_20_094817_alter_contact_reminders_table_add_model',55,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (191,'2019_11_24_120548_alter_contact_reminder_add_repeat_and_recipient_application_id',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (192,'2019_11_26_123909_alter_app_relations_add_manager_app_id',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (193,'2019_12_02_084449_create_app_available_groups_table',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (194,'2019_12_03_133001_add_user_verifications',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (195,'2019_12_04_131817_create_ip_access_permissions_table',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (196,'2019_12_04_163302_create_sessions_table',56,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (197,'2019_12_09_144159_alter_roles_table_add_authorized_roles',57,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (198,'2019_12_10_102655_alter_institutional_contact_requests_add_assigned_user_id',57,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (199,'2019_12_19_101211_alter_applications_table_add_indexs',58,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (200,'2019_12_19_101359_alter_users_table_add_indexs',58,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (201,'2019_12_19_101647_alter_mt_accounts_table_add_indexs',58,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (202,'2019_12_19_101705_alter_mt_groups_table_add_indexs',58,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (203,'2019_12_23_110006_create_mt_group_commissions_table',59,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (204,'2019_12_24_132215_alter_mt_group_commissions_add_nullable',60,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (205,'2019_12_30_114228_alter_sessions_table_edit_payload',61,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (206,'2020_01_05_074517_alter_table_watch_list_accounts_rename_to_watch_list_applications',62,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (207,'2020_01_05_083029_create_watch_list_mt_accounts',62,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (208,'2020_01_12_102252_alter_mt_group_commissions_table_make_referral_nullable',63,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (209,'2020_01_13_124052_create_general_configurations_table',64,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (210,'2020_01_20_134230_alter_countries_table_add_iso_country_code',65,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (211,'2014_10_12_000000_create_users_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (212,'2019_08_19_000000_create_failed_jobs_table',1,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (213,'2020_01_28_124935_create_offers_table',66,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (214,'2020_01_30_124036_create_offer_categories_table',67,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (215,'2020_01_30_124735_create_offer_components_table',67,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (216,'2020_01_30_160045_alter_error_logs_add_request',67,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (217,'2020_02_09_100945_alter_offer_table_add_2_feilds',68,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (218,'2020_02_09_103223_alter_users_table_make_feilds_nullable',68,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (219,'2020_02_13_152233_alter_user_logs_edit_created_at',68,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (220,'2020_02_14_091531_alter_app_relations_make_parent_nullable',68,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (221,'2020_02_17_075320_alter_roles_table_add_website_ads',68,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (222,'2020_02_27_130500_create_mt_agent_restrictions_table',69,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (223,'2020_03_04_115834_alter_mt_agent_restrictions_add_exception_feild',70,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (224,'2020_03_12_094450_alter_swaps_table_remove_long_short',71,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (225,'2020_03_12_095754_drop_old_swaps_table',71,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (226,'2020_03_12_120741_alter_contact_requests_add_city',72,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (227,'2020_03_19_163827_create_websockets_statistics_entries_table',73,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (228,'2020_03_22_085120_drop_themes_table',73,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (229,'2020_03_22_092725_alter_languages_add_direction_feild',73,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (230,'2020_03_22_095819_create_templates_table',73,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (231,'2020_03_25_133545_alter_contact_requests_add_message',73,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (232,'2020_03_26_162636_alter_app_available_groups_add_deleted_at',74,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (233,'2020_03_30_094623_add_deleted_at_watch_lists_table',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (234,'2020_03_30_094817_alter_watch_list_applications_table_add_deleted_at',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (235,'2020_03_30_094900_alter_watch_list_mt_accounts_table_add_deleted_at',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (236,'2020_03_30_102933_alter_trading_platforms_table_add_soft_delete',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (237,'2020_03_30_103050_alter_affiliate_website_configurations_table_add_soft_delete',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (238,'2020_03_30_104007_alter_affiliate_websites_table_add_soft_delete',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (239,'2020_03_30_104131_alter_trading_platform_configurations_table_add_soft_delete',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (240,'2020_03_30_170214_alter_user_eligibility_trials_add_soft_delete',75,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (241,'2020_03_31_112121_alter_affiliate_website_configurations_rename',76,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (242,'2020_03_31_115548_create_affiliate_website_translatable_configs_table',76,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (243,'2020_03_31_141653_alter_affiliate_website_translatable_configs_table_change_value_type',77,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (244,'2020_04_01_130943_alter_affiliate_website_configs_add_type',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (245,'2020_04_01_131239_alter_table_affiliate_website_translatable_configs_add_type',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (246,'2020_04_01_143818_alter_affiliate_website_translatable_configs_edit_value_nullable',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (247,'2020_04_08_090813_create_faq_categories_table',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (248,'2020_04_08_104742_alter_companies_table_country_id_nullable',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (249,'2020_04_08_105027_alter_company_holders_table_country_id_nullable',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (250,'2020_04_08_140204_alter_faqs_add_slug_featured_faq_category_id',78,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (252,'2020_04_14_124920_add_columns_field_to_market_report_instrument_table',79,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (253,'2020_04_15_133739_alter_roles_table_add_2_step_auth',80,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (254,'2020_04_15_142130_alter_market_report_types_add_multi_section',81,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (255,'2020_04_21_125827_alter_product_categories_add_new_colomns',82,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (256,'2020_04_23_114914_alter_institutional_contact_requests_add_message',83,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (257,'2020_04_23_122700_alter_mt_group_specs_add_authorized_regions',83,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (258,'2020_04_26_112834_create_payment_gateway_exceptions_table',84,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (259,'2020_04_30_132938_add_referral_id_and_referral_vlaue_id_to_contact_requests',85,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (260,'2020_05_03_142442_create_campaign_leads_table',86,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (261,'2020_05_03_143112_alter_contact_requests_remove_referral',86,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (262,'2020_05_03_212155_alter_careers_table_drop_add_colomns',86,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (263,'2020_05_06_110316_create_voip_extensions_table',87,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (264,'2020_05_11_112831_create_competition_tickets_table',88,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (265,'2020_05_12_131320_add_lei_number_to_compaines_table',89,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (266,'2020_05_13_140630_alter_trading_platform_configurations_rename_table_and_add_aff_website_id',90,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (267,'2020_05_14_100059_alter_trading_platform_configs_remove_unique_key',91,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (268,'2020_05_14_130116_create_payment_gateway_configs_table',92,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (269,'2020_05_17_221424_alter_instruments_table_add_icon',93,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (270,'2020_05_18_120339_alter_mt_group_specs_make_account_type_nullable',94,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (271,'2020_05_18_123721_alter_mt_group_specs_add_commissions_future',95,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (272,'2020_05_18_131547_alter_mt_group_specs_make_commission_feils_string',96,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (273,'2020_05_20_130314_alter_campaign_leads_add_country_id',97,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (274,'2020_05_21_000912_alter_transactions_table_add_external_transaction_id',98,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (275,'2020_05_21_000957_alter_transaction_logs_table_add_external_transaction_id',98,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (276,'2020_06_01_100312_alter_mt_accounts_add_label',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (277,'2020_06_06_220641_alter_mt_group_specs_add_execution_type',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (278,'2020_06_07_145715_alter_orders_data_add_extra_data',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (279,'2020_06_07_145800_alter_order_logs_data_add_extra_data',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (280,'2020_06_08_161404_alter_payment_gateways_table_add_min_withdrawal',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (281,'2020_06_11_113337_alter_mt_group_specs_nullable_comm',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (282,'2020_06_15_151010_create_partnership_leads_table',99,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (283,'2020_06_24_111602_alter_affiliate_website_configs_remove_uniqu',100,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (284,'2020_06_28_114629_alter_mt_group_specs_add_websites',101,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (285,'2020_06_28_124308_alter_mt_groups_drop_country_ids',102,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (286,'2020_06_29_121223_create_user_document_reviews_table',103,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (287,'2020_06_30_114912_alter_ib_offers_add_accounts_limit',104,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (288,'2020_06_30_145013_alter_mt_group_specs_add_featured',105,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (289,'2020_07_06_092835_create_affiliate_website_exceptions_table',106,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (290,'2020_07_06_131512_alter_instruments_table_drop_unique_symbol',107,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (291,'2020_07_09_132536_alter_swap_categories_table_add_notes',108,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (292,'2020_07_09_132526_create_theme_modes_table',109,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (293,'2020_07_13_121752_alter_product_categories_delete_comomns',110,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (294,'2020_07_14_123835_alter_product_categories_table_add_notes',111,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (295,'2020_07_15_161040_alter_mt_groups_edit_big_int',112,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (296,'2020_07_15_161050_create_mt_group_spec_swaps_table',112,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (297,'2020_07_19_122549_create_mt_account_margin_calls_table',113,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (298,'2020_07_21_114342_create_affiliate_link_keywords_table',114,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (299,'2020_07_29_124027_alter_applications_edit_approved_completed',115,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (300,'2020_08_05_084258_alter_mt_groups_table_add_notify_margin_call',115,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (301,'2020_08_05_114616_alter_payment_gateways_add_execution',116,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (302,'2020_08_09_091601_create_mt_group_allocations_table',117,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (303,'2020_08_09_092323_alter_mt_groups_add_mt_group_allocation_id',117,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (304,'2020_09_15_132728_alter_temporary_funds_add_sender_and_receiver_mt_account',118,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (305,'2020_09_16_191640_alter_payment_gateways_add_key',119,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (306,'2020_09_28_110947_alter_user_logs_url_nullable',120,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (307,'2020_09_30_155218_alter_roles_add_authorized_mt_groups',121,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (308,'2020_10_05_114414_alter_countries_add_enable',122,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (309,'2020_10_07_174412_create_app_relation_country_assigns_table',123,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (310,'2020_10_12_182725_alter_roles_add_can_register',124,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (311,'2020_10_15_100735_alter_mt_groups_add_execution_type',125,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (312,'2020_10_15_105053_alter_mt_group_specs_delete_execution_type',125,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (313,'2020_10_17_124842_alter_app_comments_make_admin_user_id_cascade',126,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (314,'2020_10_18_094403_alter_transactions_add_executed_by',127,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (315,'2020_10_18_094419_alter_transaction_logs_add_executed_by',127,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (316,'2020_10_19_074138_create_app_wallet_dailies_table',128,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (317,'2020_10_20_114024_create_transaction_comments_table',129,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (318,'2020_10_25_112316_alter_transaction_comments_add_attachment_column',130,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (319,'2020_10_28_155621_create_opportunity_options_table',131,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (320,'2020_11_01_104019_app_opportunity_options',131,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (321,'2020_11_17_131338_create_regulation_entities_table',132,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (322,'2020_11_17_144037_alter_affiliate_websites_add_regulation_entities_id',132,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (323,'2020_11_20_231108_create_promotion_sliders_table',133,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (324,'2020_11_21_001115_alter_temp_funds_add_ex_transaction_att',133,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (325,'2020_11_25_113214_alter_temp_funds_table_add_extra_data',133,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (326,'2020_12_06_115125_alter_payment_gateways_add_deposit_execution_period_and_withdrawal_execution_period',134,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (327,'2020_12_09_170344_alter_temp_funds_edit_app_payment_gateway',135,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (328,'2020_12_10_151027_add_key_column_to_account_forms_table',136,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (329,'2020_12_10_164225_create_trading_platform_numberings_table',136,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (330,'2020_12_11_202454_alter_mg_groups_add_leverage_change',136,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (331,'2020_12_14_150021_alter_account_froms_add_key_index',137,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (332,'2020_12_18_210106_dorop_shop_order_logs_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (333,'2020_12_18_210236_dorop_shop_orders_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (334,'2020_12_18_210522_dorop_shopping_carts_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (335,'2020_12_18_210723_dorop_shop_images_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (336,'2020_12_18_210926_drop_shop_products_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (337,'2020_12_18_211050_drop_shop_brands_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (338,'2020_12_18_211131_drop_shop_categories_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (339,'2020_12_18_211418_drop_ingoters_logs_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (340,'2020_12_18_211450_drop_loyality_actions_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (341,'2020_12_18_211526_drop_app_points_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (342,'2020_12_18_211555_drop_membership_types_table',138,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (343,'2020_12_20_144041_rename_user_logs_to_activity_table',139,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (344,'2020_12_20_161854_create_new_user_logs_table',140,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (345,'2020_12_22_130700_create_mt_group_forwards_table',141,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (346,'2020_12_25_002038_alter_taple_app_comments_rename_and_add_attachment',142,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (347,'2020_12_25_144736_delete_transaction_comments_and_migrate_data',142,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (348,'2020_12_25_164242_alter_contact_requests_delete_comment',142,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (349,'2020_12_25_170927_alter_partnership_leads_delete_comment',142,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (350,'2020_12_25_172135_alter_feedback_delete_comment',142,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (351,'2020_12_30_120435_alter_mt_accounts_add_hide',143,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (352,'2020_12_30_130216_alter_mt__accounts_table_edot_hide_default',144,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (353,'2020_12_31_132253_alter_mt_accountd_rename_hide',145,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (354,'2020_12_30_121421_create_educational_material_categories_table',146,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (355,'2020_12_30_145812_create_educational_materials_table',146,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (356,'2021_01_03_114656_alter_table_educational_material_categories_add_slug',146,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (357,'2021_01_03_114718_alter_table_educational_materials_add_slug',146,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (358,'2021_01_05_090338_alter_market_reports_add_slug_to_table',147,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (359,'2021_01_17_092433_alter_temporary_funds_drop_app_payment_id_fk',148,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (360,'2021_01_18_124615_create_manaf_applications_table',149,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (361,'2021_01_19_112241_alter_translations_edit_value',149,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (364,'2021_01_19_115730_create_api_keys_table',150,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (365,'2021_01_19_120822_create_api_key_access_events_table',150,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (366,'2021_01_26_103804_alter_temp_funds_add_transaction_id',151,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (367,'2021_02_04_114224_alter_mt_group_specs_add_change_leverage_allowed',152,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (368,'2021_02_04_151738_create_user_jscs_table',153,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (369,'2021_02_04_152333_alter_users_table_add_zip_code',153,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (370,'2021_02_07_140245_create_user_source_funds_table',153,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (371,'2021_02_10_170751_alter_opportunity_options_add_status',154,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (372,'2021_02_11_110203_alter_countries_tabnle_add_websites',155,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (373,'2021_02_14_105107_alter_app_payment_banks_add_currency',156,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (374,'2021_02_19_170937_create_user_us_citizens_table',157,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (375,'2021_02_27_134024_alter_partnership_leads_remove_extra_feilds',158,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (376,'2021_03_01_120947_alter_site_banking_details_add_countries',159,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (377,'2021_03_02_212317_alter_app_payment_banks_edit_swift',160,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (378,'2021_03_07_121108_create_user_politically_exposeds_table',161,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (379,'2021_03_10_210648_modify_temp_funds_add_comment',162,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (380,'2021_03_16_142905_modify_on_orders_add_executed_by',163,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (381,'2021_03_17_102425_modify_app_relation_country_assigns_edit_mt_group_id',164,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (382,'2021_03_23_213631_create_bonuses_table',165,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (383,'2021_03_25_082859_modity_app_relation_country_assigns_on_edit_application_id_to_application_ids',165,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (384,'2021_03_28_125524_modify_mt_groups_add_default_leverage',166,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (385,'2021_03_28_192757_modity_mt_groups_edit_leverage_to_json',167,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (386,'2021_03_30_205128_modify_mt_group_add_cachback',168,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (387,'2021_04_01_133407_add_countries_withdraw_to_payment_gateways_table',169,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (388,'2021_04_07_205600_modify_sliders_chnage_alignment',170,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (389,'2021_04_18_095000_drop_symbols_dictionary_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (390,'2021_04_18_105359_drop_search_enginee_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (391,'2021_04_18_112210_drop_offer_components_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (392,'2021_04_18_113255_drop_offer_categories_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (393,'2021_04_18_113848_drop_offers_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (394,'2021_04_18_134822_create_email_tags_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (395,'2021_04_20_093410_add_status_and_thumbnail_to_market_report_types',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (396,'2021_04_20_231827_add_fundamental_and_technical_and_outlook_to_market_report_instruments',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (397,'2021_04_21_110842_add_countries_to_sliders_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (398,'2021_04_21_124037_alter_languages_add_country_ids',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (399,'2021_04_25_134212_add_order_id_to_temporary_datas_table',171,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (400,'2021_05_04_133423_alter_user_jscs_table_add_trading_on_behalf',172,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (401,'2021_05_07_200144_add_uuid_to_faild_jobs',173,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (402,'2021_05_16_092138_create_educational_articles_table',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (403,'2021_05_17_084408_alter_app_payment_banks_add_bank_country_and_iban',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (404,'2021_05_18_105745_create_bank_transfer_specs_table',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (405,'2021_05_19_130958_alter_table_payment_gateway_configs_change_value',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (406,'2021_05_20_110916_add_routing_to_bank_transfer_specs_table',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (407,'2021_05_20_124824_alter_mt_group_id_cascade_on_deletel',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (408,'2021_05_20_125536_alter_ib_offers_mt_account_id_cascade_delete',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (409,'2021_05_24_120310_alter_account_number_nullble',174,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (410,'2021_05_24_130310_alter_app_wallets_cascade_currency_id',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (411,'2021_05_26_122134_create_offer_term_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (412,'2021_05_26_132134_create_offer_sections_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (413,'2021_05_30_094412_retrieve_offers',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (414,'2021_05_30_121859_create_offer_products_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (415,'2021_06_01_160355_create_offer_account_types_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (416,'2021_06_01_162208_create_offer_user_account_types_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (417,'2021_06_01_163029_create_offer_user_sections_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (418,'2021_06_02_120616_create_offer_product_affiliate_websites_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (419,'2021_06_02_124143_create_offer_product_section_default_details_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (420,'2021_06_02_124600_create_offer_logs_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (421,'2021_06_02_141202_create_offer_user_product_section_default_details_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (422,'2021_06_02_145618_create_offer_product_section_custom_details_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (423,'2021_06_02_152044_create_offer_product_section_custom_details_logs_table',175,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (424,'2021_06_09_162028_alter_offer_product_section_custom_details_table_value_nullble',176,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (425,'2021_06_09_162248_alter_offer_product_section_custom_details_table_logs_value_nullble',176,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (426,'2021_06_15_133357_alter_app_payment_banks_add_routing_column',177,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (427,'2021_06_17_163953_alter_mt_groups_add_enum_account_type',178,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (428,'2021_06_18_164442_add_managede_roles_to_roles',178,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (429,'2021_06_19_130918_create_mt_account_mam_details_table',178,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (430,'2021_06_20_154350_create_mt_account_mam_attached_table',178,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (431,'2021_06_22_093621_create_order_types_table',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (432,'2021_06_22_130640_create_genders_table',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (433,'2021_06_23_124943_modify_users_gender',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (434,'2021_06_23_132110_alter_orders_add_enum_status',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (435,'2021_06_23_144117_alter_gender_to_id',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (436,'2021_06_23_161546_alter_order_logs_change_order_to_order_type_id',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (437,'2021_06_23_231900_alter_order_logs_edit_status',179,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (438,'2021_06_25_130829_alter_ib_offers_add_offer_id',180,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (439,'2021_06_25_140218_add_request_to_api_key_access_events',180,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (440,'2021_06_27_143146_create_user_titles_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (441,'2021_06_27_152958_alter_user_jscs_change_title_to_user_title_id',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (442,'2021_06_28_100730_create_marital_statuses_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (443,'2021_06_28_133811_create_academic_qualifications_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (444,'2021_06_28_151845_create_occupations_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (445,'2021_06_28_154657_create_business_sectors_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (446,'2021_06_28_160920_create_professionalisms_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (447,'2021_06_29_114242_create_question_categories_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (448,'2021_06_29_114610_create_questions_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (449,'2021_06_29_114710_create_answers_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (450,'2021_06_29_114735_create_user_question_answers_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (451,'2021_06_30_100323_create_educational_levels_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (452,'2021_06_30_110304_create_educational_majors_table',181,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (453,'2021_06_30_152116_add_text_answer_to_user_question_answers',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (454,'2021_07_01_094340_add_missing_feilds_to_user_jscs',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (455,'2021_07_01_153327_alter_risk_rate',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (456,'2021_07_04_102806_create_restricted_ip_addresses_table',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (457,'2021_07_05_144945_add_key_to_questions',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (458,'2021_07_07_141730_add_w8_form_to_user_jscs',182,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (459,'2021_07_08_121752_create_registration_tokens_table',183,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (460,'2021_07_11_133622_create_source_of_fund_questions_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (461,'2021_07_11_133753_create_source_of_fund_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (462,'2021_07_11_133848_create_user_source_of_fund_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (463,'2021_07_11_133938_create_politically_exposed_questions_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (464,'2021_07_11_133950_create_politically_exposed_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (465,'2021_07_11_134003_create_user_politically_exposed_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (466,'2021_07_11_134106_create_us_citizenship_questions_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (467,'2021_07_11_134116_create_us_citizenship_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (468,'2021_07_11_134128_create_user_us_citizenship_answers_table',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (469,'2021_07_12_110550_modify_ib_offers_fk_edit',184,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (470,'2021_07_13_012227_add_status_to_mt_account_mam_attacheds_table',185,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (471,'2021_07_14_121354_create_company_types_table',186,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (472,'2021_07_14_131346_alter_companies_table_add_company_type_id',186,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (473,'2021_07_15_123928_change_enum_tickets_status',186,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (474,'2021_07_15_124600_change_enum_tickets_log_status',186,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (475,'2021_07_13_031552_alter_user_source_of_fund_answers_table',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (476,'2021_07_13_031619_alter_user_politically_exposed_answers_table',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (477,'2021_07_13_031641_alter_user_us_citizenship_answers_table',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (478,'2021_07_13_144738_rename_table_occupations',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (479,'2021_07_13_154807_update_user_jscs_table',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (480,'2021_07_18_090407_rename_user_us_citizenship_column',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (481,'2021_07_18_103330_create_ticket_rates',187,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (482,'2021_07_21_013252_modify_mt_group_add_whitelabel_to_accounts_types',188,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (483,'2021_07_25_121009_alter_risk_rate_set_nullable',189,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (484,'2021_07_25_155513_drop_education_levels_table',189,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (485,'2021_07_27_105917_drop_company_ownwers_table_rename_company_holder',190,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (486,'2021_07_27_203900_create_view_mt_closed_positions',191,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (487,'2021_07_28_114940_create_company_holders_owmers_documents_table',191,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (488,'2021_08_01_121418_drop_passport_id_column_from_users_and_company_holders_owners',191,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (489,'2021_08_01_145525_create_mt_open_positions_table',191,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (490,'2021_08_02_201750_modify_user_logs_remove_pasport_id',191,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (491,'2021_08_03_185144_drop_views',192,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (492,'2021_08_03_103828_create_original_transactions_table',193,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (493,'2021_08_04_220504_add_pasport_id_to_users',193,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (494,'2021_08_08_114519_modity_mt_group_add_enum_account_types',194,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (495,'2021_08_08_095556_create_ticket_tags_table',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (496,'2021_08_09_142241_drop_fax_column_company_profile',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (497,'2021_08_09_214511_create_user_ticket_tags_table',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (498,'2021_08_11_132602_change_enum_status_ticket_table',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (499,'2021_08_11_132642_change_enum_status_ticket_logs_table',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (500,'2021_08_15_014830_add_passport_id_to_user_jscs_table',195,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (501,'2021_08_17_101714_create_ticket_conversation_attachments_table',196,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (502,'2021_08_18_124619_drop_jsc_question_answers_tabels',197,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (503,'2021_08_22_112134_add_order_cat_to_faq_categories',198,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (504,'2021_08_24_103834_modity_user_jsc_rename_marital_statuse_id_to_marital_status_id',199,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (505,'2021_08_27_211713_add_notify_big_deposit_t_mt_groups',200,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (506,'2021_08_17_172513_create_webinars_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (507,'2021_08_18_221045_create_webinar_assignees_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (508,'2021_08_19_092047_create_webinar_entities_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (509,'2021_08_19_130822_create_user_webinars_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (510,'2021_08_19_134101_create_campaign_templates_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (511,'2021_08_19_161411_create_campaigns_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (512,'2021_08_22_104926_create_campaign_referral_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (513,'2021_08_23_122245_create_campaign_views_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (514,'2021_08_25_090918_create_app_parent_relations_table',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (515,'2021_08_30_142753_alter_ticket_enum_statuses',201,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (516,'2021_09_02_144213_alter_user_jscs_academic_qualification_to_text',202,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (517,'2021_09_06_131707_alter_orders_table_add_email_tag_id',203,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (518,'2021_09_09_144845_alter_campaigns_table_add_name',204,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (519,'2021_09_16_084045_alter_transaction_add_app_wallet_id',205,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (520,'2021_09_16_092310_add_withdrawal_fees_payment_gateway_exceptions',206,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (521,'2021_09_13_134619_add_expiry_date_to_user_jscs',207,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (522,'2021_09_14_105509_create_tutorial_videos',207,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (523,'2021_09_19_121858_add_extintion_campaign_views',207,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (524,'2021_09_20_121147_alter_app_relation_country_assigns_add_parent_app_id',207,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (525,'2021_09_21_142302_add_verified_to_application',208,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (526,'2021_09_24_051947_create_states_table',208,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (527,'2021_09_26_085023_add_city_to_user_jscs',208,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (528,'2021_09_29_101125_add_business_country_to_user_jscs',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (529,'2021_10_03_120115_add_affiliate_website_id_to_source_of_fund_answers_table',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (530,'2021_10_04_101331_add_extra_field_to_user_jscs',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (531,'2021_10_04_114449_create_politically_person_questions_table',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (532,'2021_10_04_114603_create_politically_person_answers_table',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (533,'2021_10_04_122402_create_user_politically_person_answers_table',209,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (534,'2021_10_06_203843_modify_id_on_email_tags',210,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (535,'2021_10_04_165011_create_page_views_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (536,'2021_10_05_152504_alter_applications_table_add_suspended_status',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (537,'2021_10_05_153135_add_withdrawal_icon_to_payment_gateways_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (538,'2021_10_06_105615_add_affiliate_website_id_to_mt_group_specs_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (539,'2021_10_06_125024_add_mt_group_specs_id_forign_to_offer_product_section_default_details_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (540,'2021_10_07_094247_alter_user_jscs_add_real_beneficiary_name',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (541,'2021_10_07_121228_add_mt_group_specs_id_forign_to_offer_user_account_types_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (542,'2021_10_07_122637_add_mt_group_specs_id_forign_to_offer_user_product_section_default_details_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (543,'2021_10_07_122843_add_mt_group_specs_id_forign_to_offer_product_section_custom_details_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (544,'2021_10_07_122938_add_mt_group_specs_id_forign_to_offer_product_section_custom_details_logs_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (545,'2021_10_07_131500_rename_mt_group_specs_table',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (546,'2021_10_10_100840_add_is_ib_offer_to_offer_account_type',211,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (547,'2021_10_14_092435_add_classification_to_offer_account_types',212,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (548,'2021_10_14_111805_alter_offer_account_types_modify_classification',213,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (549,'2021_10_13_141720_alter_user_jsc_add_political_position',214,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (550,'2021_10_25_112646_alter_user_jscs_to_user_extra_details',215,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (552,'2021_10_27_093935_create_provinces_table',216,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (553,'2021_10_27_094037_create_cities_table',216,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (554,'2021_10_13_113000_create_cellxpert_affiliate_tags_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (555,'2021_10_27_094040_add_company_to_user_jscs_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (556,'2021_10_31_120746_create_application_status_tags_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (557,'2021_10_31_121804_create_archived_applications_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (558,'2021_10_31_121824_create_suspended_applications_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (559,'2021_10_31_121921_create_disabled_applications_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (560,'2021_11_08_203732_alter_email_tags_add_websites_ids',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (561,'2021_11_08_221512_create_email_tag_sub_types_table',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (562,'2021_11_11_095913_alter_user_extras_table_add_province_id_column',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (563,'2021_11_11_130549_alter_user_extras_table_add_city_column',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (564,'2021_11_14_094909_alter_user_extras_table_add_business_province_id',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (565,'2021_11_14_115357_alter_user_extras_table_drop_state_id_and_business_city_columns',217,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (566,'2021_11_17_150108_create_acuity_logs_table',218,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (567,'2021_11_24_152023_add_column_message_to_campaign_leads_table',219,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (568,'2021_11_24_212625_alter_city_delete_country_id',219,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (569,'2021_11_28_164040_alter_mt_groups_add_allow_levarage_on_reg',219,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (570,'2021_08_15_124337_create_fcm_tokens_table',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (571,'2021_08_28_170909_create_fcm_notifications_table',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (572,'2021_08_30_122752_add_identifier_to_fcms_table',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (573,'2021_11_21_153826_create_unread_notifications_table',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (574,'2021_11_24_151436_alter_mt_groups_table_add_margin_level',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (575,'2021_11_28_145728_alter_user_extras_add_business_city',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (576,'2021_12_06_154445_alter_educational_major_in_user_extras',220,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (577,'2019_08_20_085221_create_notifications_table',221,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (578,'2021_12_12_095623_deop_education_majiour',222,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (579,'2021_12_15_112221_modify_on_transactions_add_usd_amount',223,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (580,'2021_12_16_143152_create_mt_comments_actions_table',224,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (581,'2021_12_29_113128_alter_mt_accounts_edit_login_bigint',225,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (582,'2021_12_30_113631_create_calls_history_table',226,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (583,'2022_01_04_160525_alter_error_logs_modify_error',227,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (584,'2022_01_04_172031_modify_app_relation_country_assigns_add_app_typels',228,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (585,'2022_01_03_142951_create_mt_tags_table',229,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (586,'2022_01_03_155128_create_cronjob_tracking_log',229,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (587,'2022_01_04_092131_alter_calls_history_table',229,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (588,'2022_01_05_171816_alter_call_history',229,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (589,'2022_01_19_113107_add_status_column_to_contact_reminders_table',230,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (590,'2022_01_26_103559_add_nationality_column_to_countries_table',230,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (591,'2022_01_27_121308_alter_contact_reminders_modity_contact_time',230,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (592,'2022_01_20_132750_create_classification_options_table',231,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (593,'2022_01_23_104829_create_app_classification_options_table',231,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (594,'2020_04_08_151027_create_careers_table',232,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (595,'2022_02_06_095350_alter_comments_table_add_column_action_type',233,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (596,'2022_01_30_094246_create_group_tags_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (597,'2022_01_30_115130_create_group_tag_categories_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (598,'2022_02_08_222338_alter_webinars_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (599,'2022_02_08_223908_create_webinar_guest_users_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (600,'2022_02_08_224317_alter_user_webinars_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (601,'2022_02_08_224451_alter_user_webinars_rename_table_name',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (602,'2022_02_27_083115_create_facebook_leads_forms_table',234,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (603,'2022_01_04_090710_create_company_extras_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (604,'2022_01_04_091010_create_company_holders_owners_extras_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (605,'2022_01_04_101810_create_company_authorized_signatories_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (606,'2022_01_04_102357_create_company_authorized_signatory_documents_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (607,'2022_01_08_194328_create_company_managers_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (608,'2022_01_08_194411_create_company_manager_documents_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (609,'2022_01_09_205750_create_company_authorized_individuals_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (610,'2022_01_09_220142_create_company_authorized_individual_documents_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (611,'2022_01_10_111027_create_company_documents_table',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (612,'2022_02_14_111530_alter_comapny_extras_dates',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (613,'2022_02_19_210952_alter_company_extras-add_sector_name',235,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (614,'2022_01_30_084527_create_mail_templates_table',236,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (615,'2022_01_31_105721_create_action_to_client_logs_table',236,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (616,'2022_03_02_122521_alter_comments_add_default_to_action_type',237,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (617,'2022_03_02_140032_alter_user_activities_object_id_table',238,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (618,'2022_01_18_210847_create_transaction_internal_systems_table',239,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (619,'2022_03_05_175821_modify_offer_account_types_edit_min_size_lot',240,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (620,'2022_03_07_132302_alter_jo_corporate_nullable_fields',241,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (621,'2022_03_07_150939_alter_asic_questions_add_new_fields',241,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (622,'2022_03_14_145405_modify_mt_groups_on_account_types',241,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (623,'2022_03_15_001353_alter_eligibility_trials_add_changed_at_field',241,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (624,'2022_03_16_141145_alter_payment_exceptions_add_new_fields',242,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (625,'2022_03_10_085744_create_get_parent_hierarchy_function',243,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (626,'2022_03_10_085833_create_get_follower_hierarchy_function',243,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (627,'2022_03_23_141210_create_comment_logs_table',244,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (628,'2022_03_30_080754_add_disabled_column_to_mt_accounts_table',245,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (629,'2022_03_31_090609_add_ib_settings_column_to_mt_agent_restrictions_table',246,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (630,'2022_04_03_095828_add_application_id_column_to_mt_agent_restrictions_table',246,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (631,'2022_04_04_141554_create_payment_method_webhook_logs_table',247,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (632,'2022_04_18_113547_alter_notifications_modify_data',248,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (633,'2022_04_20_120256_create_seminars_table',249,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (634,'2022_04_20_120903_create_seminar_users_table',249,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (635,'2022_04_21_210518_modify_seminar_users_add_source',250,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (636,'2022_05_12_085232_alter_mt_groups_modify_account_types',251,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (637,'2022_05_12_161201_alter_mt_groups_add_allow_transfer_from_mt',252,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (638,'2022_05_12_161349_alter_mt_groups_modify_account_types_remove_slave',252,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (639,'2022_04_28_131630_add_column_bank_code_to_site_banking_details_table',253,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (640,'2022_05_10_091638_create_newsrooms_table',253,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (641,'2022_05_17_101028_create_referral_links_configs_table',254,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (642,'2022_05_19_105048_add_column_follower_update_at_to_app_relations',255,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (643,'2022_04_20_092905_alter_transactions_table_add_balance_field',256,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (644,'2022_06_01_210454_alter_mt_agent_restrictions_make_ib_settings_nullable',257,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (645,'2022_06_02_111746_alter_promotion_slider_add_countries',258,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (646,'2022_06_01_084242_alter_user_extras_add_citizenship_confirmation',259,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (647,'2022_06_07_114040_add_debug_to_error_logs',260,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (648,'2022_06_08_145116_unique_email_constraint',261,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (649,'2022_06_01_210335_add_resolved_column_to_comments_table',262,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (650,'2022_06_09_113503_alter_educational_articles_modify_description',263,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (651,'2022_06_09_095623_create_transaction_types_table',264,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (652,'2022_06_09_110459_alter_transactions_add_transaction_type_id',264,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (653,'2022_06_12_125807_alter_transaction_logs_add_transaction_type_id',264,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (654,'2022_06_22_151001_create_new_license_confirmations_table',265,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (655,'2022_06_28_113327_alter_user_extras_table',266,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (656,'2022_07_03_101231_create_whitelisted_ips_table',267,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (657,'2019_12_14_000001_create_personal_access_tokens_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (658,'2022_03_13_100824_create_permission_categories_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (659,'2022_03_13_105550_create_micro_permissions_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (660,'2022_03_13_105614_create_micro_roles_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (661,'2022_03_13_105744_create_user_permission_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (662,'2022_03_13_105801_create_role_permission_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (663,'2022_03_13_110229_create_role_settings_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (664,'2022_03_13_110251_create_role_role_setting_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (665,'2022_03_13_110458_create_action_users_roles_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (666,'2022_03_13_110546_create_user_access_country_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (667,'2022_03_14_073418_create_user_access_website_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (668,'2022_03_14_094200_create_role_website_settings_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (669,'2022_03_29_130322_create_user_denied_permission',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (670,'2022_04_14_123657_create_document_types_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (671,'2022_04_14_123658_add_type_id_column_to_user_documents_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (672,'2022_04_27_115011_create_manaf_logs_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (673,'2022_05_08_152221_add_site_bank_id_column_to_transactions_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (674,'2022_05_11_163656_add_real_account_number_column_to_site_banking_details_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (675,'2022_05_25_132031_add_featured_column_to_tutorial_videos_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (676,'2022_05_29_065848_create_reset_passwords_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (677,'2022_05_29_065906_create_user_otps_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (678,'2022_06_02_130739_add_offer_account_type_id_to_contracts_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (679,'2022_06_06_084859_create_branches_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (680,'2022_06_06_084924_create_sub_branches_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (681,'2022_06_06_084947_create_contact_branch_details_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (682,'2022_06_08_125003_alter_table_user_activities_change_user_id',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (683,'2022_06_19_082236_add_columns_portal_domain_and_website_domain_to_affiliate_websites_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (684,'2022_06_19_131730_create_account_types_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (685,'2022_06_19_131731_alter_contracts_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (686,'2022_06_19_141353_add_description_columns_to_product_categories_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (687,'2022_07_04_092304_create_whitelabels_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (688,'2022_07_04_092305_create_whitelabel_transactions_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (689,'2022_07_05_082209_add_extra_details_column_to_transactions_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (690,'2022_07_14_115845_drop_manaf_logs_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (691,'2022_07_14_121538_add_alternative_payment_gateway_id_to_payment_gateways',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (692,'2022_07_18_102204_add_alternative_payment_method_id_to_payment_gateway_exceptions_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (693,'2022_07_19_094054_create_whitelabel_users_table',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (694,'2022_07_19_163324_alter_table_user_extras_change_religion_column',268,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (695,'2022_07_21_122346_add_internal_account_name_column_to_offer_account_types_table',269,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (696,'2022_07_24_095524_alter_company_type_add_websites_column',270,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (697,'2022_07_31_153322_create_webhook_logs_table',271,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (698,'2022_08_02_111731_create_user_term_confirmations_table',272,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (699,'2022_08_04_101545_add_iso_column_to_affiliate_websites_table',272,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (700,'2022_08_05_152624_alter_error_logs_modify_request',273,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (701,'2022_08_10_115908_add_partial_amount_and_partial_currency_to_temporary_funds_table',274,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (702,'2022_08_14_094112_alter_webinarst_modify_agenda',275,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (703,'2022_08_18_112029_add_website_to_newsroom_table',276,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (704,'2022_08_04_141924_create_sales_targets_table',277,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (705,'2022_07_27_094526_create_popular_instruments_table',278,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (706,'2022_08_02_114315_alter_type',278,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (707,'2022_08_25_154418_alter_add_email_send_flage_to_webinar_users',279,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (708,'2022_08_17_160955_alter_offer_account_types_change_classification',280,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (709,'2022_08_22_102743_delete_source_of_income_from_corporate_jyc_applications_table',280,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (710,'2022_08_23_154951_create_mt_groups_shared_table',280,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (711,'2022_08_30_144531_add_visibility_column_to_account_forms',281,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (712,'2022_08_18_090740_alter_swap_categories_table',282,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (713,'2022_09_01_111052_migrate_partnership_confirmation',282,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (714,'2022_09_01_130531_alter_user_extras_delete_username',282,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (715,'2022_08_31_155958_alter_table_webinar_users',283,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (716,'2022_08_15_163606_create_meta_trader_views',284,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (717,'2022_09_07_092252_alter_promotion_sliders_table_add_app_types',284,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (718,'2022_08_23_121220_create_equity_report_viewa',285,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (719,'2022_09_11_111619_alter_seminar_user_add_email_sent',285,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (720,'2022_09_14_132616_create_idwise_bulk_users_table',285,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (721,'2022_09_12_100023_none_registered_clients_tickets_table',286,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (722,'2022_09_30_105808_add_column_documents_verification_passed_to_user_extras_table',286,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (723,'2022_10_02_142316_add_column_idwise_journey_id_to_user_extras_table',287,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (724,'2022_10_03_150311_add_documents_verification_to_user_extras_table',288,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (725,'2022_10_03_160633_add_documents_verification_passed_to_user_extras_table',289,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (727,'2022_10_05_094750_alter_column_documents_verification_passed_in_user_extras_table',290,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (728,'2022_10_06_132104_create_user_archived_chats_table',291,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (729,'2022_10_06_132514_create_user_archived_chat_conversations_table',291,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (730,'2022_10_12_105214_add_room_id_to_user_archived_chats_table',291,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (731,'2022_08_17_062803_add_slug_column_to_faq_categories_table',292,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (733,'2022_10_23_092830_alter_table_transactions_add_executed_at',293,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (735,'2022_10_23_092830_alter_table_transactions_add_executed_at',293,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (738,'2022_02_21_124933__create_offer_scenarios_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (741,'2022_02_21_124934_create_offer_configs_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (744,'2022_02_27_152555_create_symbol_groups_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (747,'2022_02_27_152735_create_securities_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (750,'2022_02_27_153826_create_symbols_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (753,'2022_02_27_154505_create_security_symbol_groups_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (756,'2022_02_28_144247_create_application_sales_commissions_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (759,'2022_02_28_152234_create_offer_config_details_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (762,'2022_03_01_133642_create_app_offers_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (765,'2022_03_01_133643_create_ib_offer_scenarios_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (768,'2022_03_02_155923_create_ib_offer_config_details_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (771,'2022_03_12_081323_create_app_available_offers_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (774,'2022_03_14_201019_create_commission_transactions_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (777,'2022_04_04_104602_alter_securities_table_add_exchangeable_column',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (780,'2022_04_04_104938_alter_symbols_table_add_profit_currency_column',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (783,'2022_05_15_113721_alter_commission_transaction_table_add_entry',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (786,'2022_06_05_160806_alter_app_avilable_offers_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (789,'2022_06_16_111006_create_app_offers_log_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (792,'2022_06_19_104536_alter_app_offer_table_add_comment',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (795,'2022_06_21_144006_alter_mt_groups_table_add_offer_config_id',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (798,'2022_06_22_152147_create_ib_codes_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (801,'2022_07_03_162340_alter_app_offers_table_add_culumn_deduct_scalping',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (804,'2022_07_13_161132_alter_commission_transaction_table_add_position_id',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (807,'2022_10_19_111206_create_flag_types_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (810,'2022_10_19_151723_create_flag_type_logs_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (813,'2022_10_20_150733_alter_table_app_offers_log',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (816,'2022_10_24_092100_alter_app_offers_change_comment_type',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (819,'2022_10_30_084939_alter_app_offer_table_add_terms_id_column',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (822,'2022_10_31_132931_alter_table_email_tags_change_text_datatype',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (825,'2022_11_01_071418_alter_bank_name_in_app_payment_banks_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (828,'2022_11_01_080632_move_cellulant_thunderx_instant_to_app_payment_banks_table',294,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (830,'2022_11_07_110026_alter_app_relation_country_assigns_table_add_ctitizenship',295,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (832,'2022_11_08_081229_modify_sessions_table',296,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (833,'2022_11_08_081900_modify_sessions_table_add_index_last_activity',297,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (836,'2022_11_07_093746_create_cron_job_logs_table',298,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (838,'2022_11_02_122620_alter_roles_table_add_check_department_manager',299,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (841,'2022_11_06_155336_create_temporary_assigned_leads_table',299,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (844,'2022_11_07_152125_create_allocation_agent_commission_view',299,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (847,'2022_11_07_191706_create_internal_requests_table',299,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (850,'2022_11_10_141810_alter_user_extras_add_new_columns',299,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (853,'2022_11_16_101224_alter_add_canceled_at_to_temp_assign',300,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (854,'2022_11_20_113421_alter_campaign_leads_modify_phone_nullable',301,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (856,'2022_11_09_153613_alter_affiliate_link_keywords_table_add_group_id',302,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (859,'2022_11_21_090437_add_timezone_column_to_countries_table',302,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (862,'2022_11_23_154103_alter_countries_add_timezone_id',302,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (865,'2022_11_27_121212_alter_mt5_allocation_agent_commission_report',302,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (868,'2022_11_20_124821_ater_app_offers_table_add_commission_model',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (871,'2022_11_23_004738_alter_app_payment_banks_add_new_columns',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (874,'2022_11_23_093741_alter_mt_agent_restrictions_table_add_exception_group_ids',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (877,'2022_11_28_124036_add_alter_users_table_add_timezone_id',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (880,'2022_11_29_133316_create_activity_log_table',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (883,'2022_11_29_133317_add_event_column_to_activity_log_table',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (886,'2022_11_29_133318_add_batch_uuid_column_to_activity_log_table',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (889,'2022_11_30_102730_alter_mt5_allocation_agent_commission_view',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (895,'2022_12_01_101957_alter_company_holder_extras',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (898,'2022_12_04_093331_alter_transaction_types_table_add_description',303,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (901,'2022_12_05_084931_modify_transactions_add_proceed_by',304,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (904,'2022_12_08_101609_alter_mt_group_platform_add_index',305,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (907,'2022_12_06_080731_create_material_categories_table',306,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (910,'2022_12_06_091509_create_material_dimensions_table',306,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (913,'2022_12_06_095612_create_marketing_materials_table',306,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (916,'2022_12_08_102802_create_aml_result_table',306,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (919,'2022_12_06_145756_alter_offer_scenario_table_add_calculation_based',307,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (922,'2022_12_06_151636_alter_offer_config_details_table_add_symbol_id',307,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (925,'2022_12_08_140800_create_commission_system_config_table',307,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (928,'2022_12_11_151541_alter_translation_add_index',307,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (931,'2022_12_12_134830_alter_add_soft_deletes_to_marketing_materials',307,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (932,'2022_12_14_153939_modify_campaign_leads_add_birthdate',308,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (934,'2022_12_06_145904_alter_user_extras_table_add_serial_number_id_card_number_columns',309,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (937,'2022_12_15_123617_alter_payment_gateways_add_financeable',309,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (940,'2022_12_20_214400_change_political_table_name_and_add_questions',310,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (943,'2022_12_27_090306_alter_material_dimensions_add_name',311,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (946,'2022_12_27_104433_modify_affiliate_websites_add_crm_name',312,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (949,'2022_12_28_074655_alter_user_extras_remove_some_comlomns',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (952,'2022_12_28_112355_drop_templates_table',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (955,'2022_12_28_121249_drop_whitelist_ips',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (958,'2022_12_28_143936_drop_restricted_ip_addresses_table',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (961,'2022_12_28_145121_drop_general_config_table',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (964,'2022_12_28_152843_drop_bonus_table',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (967,'2022_12_29_094006_drop_old_ib_offer_tables',313,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (970,'2023_01_03_151512_alter_roles_remove2_factor',314,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (973,'2023_01_03_151712_drop_ip_access_permission',314,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (975,'2023_01_10_145500_alter_roles_add_index',315,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (976,'2023_01_19_101351_create_country_entity_risk_levels_table',316,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (979,'2023_01_17_143928_create_application_mt_account_limit',317,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (982,'2023_01_19_092617_alter_app_relation_country_assigns_add_column',317,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (985,'2023_02_01_073843_alter_regulation_entities_make_country_ids_nullable',318,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (988,'2023_01_31_095226_add_color_column_to_falg_type_table',319,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (991,'2023_01_31_112622_add_color_column_to_falg_type_logs_table',319,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (994,'2023_01_31_162328_alter_app_relation_country_assigns_add_website_column',319,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (997,'2023_02_01_115446_alter_company_holders_owners_extras_add_fields',319,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1000,'2023_02_02_151551_alter_table_countries_add_nationality_code',319,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1003,'2023_02_08_151026_add_new_coulmn_to_user_extras',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1006,'2023_02_12_153315_alter_add_affiliate_website_to_seminars_table',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1009,'2023_02_15_154202_alter_app_relation_table_add_comment',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1012,'2023_02_16_090525_create_app_relation_logs_table',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1015,'2023_02_16_093344_add_last_traded_date_column_to_mt_accounts_table',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1018,'2023_02_17_132809_alter_table_app_relation_logs_add_executed_by',320,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1021,'2023_02_20_114049_add_ip_address_to_activity_log_table',321,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1024,'2023_02_20_135611_alter_mt_groups_add_aff_website_id',322,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1027,'2023_01_22_120454_alter_contact_branch_details_table',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1030,'2023_01_22_150742_rename_website_ids_column_to_websites_in_branches_table',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1033,'2023_02_07_125616_create_affiliate_website_config_keys_table',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1036,'2023_02_08_114214_create_affiliate_website_has_config_keys',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1039,'2023_02_12_121600_add_description_to_regulation_entities_table',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1042,'2023_02_20_094123_add_brief_column_to_offer_account_types_table',323,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1045,'2023_02_26_134623_create_cellxpert_leads_table',324,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1048,'2023_02_26_135926_create_cellxpert_registrations_table',324,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1051,'2023_02_26_140436_create_cellxpert_transactions_table',324,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1054,'2023_02_26_141022_create_cellxpert_deals_table',324,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1057,'2023_03_01_084354_create_media_table',325,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1060,'2023_03_03_145607_create_cellxper_accounts',326,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1063,'2023_03_06_131502_create_affiliate_users',327,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1065,'2023_03_06_120042_create_user_subscriptions_table',328,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1067,'2023_03_08_093207_alter_cellxpert_tables_add_foriegn_user_id',328,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1069,'2023_03_08_153537_alter_tickets_table_add_closed_by',328,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1071,'2023_03_11_184114_add_camp_leads_aff_websites',329,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1074,'2023_03_12_122210_alter_tickets_table_remove_closed_by_column',329,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1075,'2022_12_01_074857_modify_equity_report_view',330,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1078,'2023_02_27_125425_add_countable_column_to_languages_table',331,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1081,'2023_02_19_100456_create_offer_scenario_groups',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1084,'2023_02_19_132924_alter_offer_scenario_table_add_group_id',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1087,'2023_02_20_113230_create_agent_categories_table',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1090,'2023_02_20_153137_alter_offers_scenarios_table_remove_account_type',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1093,'2023_02_22_142219_create_app_offer_scenario_groups_table',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1096,'2023_02_23_155950_alter_offer_scenarions_table_add_currency',332,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1097,'2023_02_26_085015_rename_offer_config_details_table',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1099,'2023_02_27_101907_alter_ib_offer_scenario_details_table_add_column',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1101,'2023_02_28_122026_alter_app_offer_table_add_categorization_type',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1103,'2023_03_02_092321_alter_app_offer_table_add_column_agent_category_id',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1105,'2023_03_02_130926_alter_app_avilable_offer_table_change_column',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1107,'2023_03_05_163801_alter_commission_transation_table',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1109,'2023_03_12_150213_alter_webinar_guest_users_account_manager',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1111,'2023_03_14_152706_alter_mt_groups_delete_allow_withdraw',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1113,'2023_03_19_130910_create_offer_scenario_applications',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1115,'2023_03_19_155804_alter_table_add_account_manager_id_to_transactions_table',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1117,'2023_03_20_124254_rename_and_add_columns_in_user_extra_table',333,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1120,'2023_03_28_111311_drop_columns',334,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1123,'2023_03_23_123841_drop_cellxpert_affiliate_tags_table',335,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1126,'2023_03_23_092549_alter_add_account_manager_to_seminars_users_table',336,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1129,'2023_03_23_093444_alter_add_affiliate_website_id_to_seminar_users_table',336,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1132,'2023_04_05_141329_alter_add_status_to_seminar_users',336,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1135,'2023_04_06_114626_alter_campagin_leads_table_change_foreign_key',336,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1138,'2016_06_01_000001_create_oauth_auth_codes_table',337,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1141,'2016_06_01_000002_create_oauth_access_tokens_table',338,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1144,'2016_06_01_000003_create_oauth_refresh_tokens_table',338,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1147,'2016_06_01_000004_create_oauth_clients_table',338,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1150,'2016_06_01_000005_create_oauth_personal_access_clients_table',338,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1153,'2023_04_11_100354_alter_update_role_id_to_transaction_logs',339,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1156,'2023_04_11_100958_alter_update_role_id_to_order_logs',339,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1159,'2023_04_11_101351_alter_update_role_id_product_to_order_logs',339,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1162,'2023_04_11_124826_alter_webinar_leads_table_add_status',339,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1165,'2023_04_12_094456_alter_add_start_end_date_to_seminars',340,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1168,'2018_08_08_100000_create_telescope_entries_table',341,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1171,'2023_05_02_155702_alter_mt_group_table_add_complince_report_check',342,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1174,'2023_05_02_145048_alter_mt_groups_table_add_margin_level_type',343,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1177,'2023_05_08_114053_add_balances_column_to_mt_groups_table',343,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1181,'2023_05_23_093537_alter_app_offer_table_add_created_by_column',344,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1185,'2023_05_23_102643_alter_offer_terms_and_conditions_table_add_status',344,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1189,'2023_05_23_113623_alter_offer_scenario_group_table_add_terms_id',344,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1193,'2023_05_30_180136_add_index_user_login_logs',345,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1197,'2023_05_30_180249_add_index_symbols_to_mt5_prices',345,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1201,'2023_05_30_185034_add_index_mt5_deals_to_time',345,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1205,'2023_05_30_190031_alter_app_types_add_index_name',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1209,'2023_05_30_190436_alter_affiliate_link_keywords_add_index_keyword',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1213,'2023_05_30_191744_add_index_to_payment_gateways',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1217,'2023_06_02_090539_add_index_ser_subscriptions_key',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1221,'2023_06_02_113809_add_index_app_wallet_dailies_to_created_at',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1225,'2023_06_02_142607_alter_comments_utf8mb4_unicode_ci_to_comment',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1229,'2023_06_02_142833_alter_tickets_utf8mb4_unicode_ci_to_description',346,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1233,'2023_05_24_085004_alter_app_offers_table_add_trading_platfom_ids',347,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1237,'2023_05_29_120628_alter_commission_trasactions_table_add_columns',347,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1241,'2023_06_12_123738_create_mt_details_view',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1245,'2023_06_13_111318_create_cellxpert_default_rules_table',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1249,'2023_06_13_141043_create_bitcoin_addresses_table',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1253,'2023_06_13_161100_create_cellxpert_sales_rules_table',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1257,'2023_06_14_140004_alter_mt_groups_shared_add_app_id',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1261,'2023_06_16_110721_alter_user_extras_add_username',348,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1265,'2022_08_31_061239_create_permission_tables',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1269,'2022_10_09_091847_create_static_translation_keys_table',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1273,'2022_11_02_133238_create_static_translation_values_table',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1277,'2022_11_02_133239_create_static_translation_tags_table',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1281,'2022_11_02_133240_create_language_has_static_translation_table',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1285,'2022_11_06_101551_create_tag_has_static_translations_table',349,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1289,'2022_12_18_092405_create_user_preferences_table',350,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1301,'2023_06_19_123412_create_departments_table',353,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1305,'2023_06_19_160614_alter_app_offer_log_table_add_deduct_scalping_column',353,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1309,'2023_06_19_164804_alter_careers_table',353,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1313,'2023_06_21_145533_alter_app_offer_table_add_display_name',353,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1317,'2023_07_02_140320_alter_temp_funds_add_attempts',354,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1321,'2023_04_17_115804_alter_rename_ib_restriction_table',355,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1325,'2023_06_18_152256_alter_mt_groups_table',355,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1329,'2023_07_04_141738_add_base_currency_to_symbols_table',355,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1333,'2023_07_06_091219_alter_symbols_table_add_digits',355,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1339,'2022_12_06_145601_create_activity_log_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1342,'2022_12_06_145602_add_event_column_to_activity_log_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1345,'2022_12_06_145603_add_batch_uuid_column_to_activity_log_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1348,'2022_12_27_141718_checnge_featured_column_in_faqs_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1351,'2022_12_28_100633_alter_api_roles_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1354,'2022_12_28_110427_add_display_name_column_to_api_roles_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1357,'2022_12_29_122432_change_is_walletable_column_in_currencies_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1360,'2023_01_04_151423_create_user_has_countries_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1363,'2023_01_04_152251_create_user_has_affiliate_websites_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1366,'2023_01_05_134315_alter_fcms_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1369,'2023_01_10_145008_add_softdelete_column_to_application_sales_commissions_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1372,'2023_01_15_094631_create_api_role_groups_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1375,'2023_01_15_094845_create_role_has_groups_table',356,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1376,'2023_07_13_100000_create_telescope_entries_table',357,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1377,'2023_07_12_131347_alter_mt_groups_add_allow_request_swap',358,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1381,'2023_07_17_121644_alter_referral_hash_edit_unicode_application',358,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1385,'2023_07_26_114349_alter_sales_target_tble_add_total_deposits',359,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1389,'2023_07_28_115634_create_cronjob_configurations_table',359,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1393,'2023_07_29_173023_alter_roles_add_authorized_am',359,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1397,'2023_08_05_124630_add_index_to_key_transaction_types',360,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1401,'2023_08_05_130330_add_index_aff_websites_tables',360,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1405,'2023_08_05_130556_add_index_aff_website_config_tables',61,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1409,'2023_08_02_161731_alter_campaign_leads_add_app_type_column',361,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1413,'2023_08_13_184638_alter_affiliate_websites_add_alias',362,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1417,'2023_08_14_160044_alter_countries_table_add_country_number',363,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1421,'2023_08_15_153340_add_individual_kyc_id_column_to_manaf_applications_table',363,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1425,'2023_08_16_132139_add_cellxpert_applications',363,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1429,'2023_08_19_155715_alter_user_login_logs_add_more_fields',363,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1433,'2023_08_19_221540_add_index_to_transactions_created_at',364,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1436,'2023_06_19_091448_create_user_favorite_instruments_table',365,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1437,'2023_08_23_094644_alter_payment_gateways_add_allow_instant_withdraw',366,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1438,'2023_08_24_114645_alter_payment_gateways_edit_execution_and_allow_instant_withdraw',367,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1439,'2023_08_11_115003_create_oauth_client_config_keys_table',368,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1440,'2023_08_13_112433_create_oauth_client_configs_table',368,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1441,'2023_07_24_104216_create_trading_servers_table',369,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1442,'2023_07_24_105000_create_trading_server_configs_table',369,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1443,'2023_07_24_144831_add_trading_server_id_column_to_mt_groups_table',369,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1444,'2023_08_24_093712_alter_add_orders_unique',370,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1445,'2023_08_24_093712_alter_comments_add_unique',371,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1446,'2023_08_25_124552_alter_whitelabel_transactions_add_ip_address',371,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1447,'2023_08_31_102717_add_index_to_jobs',372,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1448,'2023_01_19_172911_create_application_manager_types_table',373,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1449,'2023_01_20_171854_create_application_manager_table',374,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1450,'2023_08_30_150154_alter_bitcoin_addresses_add_extra_details_and_created_columns',375,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1451,'2023_09_03_140804_alter_bitcoin_addresses_table_add_nullable_to_address_column',375,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1452,'2023_09_06_101158_add_email_sent_column_to_market_reports_table',375,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1453,'2023_08_13_162810_alter_promotion_sliders_add_order_type_column',376,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1454,'2023_09_07_145600_alter_countries_add_index',377,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1455,'2023_09_09_215912_add_display_name_to_trading_servers_table',377,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1456,'2023_09_11_122954_create_whitelabel_trading_platforms_table',378,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1457,'2023_09_11_152313_alter_whitelabels_drop_allowed_trading_platforms',378,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1458,'2023_08_23_104428_alter_mt_groups_table_add_upload_document',379,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1459,'2023_09_17_094026_create_exchange_rates_table',380,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1460,'2023_07_17_091723_alter_table_seminars_add_new_columns',381,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1461,'2023_09_22_140824_add_withdraw_with_no_deposit_column_to_payment_gateways_table',381,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1462,'2023_09_27_130705_alter_mt_agent_settings_drop_mt__account',381,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1463,'2023_09_20_085054_edit_transactions_table_add_fee_column',382,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1464,'2023_10_10_103420_create_flag_per_table',382,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1465,'2023_10_20_161139_drop_disabled_mt_account',382,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1466,'2023_10_22_115609_alter_country_entity_risk_levels_modify_risk_level',383,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1467,'2023_10_09_153338_create_transaction_hash_attempts_table',384,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1468,'2023_10_12_162509_create_disable_application_feature_types_table',384,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1469,'2023_10_12_162518_create_disable_application_features_table',384,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1470,'2023_10_25_123933_alter_disable_application_features_add_active_column',385,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1471,'2023_11_14_143941_create_glossary_terms_table',386,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1472,'2023_10_22_130245_add_all_client_to_flag_types_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1473,'2023_10_23_100144_alter_app_payment_gateways_add_verified_column',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1474,'2023_10_23_101019_create_verify_crypto_wallets_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1475,'2023_10_27_102000_create_universities_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1476,'2023_10_27_102705_university_leads',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1477,'2023_10_29_084903_create_crypto_internal_transactions_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1478,'2023_10_29_120819_create_promotions_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1479,'2023_10_31_143720_create_user_promotion_table',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1480,'2023_11_02_115828_ulter_user_extras_add_four_sections_name',387,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1481,'2023_11_15_135552_create_third_party_logs_table',388,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1482,'2023_08_17_104614_alter_oauth_clients_table',389,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1483,'2023_11_13_153604_alter_verify_crypto_wallets_table_add_nullable_to_app_payment_gateway_id',390,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1484,'2023_11_23_173746_alter_user_extras_drop_names',390,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1485,'2023_11_25_215254_remove_traded_lots_mt_accounts',390,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1486,'2023_11_01_162654_create_check_lists_table',391,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1487,'2023_11_07_114245_create_transaction_check_lists_table',391,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1488,'2023_11_28_105751_remove_fcm',391,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1489,'2023_12_03_090521_alter_original_transactions_make_fields_nullable',391,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1490,'2023_12_04_100858_add_extra_data_column_to_app_payment_gateways_table',392,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1491,'2023_12_07_095903_add_require_verification_column_to_payment_gateways_table',392,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1492,'2023_12_06_094739_create_exchangers_table',393,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1493,'2023_12_08_114010_alter_transaction_fee_default',393,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1494,'2023_12_10_130212_alter_exchangers_table_add_column',394,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1495,'2023_10_31_102848_create_mail_notifiers_table',395,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1496,'2023_12_13_130207_dtop_comment_constraint',395,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1497,'2019_03_21_093141_create_cache_table',395,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1498,'2023_11_07_115039_create_manaf_bank_lookups_table',396,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1499,'2023_11_07_115108_create_manaf_bank_account_lookups_table',396,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1500,'2023_12_28_142642_create_manaf_activity_logs_table',396,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1501,'2023_12_27_094255_alter_whitelabel_transactions_table',397,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1502,'2024_01_03_115357_add_bsb_to_app_payment_banks',398,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1503,'2024_01_08_162457_alter_bank_transfer_specs_add_bsb',398,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1504,'2024_01_10_120137_alter_user_login_logs_table_drop_columns',399,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1505,'2024_01_11_103630_add_ip_address_user_login_logs',399,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1506,'2024_01_11_120254_drop_user_logs_table',399,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1507,'2024_01_11_150451_drop_user_subscription_table',399,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1508,'2024_01_11_150635_drop_user_theme_mode_table',399,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1509,'2024_01_19_101926_add_deleted_at_index_to_main_tables',400,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1510,'2024_01_19_123748_create_user_restrictions_table',400,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1511,'2024_01_19_131753_add_ip_addresses_column_to_roles_table',400,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1512,'2024_01_23_131056_add_youtube_link_to_webinars_table',401,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1513,'2024_01_24_144157_add_description_to_permissions',401,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1514,'2024_01_23_144222_add_article_date_to_newsrooms_table',402,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1515,'2024_01_29_122521_add_confirm_disclaimer_to_webinar_users_table',402,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1516,'2024_01_29_141021_add_confirm_disclaimer_to_webinar_guest_users_table',402,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1517,'2024_01_23_142731_create_inactive_users_table',403,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1518,'2024_02_01_091146_create_hidden_transactions_table',403,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1519,'2024_01_26_164055_create_user_2fa_devices_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1520,'2024_02_06_121043_create_temporary_financial_information_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1521,'2024_02_08_205222_alter_payment_methods_display_on_website',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1522,'2024_02_11_180149_drop_feedback_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1523,'2024_02_11_182620_drop_subscriptions_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1524,'2024_02_14_122653_drop_inactive_users_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1525,'2024_02_14_122740_add_token_and_token_expires_at_columns_to_disabled_applications_table',404,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1526,'2024_02_22_170014_drop_passport_id_from_users',405,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1527,'2024_02_25_104102_drop_temp_financial_information_table',406,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1528,'2024_02_26_094241_drop_voip_extensions_table',407,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1529,'2024_02_26_100150_drop_competition_tickets',407,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1530,'2024_03_03_103555_drop_number_from_mt_groups',408,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1531,'2024_03_04_163415_add_academic_year_to_university_leads',409,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1532,'2024_03_04_164812_modity_academic_year_in_university_leads',409,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1533,'2024_01_29_123217_notified_frozen_applications',410,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1534,'2024_03_05_085129_create_university_colleges_table',410,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1535,'2024_03_05_095322_add_college_id_to_university_leads',410,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1536,'2024_03_07_100001_make_niversity_leads_attributes_nullable',410,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1537,'2024_01_16_161140_create_dynamic_email_tables',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1538,'2024_02_20_090806_create_dynamic_email_logs_tables',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1539,'2024_03_05_164147_modify_content_in_dynamic_email_contents_make_it_nullable',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1540,'2024_03_08_093332_add_sync_accounts_to_mt_groups',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1541,'2024_03_08_094716_add_index_to_deleted_at',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1542,'2024_03_08_162333_alter_mail_notifier_add_target',411,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1543,'2024_03_14_101013_add_qr_code_to_site_banking_details',412,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1544,'2024_03_17_101221_add_qr_code_to_app_payment_gateways_table',412,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1545,'2024_03_11_130541_create_account_form_versions_table',413,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1546,'2024_03_12_082333_create_account_form_version_user_table',413,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1547,'2024_03_20_143914_update_mail_notifiers_make_target_ini',413,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1548,'2024_03_11_095221_add_websites_column_to_campaigns_table',414,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1549,'2024_03_14_142837_alter_cellxpert_application_add_wallet_balance',414,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1550,'2024_03_14_142914_add_affiliate_commissions_table',414,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1551,'2024_04_02_123114_drop_exchange_rates_table',414,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1552,'2024_03_19_102433_create_user_phones_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1553,'2024_04_01_113032_create_complaints_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1554,'2024_04_01_114608_create_complaint_rates_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1555,'2024_04_02_105225_create_complaint_conversations_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1556,'2024_04_02_105537_create_complaint_conversation_attachments_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1557,'2024_04_02_105958_create_complaint_logs_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1558,'2024_04_02_110116_create_complaint_tags_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1559,'2024_04_02_110155_create_user_complaint_tags_table',415,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1560,'2024_03_25_101837_create_covering_mt_accounts_table',416,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1561,'2024_04_08_122807_add_closer_updated_at_to_app_relations_table',417,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1562,'2024_04_08_122843_add_closer_updated_at_to_app_relation_logs_table',417,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1563,'2024_04_23_123259_add_cash_account_to_whitelabel_trading_platforms_table',417,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1564,'2024_04_24_170550_add_has_notified_to_mail_notifiers',417,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1565,'2024_05_08_085959_alter_app_relation_country_assigns_table_add_language_id',418,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1566,'2024_05_23_121350_add_sms_register_to_countries',419,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1567,'2024_05_23_142737_create_covering_symbols_table',419,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1568,'2024_05_29_124622_alter_app_relation_logs_add_ip_address',420,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1569,'2024_06_05_233509_add_allow_change_wallet_currency_to_currencies_table',420,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1570,'2024_06_10_143124_add_wallet_currencies_to_payment_gateways_table',420,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1571,'2024_05_28_094619_create_asic_answers_advanced_logic_table',421,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1572,'2024_06_02_153822_add_answer_text_to_user_eligibilities_table',421,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1573,'2024_06_02_160734_add_is_text_to_asic_answers_table',421,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1574,'2024_06_25_164444_add_timestamps_to_asic_answers',421,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1575,'2024_06_27_115346_alter_account_form_versions_table',422,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1576,'2024_06_27_144808_add_notes_complaint_rates_table',423,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1577,'2024_07_01_085249_alter_rate_to_complaint_rates_table',423,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1578,'2024_07_01_145622_add_amount_to_promotions_table',424,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1579,'2024_07_08_110831_create_application_promotion_table',425,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1580,'2024_07_08_110940_add_enabled_by_default_column_to_promotions_table',425,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1581,'2024_07_10_094716_add_index_to_app_wallet_dailies',425,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1582,'2024_07_14_151145_add_direction_to_transaction_types',426,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1583,'2024_07_15_131847_add_new_daily_app_wallets_table',426,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1584,'2024_07_16_105222_add_brief_description_to_promotions_table',426,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1585,'2024_07_17_101846_alter_promotions_table_add_email_banner',427,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1586,'2024_07_22_124920_alter_swaps_table',428,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1587,'2024_07_22_065138_create_user_passwords_table',429,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1588,'2024_07_03_122055_alter_email_tags_edit_sub_type_id_table',430,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1589,'2024_07_03_125556_alter_email_tags_add_department_ids_table',430,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1590,'2024_07_29_061144_add_withdraw_require_otp_to_payment_gateways_table',430,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1591,'2024_07_29_113722_modify_email_tag_sub_types_morph_colomn_names',430,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1592,'2024_07_29_114145_modify_email_tag_sub_types_modity_model_type_to_string',430,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1593,'2024_08_04_064201_alter_promotions_table',431,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1594,'2024_08_05_170446_add_first_free_trader_to_mt_groups',431,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1595,'2024_08_07_124030_drop_asic_answer_advanced_logics_table',431,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1596,'2024_08_11_084006_add_limit_notes_to_swap_categories_table',432,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1597,'2024_08_12_095139_add_executed_by_to_flag_pers',432,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1598,'2024_08_13_144532_add_payment_gateways_to_mail_notifier',432,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1599,'2024_08_18_093027_add_types_to_contact_request_subjects',432,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1600,'2024_08_22_160224_application_utm_data',433,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1601,'2024_08_26_163009_add_utm_data_to_campaign_leads_table',434,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1602,'2024_08_28_111404_alter_table_modify_column_type',434,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1603,'2024_08_28_121458_drop_acuity_logs_table',434,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1604,'2024_08_30_113945_dtop_reset_passwords_table',435,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1605,'2024_08_30_114550_drop_remember_token_from_users_table',435,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1606,'2024_09_01_103547_ad_index_to_page_viwes',436,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1607,'2024_09_01_103926_add_user_id_fk_to_page_views',436,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1608,'2024_08_27_115234_add_types_to_swap_categories',437,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1609,'2024_08_27_115306_add_volume_to_swaps',437,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1610,'2024_09_18_123813_add_allow_report_to_traction_to_mt_groups',437,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1611,'2024_09_22_121741_add_index_to_calls_history',437,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1612,'2024_09_24_124052_add_type_cliq_to_site_banking_details',437,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1613,'2024_10_02_064052_create_tax_invoices_table',438,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1614,'2024_10_07_084043_add_index_to_some_deleted_at',438,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1615,'2024_10_15_145711_add_affiliate_website_id_to_promotions',439,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1616,'2024_10_23_051456_change_quantity_column_in_tax_invoices_table',440,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1617,'2024_11_03_162729_add_exchange_rate_to_original_transactions',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1618,'2024_11_12_091425_add_index_to_comments_table',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1619,'2024_11_12_091629_add_index_to_app_paymets',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1620,'2024_11_18_090029_add_index_to_deleted_at_for_app_parent_relations_table',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1621,'2024_11_18_091007_add_index_to_users_for_role_id_colomn',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1622,'2024_11_18_091412_add_index_to_deleted_at_in_transaction_types',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1623,'2024_11_18_091623_add_index_to_deleted_at_in_company_types',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1624,'2024_11_18_091926_add_index_to_deleted_at_in_timezones',441,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1625,'2024_11_28_062104_update_allow_change_leverage_column_in_mt_groups_table',442,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1626,'2024_12_02_161214_add_allow_restrict_clients_in_mt_groups',442,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1627,'2024_12_05_134150_add_ib_code_to_mt_groups',443,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1628,'2024_12_10_123116_add_token_expires_at_to_the_social_accounts',443,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1629,'2024_12_10_142854_add_archived_mt_accounts_table',443,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1630,'2024_12_10_150625_add_index_to_trading_servers',443,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1631,'2024_12_10_151006_add_index_to_trading_platforms',443,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1632,'2024_12_15_093418_add_status_to_mt_groups',444,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1633,'2024_12_22_071323_add_agent_account_to_whitelabel_trading_platforms_table',444,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1634,'2024_12_22_145800_alter_mt_groups_table_add_internal_name',444,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1635,'2024_12_05_071907_alter_careers_table',445,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1636,'2025_01_06_090033_create_instrument_categories_table',445,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1637,'2025_01_06_090114_alter_instruments_table_add_category',445,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1638,'2025_01_06_105438_create_instrument_category_tiers_table',445,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1639,'2025_02_04_123734_add_allowed_entities_to_regulation_entities_table',446,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1640,'2025_02_12_100935_create_event_logger_table',447,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1641,'2025_02_18_085153_add_disable_after_365_to_mt_groups',448,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1642,'2025_02_20_105302_add_extra_attributes_to_user_documents',448,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1643,'2025_02_24_094511_create_mt_campaign_participants_table',448,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1644,'2025_02_26_094206_alter_mt5_symbols_table_add_sl_size',435,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1645,'2025_03_06_110420_drop_idwise_bulk_users_table',449,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1646,'2025_03_10_103730_change_leverage_column_in_offer_account_types',449,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1647,'2025_03_13_123105_create_question_dependencies_table',450,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1648,'2025_04_17_120513_add_indexes_to_tables',451,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1649,'2025_04_17_163659_add_enabled_at_to_mt_groups',452,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1650,'2025_04_20_110850_add_select_answer_id_to_asic_answers',452,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1651,'2025_04_23_113153_add_indexing_to_tables',453,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1652,'2025_05_04_121815_adjust_user_verifications',453,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1653,'2025_05_04_123541_drop_verified_from_users_and_applications_tables',453,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1654,'2025_05_04_110544_create_user_mobile_devices_table',454,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1655,'2025_05_13_120507_create_internal_notifications_table',455,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1656,'2025_05_13_151634_add_index_to_internal_notifications',455,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1657,'2025_04_27_144601_alter_affiliate_website_exceptions_table',456,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1658,'2025_05_14_120214_add_new_column_in_user_extras_table',457,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1659,'2025_05_21_171900_add_relation_type_to_app_relation_country_assigns',458,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1660,'2025_05_14_115310_alter_mt_group_table_add_column_group_classification',459,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1661,'2025_05_28_160459_add_new_column_in_user_extras_table',460,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1662,'2025_05_29_110014_add_new_column_in_user_extras_table',460,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1663,'2025_05_27_104506_create_adjust_events_table',461,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1664,'2025_05_28_110741_create_user_adjust_events_table',461,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1665,'2025_06_01_091432_alter_mt_groups_classifications_column',462,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1666,'2025_06_02_142529_add_new_column_in_user_extras_table',463,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1667,'2025_06_03_142630_add_index_to_da_order_types_tables',463,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1668,'2025_06_04_090722_add_new_colomn_to_affiliate_website_exceptions',463,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1669,'2025_06_04_121540_make_payment_gateway_id_nullable_in_payment_method_webhook_logs',464,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1670,'2025_06_04_121718_make_payment_gateway_id_fk_in_payment_method_webhook_logs',464,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1671,'2025_06_11_150535_add_legal_documents_sent_at_to_user_extras_table',465,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1672,'2025_06_30_084801_modify_transaction_status_from_varchar_to_enum',466,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1673,'2025_06_22_153940_create_convers_accounts_table',467,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1674,'2025_06_23_113040_create_convers_chats_table',467,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1675,'2025_07_01_163337_add_index_to_orders',467,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1676,'2025_07_06_082451_alter_convers_chats_table',467,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1677,'2025_07_13_093251_create_temporary_user_documents_table',468,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1678,'2025_07_20_085322_alter_manaf_bank_lookups_add_manaf_id_column',469,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1679,'2025_07_20_143253_add_manaf_bank_account_id_to_manaf_bank_account_lookups',469,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1680,'2025_07_23_085429_drop_not_deleted_from_users',470,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1681,'2025_07_23_142715_create_internal_events_table',471,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1682,'2025_07_24_102546_add_zero_risk_free_cutoff_date_column_to_mt_groups',471,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1683,'2025_08_20_130102_delete_user_source_funds',472,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1684,'2025_08_19_120216_alter_countries_table_add_nationalities_websites',473,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1685,'2025_08_24_160442_drop_cronjob_tracking_log',474,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1686,'2025_08_24_105731_create_expo_campaigns_table',475,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1687,'2025_08_24_111433_create_expo_campaign_slots_table',475,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1688,'2025_08_24_111442_create_expo_campaign_leads_table',475,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1689,'2025_08_19_122809_add_bank_statement_to_app_payment_banks',476,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1690,'2025_09_07_094708_alter_app_relation_country_assigns_table_add_lead_source',477,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1691,'2025_09_09_115113_add_deleted_at_to_user_2fa_devices',478,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1692,'2025_09_09_145210_add_acknowledgment_of_risk_in_user_extras_table',479,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1693,'2025_09_09_160604_add_is_text_in_source_of_fund_answers_table',480,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1694,'2025_09_14_122243_add_placeholders_in_source_of_fund_answers_table',481,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1695,'2025_09_24_102216_make_application_id_nullable_for_user_archived_chats',482,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1696,'2025_09_24_102914_drop_extra_chat_tables',482,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1697,'2025_10_05_000000_add_sort_order_to_asic_questions_table',483,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1698,'2025_10_05_114207_add_note_in_asic_questions_table',483,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1699,'2025_10_15_084005_alter_affiliate_link_keywords_make_feilds_nullable',484,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1700,'2025_10_06_084551_create_payment_gateway_withdrawal_limits_table',485,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1701,'2025_10_12_141146_add_winner_level_to_mt_campaign_participants_table',486,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1702,'2025_10_14_085623_add_deleted_at_to_mt_campaign_participants_table',486,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1703,'2025_10_19_092510_add_sort_order_to_asic_answers_table',487,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1704,'2025_10_21_101627_alter_temporary_user_documents_add_documentable_type_and_documentable_id',488,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1705,'2025_10_31_212534_add_type_to_temporary_funds',488,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1706,'2025_11_04_112049_add_disabled_at_to_mt_accounts',488,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1707,'2025_11_04_112600_add_schedule_to_cronjob_configurations',488,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1708,'2025_11_03_124026_add_age_warning_message_to_user_extras_table',489,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1709,'2025_11_13_122826_add_incentive_in_table_mt_groups',489,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1712,'2025_11_19_095529_create_campaign_lead_temporaries_table',490,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1715,'2025_12_07_131629_create_contact_restrictions_table',491,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1716,'2025_11_24_122504_make_admin_user_id_nullable_in_flag_types_table',492,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1718,'2025_12_14_110838_drop_contact_restrictions_table',493,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1719,'2025_12_16_161904_add_thread_id_to_user_archived_chat_conversations_table',494,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1720,'2026_01_05_115856_add_comment_required_to_opportunity_options_table',495,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1721,'2026_01_05_115902_add_comment_to_app_opportunity_options_table',495,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1722,'2025_11_02_095757_alter_app_relation_country_assigns_table',496,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1723,'2025_12_30_115040_alter_company_holders_owners_extras_add_new_columns',496,NULL);
INSERT INTO `migrations` (`id`, `migration`, `batch`, `deleted_at`) VALUES (1724,'2026_01_13_111102_add_otp_verification_channels_to_countries_table',497,NULL);
