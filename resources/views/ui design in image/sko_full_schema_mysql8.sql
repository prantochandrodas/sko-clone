-- SKO Centralized Relational Database v1.0 (greenfield reference schema)
-- MySQL 8.0+, utf8mb4, InnoDB. No sample members or production secrets.
-- IMPORTANT: This is a NEW baseline schema; do not run over existing production tables.
-- Laravel migrations should be generated/adapted after comparison with existing SKO schema.
-- All financial posting, cross-org authorization and status transitions are enforced in services/transactions.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE `persons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_code` VARCHAR(40) NOT NULL,
  `full_name` VARCHAR(200) NOT NULL,
  `full_name_bn` VARCHAR(200),
  `dob` DATE,
  `gender` VARCHAR(20),
  `blood_group` VARCHAR(5),
  `nid_hash` CHAR(64),
  `birth_reg_hash` CHAR(64),
  `photo_path` VARCHAR(500),
  `profile_status` VARCHAR(30) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_persons_14` (`person_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `person_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `contact_type` VARCHAR(30) NOT NULL,
  `contact_value` VARCHAR(255) NOT NULL,
  `is_primary` BOOLEAN NOT NULL DEFAULT 0,
  `verified_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_person_contacts_person_id` (`person_id`),
  CONSTRAINT `fk_person_contacts_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `person_addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `address_type` VARCHAR(30),
  `address_line` TEXT,
  `postal_code` VARCHAR(20),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_person_addresses_person_id` (`person_id`),
  CONSTRAINT `fk_person_addresses_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `divisions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `name_bn` VARCHAR(120),
  `code` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_divisions_7` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `districts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `division_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `name_bn` VARCHAR(120),
  `code` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_districts_8` (`code`),
  KEY `idx_districts_division_id` (`division_id`),
  CONSTRAINT `fk_districts_division_id` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `upazilas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `district_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `name_bn` VARCHAR(120),
  `code` VARCHAR(20) NOT NULL,
  `kind` VARCHAR(30) NOT NULL DEFAULT 'upazila',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_upazilas_9` (`code`),
  KEY `idx_upazilas_district_id` (`district_id`),
  CONSTRAINT `fk_upazilas_district_id` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `metro_areas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `district_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `code` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_metro_areas_7` (`code`),
  KEY `idx_metro_areas_district_id` (`district_id`),
  CONSTRAINT `fk_metro_areas_district_id` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `metro_zones` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `metro_area_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_metro_zones_metro_area_id` (`metro_area_id`),
  CONSTRAINT `fk_metro_zones_metro_area_id` FOREIGN KEY (`metro_area_id`) REFERENCES `metro_areas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `metro_wards` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `metro_zone_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `ward_no` VARCHAR(20),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_metro_wards_metro_zone_id` (`metro_zone_id`),
  CONSTRAINT `fk_metro_wards_metro_zone_id` FOREIGN KEY (`metro_zone_id`) REFERENCES `metro_zones` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `organizations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `name_bn` VARCHAR(255),
  `organization_type` VARCHAR(30) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `logo_path` VARCHAR(500),
  `website` VARCHAR(255),
  `approved_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_organizations_13` (`code`),
  KEY `idx_organizations_parent_organization_id` (`parent_organization_id`),
  CONSTRAINT `fk_organizations_parent_organization_id` FOREIGN KEY (`parent_organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `organization_units` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `parent_unit_id` BIGINT UNSIGNED,
  `division_id` BIGINT UNSIGNED,
  `district_id` BIGINT UNSIGNED,
  `upazila_id` BIGINT UNSIGNED,
  `metro_ward_id` BIGINT UNSIGNED,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `level` VARCHAR(30) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_organization_units_14` (`organization_id`, `code`),
  KEY `idx_organization_units_organization_id` (`organization_id`),
  CONSTRAINT `fk_organization_units_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_organization_units_parent_unit_id` (`parent_unit_id`),
  CONSTRAINT `fk_organization_units_parent_unit_id` FOREIGN KEY (`parent_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_organization_units_division_id` (`division_id`),
  CONSTRAINT `fk_organization_units_division_id` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_organization_units_district_id` (`district_id`),
  CONSTRAINT `fk_organization_units_district_id` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_organization_units_upazila_id` (`upazila_id`),
  CONSTRAINT `fk_organization_units_upazila_id` FOREIGN KEY (`upazila_id`) REFERENCES `upazilas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_organization_units_metro_ward_id` (`metro_ward_id`),
  CONSTRAINT `fk_organization_units_metro_ward_id` FOREIGN KEY (`metro_ward_id`) REFERENCES `metro_wards` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `organization_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `setting_key` VARCHAR(120) NOT NULL,
  `setting_value` JSON,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_organization_settings_7` (`organization_id`, `setting_key`),
  KEY `idx_organization_settings_organization_id` (`organization_id`),
  CONSTRAINT `fk_organization_settings_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `organization_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `contact_type` VARCHAR(30),
  `contact_value` VARCHAR(255),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_organization_contacts_organization_id` (`organization_id`),
  CONSTRAINT `fk_organization_contacts_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `is_active` BOOLEAN NOT NULL DEFAULT 1,
  `last_login_at` DATETIME,
  `two_factor_secret` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_10` (`email`),
  KEY `idx_users_person_id` (`person_id`),
  CONSTRAINT `fk_users_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(100) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `scope_type` VARCHAR(30) NOT NULL DEFAULT 'organization',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_roles_organization_id` (`organization_id`),
  CONSTRAINT `fk_roles_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(150) NOT NULL,
  `module` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_7` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_role_permissions_6` (`role_id`, `permission_id`),
  KEY `idx_role_permissions_role_id` (`role_id`),
  CONSTRAINT `fk_role_permissions_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_role_permissions_permission_id` (`permission_id`),
  CONSTRAINT `fk_role_permissions_permission_id` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_role_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED,
  `organization_unit_id` BIGINT UNSIGNED,
  `valid_from` DATE,
  `valid_to` DATE,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_role_assignments_user_id` (`user_id`),
  CONSTRAINT `fk_user_role_assignments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_user_role_assignments_role_id` (`role_id`),
  CONSTRAINT `fk_user_role_assignments_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_user_role_assignments_organization_id` (`organization_id`),
  CONSTRAINT `fk_user_role_assignments_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_user_role_assignments_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_user_role_assignments_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `session_hash` CHAR(64) NOT NULL,
  `ip_address` VARCHAR(45),
  `last_seen_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_sessions_8` (`session_hash`),
  KEY `idx_user_sessions_user_id` (`user_id`),
  CONSTRAINT `fk_user_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `login_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED,
  `email_attempted` VARCHAR(255),
  `result` VARCHAR(30) NOT NULL,
  `ip_address` VARCHAR(45),
  `occurred_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_login_events_user_id` (`user_id`),
  CONSTRAINT `fk_login_events_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_user_id` BIGINT UNSIGNED,
  `organization_id` BIGINT UNSIGNED,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(100) NOT NULL,
  `entity_id` BIGINT UNSIGNED,
  `before_data` JSON,
  `after_data` JSON,
  `ip_address` VARCHAR(45),
  `occurred_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_logs_actor_user_id` (`actor_user_id`),
  CONSTRAINT `fk_audit_logs_actor_user_id` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_audit_logs_organization_id` (`organization_id`),
  CONSTRAINT `fk_audit_logs_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED,
  `organization_id` BIGINT UNSIGNED,
  `description` TEXT NOT NULL,
  `context` JSON,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_user_id` (`user_id`),
  CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_activity_logs_organization_id` (`organization_id`),
  CONSTRAINT `fk_activity_logs_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uploaded_by` BIGINT UNSIGNED,
  `organization_id` BIGINT UNSIGNED,
  `disk` VARCHAR(30) NOT NULL DEFAULT 'private',
  `path` VARCHAR(700) NOT NULL,
  `mime_type` VARCHAR(150),
  `file_size` BIGINT UNSIGNED,
  `checksum_sha256` CHAR(64),
  `visibility` VARCHAR(30) NOT NULL DEFAULT 'private',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_files_uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_files_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_files_organization_id` (`organization_id`),
  CONSTRAINT `fk_files_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `person_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `document_type` VARCHAR(70) NOT NULL,
  `verified_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_person_documents_person_id` (`person_id`),
  CONSTRAINT `fk_person_documents_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_person_documents_file_id` (`file_id`),
  CONSTRAINT `fk_person_documents_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `duration_months` SMALLINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_types_organization_id` (`organization_id`),
  CONSTRAINT `fk_membership_types_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_plans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `membership_type_id` BIGINT UNSIGNED,
  `fee_type` VARCHAR(50) NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'BDT',
  `effective_from` DATE NOT NULL,
  `effective_to` DATE,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fee_plans_organization_id` (`organization_id`),
  CONSTRAINT `fk_fee_plans_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_fee_plans_membership_type_id` (`membership_type_id`),
  CONSTRAINT `fk_fee_plans_membership_type_id` FOREIGN KEY (`membership_type_id`) REFERENCES `membership_types` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `memberships` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `organization_unit_id` BIGINT UNSIGNED,
  `membership_type_id` BIGINT UNSIGNED,
  `membership_no` VARCHAR(60) NOT NULL,
  `joined_at` DATE,
  `valid_from` DATE,
  `expires_at` DATE,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_memberships_13` (`organization_id`, `membership_no`),
  KEY `idx_memberships_person_id` (`person_id`),
  CONSTRAINT `fk_memberships_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_memberships_organization_id` (`organization_id`),
  CONSTRAINT `fk_memberships_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_memberships_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_memberships_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_memberships_membership_type_id` (`membership_type_id`),
  CONSTRAINT `fk_memberships_membership_type_id` FOREIGN KEY (`membership_type_id`) REFERENCES `membership_types` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `organization_unit_id` BIGINT UNSIGNED,
  `membership_id` BIGINT UNSIGNED,
  `fee_plan_id` BIGINT UNSIGNED,
  `submitted_by` BIGINT UNSIGNED,
  `application_type` VARCHAR(30) NOT NULL,
  `status` VARCHAR(35) NOT NULL DEFAULT 'draft',
  `remarks` TEXT,
  `submitted_at` DATETIME,
  `reviewed_at` DATETIME,
  `approved_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_applications_person_id` (`person_id`),
  CONSTRAINT `fk_membership_applications_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_applications_organization_id` (`organization_id`),
  CONSTRAINT `fk_membership_applications_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_applications_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_membership_applications_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_applications_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_applications_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_applications_fee_plan_id` (`fee_plan_id`),
  CONSTRAINT `fk_membership_applications_fee_plan_id` FOREIGN KEY (`fee_plan_id`) REFERENCES `fee_plans` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_applications_submitted_by` (`submitted_by`),
  CONSTRAINT `fk_membership_applications_submitted_by` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_application_reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `remarks` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_application_reviews_application_id` (`application_id`),
  CONSTRAINT `fk_membership_application_reviews_application_id` FOREIGN KEY (`application_id`) REFERENCES `membership_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_application_reviews_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_membership_application_reviews_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_status_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `old_status` VARCHAR(30),
  `new_status` VARCHAR(30) NOT NULL,
  `reason` TEXT,
  `changed_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_status_history_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_status_history_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_status_history_changed_by` (`changed_by`),
  CONSTRAINT `fk_membership_status_history_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_terms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `application_id` BIGINT UNSIGNED,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE NOT NULL,
  `term_type` VARCHAR(30) NOT NULL,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_terms_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_terms_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_terms_application_id` (`application_id`),
  CONSTRAINT `fk_membership_terms_application_id` FOREIGN KEY (`application_id`) REFERENCES `membership_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_terms_approved_by` (`approved_by`),
  CONSTRAINT `fk_membership_terms_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_extensions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `old_expiry` DATE,
  `new_expiry` DATE NOT NULL,
  `reason` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_extensions_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_extensions_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_extensions_approved_by` (`approved_by`),
  CONSTRAINT `fk_membership_extensions_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_expiry_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `event_type` VARCHAR(35) NOT NULL,
  `effective_date` DATE NOT NULL,
  `snapshot` JSON,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_expiry_events_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_expiry_events_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `membership_renewal_queue` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `application_id` BIGINT UNSIGNED,
  `due_date` DATE NOT NULL,
  `queue_status` VARCHAR(30) NOT NULL,
  `last_reminded_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_membership_renewal_queue_membership_id` (`membership_id`),
  CONSTRAINT `fk_membership_renewal_queue_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_membership_renewal_queue_application_id` (`application_id`),
  CONSTRAINT `fk_membership_renewal_queue_application_id` FOREIGN KEY (`application_id`) REFERENCES `membership_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_types_organization_id` (`organization_id`),
  CONSTRAINT `fk_committee_types_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_positions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_positions_organization_id` (`organization_id`),
  CONSTRAINT `fk_committee_positions_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committees` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `organization_unit_id` BIGINT UNSIGNED NOT NULL,
  `committee_type_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `status` VARCHAR(35) NOT NULL DEFAULT 'draft',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_committees_10` (`organization_id`, `code`),
  KEY `idx_committees_organization_id` (`organization_id`),
  CONSTRAINT `fk_committees_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committees_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_committees_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committees_committee_type_id` (`committee_type_id`),
  CONSTRAINT `fk_committees_committee_type_id` FOREIGN KEY (`committee_type_id`) REFERENCES `committee_types` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_terms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `committee_id` BIGINT UNSIGNED NOT NULL,
  `term_no` INT UNSIGNED NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `effective_end_date` DATE,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `approved_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_committee_terms_11` (`committee_id`, `term_no`),
  KEY `idx_committee_terms_committee_id` (`committee_id`),
  CONSTRAINT `fk_committee_terms_committee_id` FOREIGN KEY (`committee_id`) REFERENCES `committees` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `committee_term_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `committee_position_id` BIGINT UNSIGNED NOT NULL,
  `appointed_at` DATE,
  `released_at` DATE,
  `status` VARCHAR(30) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_members_committee_term_id` (`committee_term_id`),
  CONSTRAINT `fk_committee_members_committee_term_id` FOREIGN KEY (`committee_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_members_membership_id` (`membership_id`),
  CONSTRAINT `fk_committee_members_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_members_committee_position_id` (`committee_position_id`),
  CONSTRAINT `fk_committee_members_committee_position_id` FOREIGN KEY (`committee_position_id`) REFERENCES `committee_positions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `committee_term_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `comments` TEXT,
  `stage` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_approvals_committee_term_id` (`committee_term_id`),
  CONSTRAINT `fk_committee_approvals_committee_term_id` FOREIGN KEY (`committee_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_approvals_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_committee_approvals_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_term_extensions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `committee_term_id` BIGINT UNSIGNED NOT NULL,
  `previous_end` DATE NOT NULL,
  `new_end` DATE NOT NULL,
  `reason` TEXT,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_term_extensions_committee_term_id` (`committee_term_id`),
  CONSTRAINT `fk_committee_term_extensions_committee_term_id` FOREIGN KEY (`committee_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_term_extensions_approved_by` (`approved_by`),
  CONSTRAINT `fk_committee_term_extensions_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_reformations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `previous_term_id` BIGINT UNSIGNED NOT NULL,
  `new_term_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `requested_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_reformations_previous_term_id` (`previous_term_id`),
  CONSTRAINT `fk_committee_reformations_previous_term_id` FOREIGN KEY (`previous_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_reformations_new_term_id` (`new_term_id`),
  CONSTRAINT `fk_committee_reformations_new_term_id` FOREIGN KEY (`new_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_reformations_requested_by` (`requested_by`),
  CONSTRAINT `fk_committee_reformations_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_status_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `committee_term_id` BIGINT UNSIGNED NOT NULL,
  `old_status` VARCHAR(30),
  `new_status` VARCHAR(30) NOT NULL,
  `changed_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_committee_status_history_committee_term_id` (`committee_term_id`),
  CONSTRAINT `fk_committee_status_history_committee_term_id` FOREIGN KEY (`committee_term_id`) REFERENCES `committee_terms` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_committee_status_history_changed_by` (`changed_by`),
  CONSTRAINT `fk_committee_status_history_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED,
  `membership_application_id` BIGINT UNSIGNED,
  `invoice_no` VARCHAR(60) NOT NULL,
  `issued_at` DATETIME NOT NULL,
  `due_at` DATETIME,
  `currency` CHAR(3) NOT NULL DEFAULT 'BDT',
  `subtotal` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `discount` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `total` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `status` VARCHAR(30) NOT NULL DEFAULT 'unpaid',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_invoices_15` (`organization_id`, `invoice_no`),
  KEY `idx_invoices_organization_id` (`organization_id`),
  CONSTRAINT `fk_invoices_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_invoices_person_id` (`person_id`),
  CONSTRAINT `fk_invoices_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_invoices_membership_application_id` (`membership_application_id`),
  CONSTRAINT `fk_invoices_membership_application_id` FOREIGN KEY (`membership_application_id`) REFERENCES `membership_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoice_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `fee_plan_id` BIGINT UNSIGNED,
  `description` VARCHAR(255) NOT NULL,
  `quantity` DECIMAL(12,2) NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(18,2) NOT NULL,
  `line_total` DECIMAL(18,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_invoice_items_invoice_id` (`invoice_id`),
  CONSTRAINT `fk_invoice_items_invoice_id` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_invoice_items_fee_plan_id` (`fee_plan_id`),
  CONSTRAINT `fk_invoice_items_fee_plan_id` FOREIGN KEY (`fee_plan_id`) REFERENCES `fee_plans` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payment_methods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `provider_type` VARCHAR(40),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payment_methods_7` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payment_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `payment_method_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `provider_ref` VARCHAR(150),
  `idempotency_key` VARCHAR(120) NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'BDT',
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `paid_at` DATETIME,
  `verified_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payment_transactions_14` (`idempotency_key`),
  KEY `idx_payment_transactions_invoice_id` (`invoice_id`),
  CONSTRAINT `fk_payment_transactions_invoice_id` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_payment_transactions_payment_method_id` (`payment_method_id`),
  CONSTRAINT `fk_payment_transactions_payment_method_id` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_payment_transactions_organization_id` (`organization_id`),
  CONSTRAINT `fk_payment_transactions_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payment_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` BIGINT UNSIGNED NOT NULL,
  `reviewed_by` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `remarks` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payment_verifications_payment_transaction_id` (`payment_transaction_id`),
  CONSTRAINT `fk_payment_verifications_payment_transaction_id` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_payment_verifications_reviewed_by` (`reviewed_by`),
  CONSTRAINT `fk_payment_verifications_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payment_refunds` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `reason` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `provider_ref` VARCHAR(150),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payment_refunds_payment_transaction_id` (`payment_transaction_id`),
  CONSTRAINT `fk_payment_refunds_payment_transaction_id` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payment_reconciliation` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` BIGINT UNSIGNED NOT NULL,
  `bank_statement_line_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `difference` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payment_reconciliation_payment_transaction_id` (`payment_transaction_id`),
  CONSTRAINT `fk_payment_reconciliation_payment_transaction_id` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fiscal_periods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `period_name` VARCHAR(80) NOT NULL,
  `starts_on` DATE NOT NULL,
  `ends_on` DATE NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fiscal_periods_organization_id` (`organization_id`),
  CONSTRAINT `fk_fiscal_periods_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `account_groups` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_group_id` BIGINT UNSIGNED,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `account_type` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_account_groups_8` (`code`),
  KEY `idx_account_groups_parent_group_id` (`parent_group_id`),
  CONSTRAINT `fk_account_groups_parent_group_id` FOREIGN KEY (`parent_group_id`) REFERENCES `account_groups` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `account_group_id` BIGINT UNSIGNED NOT NULL,
  `parent_account_id` BIGINT UNSIGNED,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `normal_balance` VARCHAR(10) NOT NULL,
  `is_active` BOOLEAN NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_accounts_11` (`organization_id`, `code`),
  KEY `idx_accounts_organization_id` (`organization_id`),
  CONSTRAINT `fk_accounts_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_accounts_account_group_id` (`account_group_id`),
  CONSTRAINT `fk_accounts_account_group_id` FOREIGN KEY (`account_group_id`) REFERENCES `account_groups` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_accounts_parent_account_id` (`parent_account_id`),
  CONSTRAINT `fk_accounts_parent_account_id` FOREIGN KEY (`parent_account_id`) REFERENCES `accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `financial_accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `ledger_account_id` BIGINT UNSIGNED NOT NULL,
  `account_kind` VARCHAR(30) NOT NULL,
  `bank_name` VARCHAR(150),
  `account_number_encrypted` TEXT,
  `status` VARCHAR(30) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_financial_accounts_organization_id` (`organization_id`),
  CONSTRAINT `fk_financial_accounts_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_financial_accounts_ledger_account_id` (`ledger_account_id`),
  CONSTRAINT `fk_financial_accounts_ledger_account_id` FOREIGN KEY (`ledger_account_id`) REFERENCES `accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `journal_vouchers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `fiscal_period_id` BIGINT UNSIGNED NOT NULL,
  `voucher_no` VARCHAR(70) NOT NULL,
  `voucher_date` DATE NOT NULL,
  `source_type` VARCHAR(60),
  `source_id` BIGINT UNSIGNED,
  `narration` TEXT,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `posted_at` DATETIME,
  `posted_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_journal_vouchers_14` (`organization_id`, `voucher_no`),
  KEY `idx_journal_vouchers_organization_id` (`organization_id`),
  CONSTRAINT `fk_journal_vouchers_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_journal_vouchers_fiscal_period_id` (`fiscal_period_id`),
  CONSTRAINT `fk_journal_vouchers_fiscal_period_id` FOREIGN KEY (`fiscal_period_id`) REFERENCES `fiscal_periods` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_journal_vouchers_posted_by` (`posted_by`),
  CONSTRAINT `fk_journal_vouchers_posted_by` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `journal_lines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `journal_voucher_id` BIGINT UNSIGNED NOT NULL,
  `account_id` BIGINT UNSIGNED NOT NULL,
  `debit` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `credit` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `description` VARCHAR(255),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_journal_lines_journal_voucher_id` (`journal_voucher_id`),
  CONSTRAINT `fk_journal_lines_journal_voucher_id` FOREIGN KEY (`journal_voucher_id`) REFERENCES `journal_vouchers` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_journal_lines_account_id` (`account_id`),
  CONSTRAINT `fk_journal_lines_account_id` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `funds` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `code` VARCHAR(40) NOT NULL,
  `ledger_account_id` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_funds_8` (`organization_id`, `code`),
  KEY `idx_funds_organization_id` (`organization_id`),
  CONSTRAINT `fk_funds_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_funds_ledger_account_id` (`ledger_account_id`),
  CONSTRAINT `fk_funds_ledger_account_id` FOREIGN KEY (`ledger_account_id`) REFERENCES `accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fund_allocations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fund_id` BIGINT UNSIGNED NOT NULL,
  `journal_voucher_id` BIGINT UNSIGNED,
  `amount` DECIMAL(18,2) NOT NULL,
  `allocation_date` DATE NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fund_allocations_fund_id` (`fund_id`),
  CONSTRAINT `fk_fund_allocations_fund_id` FOREIGN KEY (`fund_id`) REFERENCES `funds` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_fund_allocations_journal_voucher_id` (`journal_voucher_id`),
  CONSTRAINT `fk_fund_allocations_journal_voucher_id` FOREIGN KEY (`journal_voucher_id`) REFERENCES `journal_vouchers` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bank_statement_imports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `financial_account_id` BIGINT UNSIGNED NOT NULL,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `imported_by` BIGINT UNSIGNED NOT NULL,
  `period_from` DATE,
  `period_to` DATE,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bank_statement_imports_financial_account_id` (`financial_account_id`),
  CONSTRAINT `fk_bank_statement_imports_financial_account_id` FOREIGN KEY (`financial_account_id`) REFERENCES `financial_accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_bank_statement_imports_file_id` (`file_id`),
  CONSTRAINT `fk_bank_statement_imports_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_bank_statement_imports_imported_by` (`imported_by`),
  CONSTRAINT `fk_bank_statement_imports_imported_by` FOREIGN KEY (`imported_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bank_statement_lines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `bank_statement_import_id` BIGINT UNSIGNED NOT NULL,
  `reference` VARCHAR(150),
  `transaction_date` DATE NOT NULL,
  `description` TEXT,
  `debit` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `credit` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `matched_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bank_statement_lines_bank_statement_import_id` (`bank_statement_import_id`),
  CONSTRAINT `fk_bank_statement_lines_bank_statement_import_id` FOREIGN KEY (`bank_statement_import_id`) REFERENCES `bank_statement_imports` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `fee_type` VARCHAR(50) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_distribution_policies_9` (`code`),
  KEY `idx_distribution_policies_organization_id` (`organization_id`),
  CONSTRAINT `fk_distribution_policies_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_policy_versions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `distribution_policy_id` BIGINT UNSIGNED NOT NULL,
  `version_no` INT UNSIGNED NOT NULL,
  `effective_from` DATE NOT NULL,
  `effective_to` DATE,
  `basis` VARCHAR(35) NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_distribution_policy_versions_11` (`distribution_policy_id`, `version_no`),
  KEY `idx_distribution_policy_versions_distribution_policy_id` (`distribution_policy_id`),
  CONSTRAINT `fk_distribution_policy_versions_distribution_policy_id` FOREIGN KEY (`distribution_policy_id`) REFERENCES `distribution_policies` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_policy_versions_approved_by` (`approved_by`),
  CONSTRAINT `fk_distribution_policy_versions_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `policy_version_id` BIGINT UNSIGNED NOT NULL,
  `recipient_organization_id` BIGINT UNSIGNED NOT NULL,
  `calculation_method` VARCHAR(20) NOT NULL,
  `percentage` DECIMAL(9,5),
  `fixed_amount` DECIMAL(18,2),
  `priority` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_distribution_rules_policy_version_id` (`policy_version_id`),
  CONSTRAINT `fk_distribution_rules_policy_version_id` FOREIGN KEY (`policy_version_id`) REFERENCES `distribution_policy_versions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_rules_recipient_organization_id` (`recipient_organization_id`),
  CONSTRAINT `fk_distribution_rules_recipient_organization_id` FOREIGN KEY (`recipient_organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_calculations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` BIGINT UNSIGNED NOT NULL,
  `policy_version_id` BIGINT UNSIGNED NOT NULL,
  `eligible_amount` DECIMAL(18,2) NOT NULL,
  `rounding_adjustment` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_distribution_calculations_payment_transaction_id` (`payment_transaction_id`),
  CONSTRAINT `fk_distribution_calculations_payment_transaction_id` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_calculations_policy_version_id` (`policy_version_id`),
  CONSTRAINT `fk_distribution_calculations_policy_version_id` FOREIGN KEY (`policy_version_id`) REFERENCES `distribution_policy_versions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_calculation_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `distribution_calculation_id` BIGINT UNSIGNED NOT NULL,
  `distribution_rule_id` BIGINT UNSIGNED NOT NULL,
  `recipient_organization_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_distribution_calculation_items_distribution_calculation_id` (`distribution_calculation_id`),
  CONSTRAINT `fk_distribution_calculation_items_distribution_calculation_id` FOREIGN KEY (`distribution_calculation_id`) REFERENCES `distribution_calculations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_calculation_items_distribution_rule_id` (`distribution_rule_id`),
  CONSTRAINT `fk_distribution_calculation_items_distribution_rule_id` FOREIGN KEY (`distribution_rule_id`) REFERENCES `distribution_rules` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_calculation_items_recipient_organization_id` (`recipient_organization_id`),
  CONSTRAINT `fk_distribution_calculation_items_recipient_organization_id` FOREIGN KEY (`recipient_organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `distribution_simulations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `policy_version_id` BIGINT UNSIGNED NOT NULL,
  `input_amount` DECIMAL(18,2) NOT NULL,
  `results` JSON NOT NULL,
  `created_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_distribution_simulations_policy_version_id` (`policy_version_id`),
  CONSTRAINT `fk_distribution_simulations_policy_version_id` FOREIGN KEY (`policy_version_id`) REFERENCES `distribution_policy_versions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_distribution_simulations_created_by` (`created_by`),
  CONSTRAINT `fk_distribution_simulations_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settlements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `settlement_no` VARCHAR(60) NOT NULL,
  `period_from` DATE NOT NULL,
  `period_to` DATE NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `approved_by` BIGINT UNSIGNED,
  `approved_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settlements_11` (`organization_id`, `settlement_no`),
  KEY `idx_settlements_organization_id` (`organization_id`),
  CONSTRAINT `fk_settlements_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_settlements_approved_by` (`approved_by`),
  CONSTRAINT `fk_settlements_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settlement_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_id` BIGINT UNSIGNED NOT NULL,
  `distribution_calculation_item_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settlement_items_7` (`distribution_calculation_item_id`),
  KEY `idx_settlement_items_settlement_id` (`settlement_id`),
  CONSTRAINT `fk_settlement_items_settlement_id` FOREIGN KEY (`settlement_id`) REFERENCES `settlements` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_settlement_items_distribution_calculation_item_id` (`distribution_calculation_item_id`),
  CONSTRAINT `fk_settlement_items_distribution_calculation_item_id` FOREIGN KEY (`distribution_calculation_item_id`) REFERENCES `distribution_calculation_items` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settlement_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `comments` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_settlement_approvals_settlement_id` (`settlement_id`),
  CONSTRAINT `fk_settlement_approvals_settlement_id` FOREIGN KEY (`settlement_id`) REFERENCES `settlements` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_settlement_approvals_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_settlement_approvals_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payouts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_id` BIGINT UNSIGNED NOT NULL,
  `recipient_organization_id` BIGINT UNSIGNED NOT NULL,
  `financial_account_id` BIGINT UNSIGNED,
  `amount` DECIMAL(18,2) NOT NULL,
  `idempotency_key` VARCHAR(120) NOT NULL,
  `provider_reference` VARCHAR(150),
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `confirmed_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payouts_12` (`idempotency_key`),
  KEY `idx_payouts_settlement_id` (`settlement_id`),
  CONSTRAINT `fk_payouts_settlement_id` FOREIGN KEY (`settlement_id`) REFERENCES `settlements` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_payouts_recipient_organization_id` (`recipient_organization_id`),
  CONSTRAINT `fk_payouts_recipient_organization_id` FOREIGN KEY (`recipient_organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_payouts_financial_account_id` (`financial_account_id`),
  CONSTRAINT `fk_payouts_financial_account_id` FOREIGN KEY (`financial_account_id`) REFERENCES `financial_accounts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payout_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payout_id` BIGINT UNSIGNED NOT NULL,
  `attempt_no` SMALLINT UNSIGNED NOT NULL,
  `provider_response` JSON,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payout_attempts_8` (`payout_id`, `attempt_no`),
  KEY `idx_payout_attempts_payout_id` (`payout_id`),
  CONSTRAINT `fk_payout_attempts_payout_id` FOREIGN KEY (`payout_id`) REFERENCES `payouts` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settlement_reconciliations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `approved_amount` DECIMAL(18,2) NOT NULL,
  `confirmed_paid` DECIMAL(18,2) NOT NULL,
  `outstanding` DECIMAL(18,2) NOT NULL,
  `unexplained_difference` DECIMAL(18,2) NOT NULL,
  `reviewed_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_settlement_reconciliations_settlement_id` (`settlement_id`),
  CONSTRAINT `fk_settlement_reconciliations_settlement_id` FOREIGN KEY (`settlement_id`) REFERENCES `settlements` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_settlement_reconciliations_reviewed_by` (`reviewed_by`),
  CONSTRAINT `fk_settlement_reconciliations_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reconciliation_exceptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_reconciliation_id` BIGINT UNSIGNED NOT NULL,
  `exception_type` VARCHAR(70) NOT NULL,
  `description` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `resolution` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reconciliation_exceptions_settlement_reconciliation_id` (`settlement_reconciliation_id`),
  CONSTRAINT `fk_reconciliation_exceptions_settlement_reconciliation_id` FOREIGN KEY (`settlement_reconciliation_id`) REFERENCES `settlement_reconciliations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_charge_periods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `period_year` SMALLINT UNSIGNED NOT NULL,
  `rate_per_membership` DECIMAL(18,2) NOT NULL DEFAULT 12.00,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_charge_periods_8` (`organization_id`, `period_year`),
  KEY `idx_service_charge_periods_organization_id` (`organization_id`),
  CONSTRAINT `fk_service_charge_periods_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_charge_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_charge_period_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(18,2) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'accrued',
  `journal_voucher_id` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_charge_items_9` (`service_charge_period_id`, `membership_id`),
  KEY `idx_service_charge_items_service_charge_period_id` (`service_charge_period_id`),
  CONSTRAINT `fk_service_charge_items_service_charge_period_id` FOREIGN KEY (`service_charge_period_id`) REFERENCES `service_charge_periods` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_service_charge_items_membership_id` (`membership_id`),
  CONSTRAINT `fk_service_charge_items_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_service_charge_items_journal_voucher_id` (`journal_voucher_id`),
  CONSTRAINT `fk_service_charge_items_journal_voucher_id` FOREIGN KEY (`journal_voucher_id`) REFERENCES `journal_vouchers` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `id_card_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `front_layout` JSON NOT NULL,
  `back_layout` JSON,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_id_card_templates_organization_id` (`organization_id`),
  CONSTRAINT `fk_id_card_templates_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `issued_id_cards` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `template_id` BIGINT UNSIGNED NOT NULL,
  `serial_no` VARCHAR(80) NOT NULL,
  `verification_token_hash` CHAR(64) NOT NULL,
  `issued_at` DATETIME NOT NULL,
  `expires_at` DATETIME,
  `status` VARCHAR(30) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_issued_id_cards_11` (`serial_no`),
  UNIQUE KEY `uq_issued_id_cards_12` (`verification_token_hash`),
  KEY `idx_issued_id_cards_membership_id` (`membership_id`),
  CONSTRAINT `fk_issued_id_cards_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_issued_id_cards_template_id` (`template_id`),
  CONSTRAINT `fk_issued_id_cards_template_id` FOREIGN KEY (`template_id`) REFERENCES `id_card_templates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `id_card_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `issued_id_card_id` BIGINT UNSIGNED NOT NULL,
  `event_type` VARCHAR(35) NOT NULL,
  `reason` TEXT,
  `performed_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_id_card_events_issued_id_card_id` (`issued_id_card_id`),
  CONSTRAINT `fk_id_card_events_issued_id_card_id` FOREIGN KEY (`issued_id_card_id`) REFERENCES `issued_id_cards` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_id_card_events_performed_by` (`performed_by`),
  CONSTRAINT `fk_id_card_events_performed_by` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `signature_authorizations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `committee_member_id` BIGINT UNSIGNED,
  `file_id` BIGINT UNSIGNED,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_signature_authorizations_organization_id` (`organization_id`),
  CONSTRAINT `fk_signature_authorizations_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_signature_authorizations_person_id` (`person_id`),
  CONSTRAINT `fk_signature_authorizations_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_signature_authorizations_committee_member_id` (`committee_member_id`),
  CONSTRAINT `fk_signature_authorizations_committee_member_id` FOREIGN KEY (`committee_member_id`) REFERENCES `committee_members` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_signature_authorizations_file_id` (`file_id`),
  CONSTRAINT `fk_signature_authorizations_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `certificate_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `layout` JSON NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_certificate_templates_organization_id` (`organization_id`),
  CONSTRAINT `fk_certificate_templates_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `certificates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED,
  `template_id` BIGINT UNSIGNED NOT NULL,
  `signature_authorization_id` BIGINT UNSIGNED,
  `certificate_no` VARCHAR(80) NOT NULL,
  `verification_token_hash` CHAR(64) NOT NULL,
  `issued_at` DATETIME NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_certificates_12` (`certificate_no`),
  UNIQUE KEY `uq_certificates_13` (`verification_token_hash`),
  KEY `idx_certificates_person_id` (`person_id`),
  CONSTRAINT `fk_certificates_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_certificates_membership_id` (`membership_id`),
  CONSTRAINT `fk_certificates_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_certificates_template_id` (`template_id`),
  CONSTRAINT `fk_certificates_template_id` FOREIGN KEY (`template_id`) REFERENCES `certificate_templates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_certificates_signature_authorization_id` (`signature_authorization_id`),
  CONSTRAINT `fk_certificates_signature_authorization_id` FOREIGN KEY (`signature_authorization_id`) REFERENCES `signature_authorizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `certificate_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `certificate_id` BIGINT UNSIGNED NOT NULL,
  `event_type` VARCHAR(30) NOT NULL,
  `reason` TEXT,
  `actor_id` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_certificate_events_certificate_id` (`certificate_id`),
  CONSTRAINT `fk_certificate_events_certificate_id` FOREIGN KEY (`certificate_id`) REFERENCES `certificates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_certificate_events_actor_id` (`actor_id`),
  CONSTRAINT `fk_certificate_events_actor_id` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `oath_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `title` VARCHAR(200) NOT NULL,
  `body_bn` LONGTEXT,
  `body_en` LONGTEXT,
  `version_no` INT NOT NULL DEFAULT 1,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_oath_templates_organization_id` (`organization_id`),
  CONSTRAINT `fk_oath_templates_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `member_oath_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `oath_template_id` BIGINT UNSIGNED NOT NULL,
  `accepted_at` DATETIME NOT NULL,
  `ip_address` VARCHAR(45),
  `file_id` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_member_oath_records_membership_id` (`membership_id`),
  CONSTRAINT `fk_member_oath_records_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_member_oath_records_oath_template_id` (`oath_template_id`),
  CONSTRAINT `fk_member_oath_records_oath_template_id` FOREIGN KEY (`oath_template_id`) REFERENCES `oath_templates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_member_oath_records_file_id` (`file_id`),
  CONSTRAINT `fk_member_oath_records_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_service_categories_organization_id` (`organization_id`),
  CONSTRAINT `fk_service_categories_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `services` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_category_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `config` JSON,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_services_service_category_id` (`service_category_id`),
  CONSTRAINT `fk_services_service_category_id` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_services_organization_id` (`organization_id`),
  CONSTRAINT `fk_services_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `application_no` VARCHAR(60) NOT NULL,
  `form_data` JSON,
  `status` VARCHAR(30) NOT NULL DEFAULT 'submitted',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_applications_9` (`application_no`),
  KEY `idx_service_applications_service_id` (`service_id`),
  CONSTRAINT `fk_service_applications_service_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_service_applications_membership_id` (`membership_id`),
  CONSTRAINT `fk_service_applications_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_application_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `notes` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_service_reviews_service_application_id` (`service_application_id`),
  CONSTRAINT `fk_service_reviews_service_application_id` FOREIGN KEY (`service_application_id`) REFERENCES `service_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_service_reviews_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_service_reviews_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaints` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `service_application_id` BIGINT UNSIGNED,
  `ticket_no` VARCHAR(60) NOT NULL,
  `subject` VARCHAR(250) NOT NULL,
  `details` TEXT,
  `status` VARCHAR(30) NOT NULL DEFAULT 'open',
  `assigned_to` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_complaints_12` (`ticket_no`),
  KEY `idx_complaints_organization_id` (`organization_id`),
  CONSTRAINT `fk_complaints_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_complaints_person_id` (`person_id`),
  CONSTRAINT `fk_complaints_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_complaints_service_application_id` (`service_application_id`),
  CONSTRAINT `fk_complaints_service_application_id` FOREIGN KEY (`service_application_id`) REFERENCES `service_applications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_complaints_assigned_to` (`assigned_to`),
  CONSTRAINT `fk_complaints_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` BIGINT UNSIGNED NOT NULL,
  `author_user_id` BIGINT UNSIGNED,
  `body` TEXT NOT NULL,
  `file_id` BIGINT UNSIGNED,
  `is_internal` BOOLEAN NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_complaint_messages_complaint_id` (`complaint_id`),
  CONSTRAINT `fk_complaint_messages_complaint_id` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_complaint_messages_author_user_id` (`author_user_id`),
  CONSTRAINT `fk_complaint_messages_author_user_id` FOREIGN KEY (`author_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_complaint_messages_file_id` (`file_id`),
  CONSTRAINT `fk_complaint_messages_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `slug` VARCHAR(180) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` LONGTEXT,
  `locale` VARCHAR(10) NOT NULL DEFAULT 'bn',
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `published_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pages_organization_id` (`organization_id`),
  CONSTRAINT `fk_pages_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menus` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(100) NOT NULL,
  `location` VARCHAR(60) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_menus_organization_id` (`organization_id`),
  CONSTRAINT `fk_menus_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menu_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_id` BIGINT UNSIGNED NOT NULL,
  `parent_item_id` BIGINT UNSIGNED,
  `page_id` BIGINT UNSIGNED,
  `label` VARCHAR(150) NOT NULL,
  `url` VARCHAR(500),
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_menu_items_menu_id` (`menu_id`),
  CONSTRAINT `fk_menu_items_menu_id` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_menu_items_parent_item_id` (`parent_item_id`),
  CONSTRAINT `fk_menu_items_parent_item_id` FOREIGN KEY (`parent_item_id`) REFERENCES `menu_items` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_menu_items_page_id` (`page_id`),
  CONSTRAINT `fk_menu_items_page_id` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `banners` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(200),
  `link_url` VARCHAR(500),
  `sort_order` INT NOT NULL DEFAULT 0,
  `starts_at` DATETIME,
  `ends_at` DATETIME,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_banners_organization_id` (`organization_id`),
  CONSTRAINT `fk_banners_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_banners_file_id` (`file_id`),
  CONSTRAINT `fk_banners_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_blocks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `block_key` VARCHAR(120) NOT NULL,
  `locale` VARCHAR(10) NOT NULL DEFAULT 'bn',
  `content` JSON NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cms_blocks_organization_id` (`organization_id`),
  CONSTRAINT `fk_cms_blocks_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `leadership_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `committee_member_id` BIGINT UNSIGNED,
  `message` LONGTEXT,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leadership_profiles_organization_id` (`organization_id`),
  CONSTRAINT `fk_leadership_profiles_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_leadership_profiles_person_id` (`person_id`),
  CONSTRAINT `fk_leadership_profiles_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_leadership_profiles_committee_member_id` (`committee_member_id`),
  CONSTRAINT `fk_leadership_profiles_committee_member_id` FOREIGN KEY (`committee_member_id`) REFERENCES `committee_members` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `news_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_news_categories_organization_id` (`organization_id`),
  CONSTRAINT `fk_news_categories_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `news` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `news_category_id` BIGINT UNSIGNED,
  `author_user_id` BIGINT UNSIGNED,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `body` LONGTEXT,
  `cover_file_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `published_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_news_13` (`organization_id`, `slug`),
  KEY `idx_news_organization_id` (`organization_id`),
  CONSTRAINT `fk_news_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_news_news_category_id` (`news_category_id`),
  CONSTRAINT `fk_news_news_category_id` FOREIGN KEY (`news_category_id`) REFERENCES `news_categories` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_news_author_user_id` (`author_user_id`),
  CONSTRAINT `fk_news_author_user_id` FOREIGN KEY (`author_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_news_cover_file_id` (`cover_file_id`),
  CONSTRAINT `fk_news_cover_file_id` FOREIGN KEY (`cover_file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` LONGTEXT,
  `file_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `published_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notices_organization_id` (`organization_id`),
  CONSTRAINT `fk_notices_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_notices_file_id` (`file_id`),
  CONSTRAINT `fk_notices_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `publication_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_publication_categories_organization_id` (`organization_id`),
  CONSTRAINT `fk_publication_categories_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `publications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `publication_category_id` BIGINT UNSIGNED,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `issue_date` DATE,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_publications_organization_id` (`organization_id`),
  CONSTRAINT `fk_publications_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_publications_publication_category_id` (`publication_category_id`),
  CONSTRAINT `fk_publications_publication_category_id` FOREIGN KEY (`publication_category_id`) REFERENCES `publication_categories` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_publications_file_id` (`file_id`),
  CONSTRAINT `fk_publications_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `publishing_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(40) NOT NULL,
  `content_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `remarks` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_publishing_approvals_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_publishing_approvals_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `organization_unit_id` BIGINT UNSIGNED,
  `title` VARCHAR(255) NOT NULL,
  `description` LONGTEXT,
  `starts_at` DATETIME NOT NULL,
  `ends_at` DATETIME,
  `venue` VARCHAR(255),
  `capacity` INT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_organization_id` (`organization_id`),
  CONSTRAINT `fk_events_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_events_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_events_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `event_registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL DEFAULT 'registered',
  `checked_in_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_event_registrations_9` (`event_id`, `person_id`),
  KEY `idx_event_registrations_event_id` (`event_id`),
  CONSTRAINT `fk_event_registrations_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_event_registrations_person_id` (`person_id`),
  CONSTRAINT `fk_event_registrations_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_event_registrations_membership_id` (`membership_id`),
  CONSTRAINT `fk_event_registrations_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `event_gallery` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` BIGINT UNSIGNED NOT NULL,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `caption` VARCHAR(255),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_gallery_event_id` (`event_id`),
  CONSTRAINT `fk_event_gallery_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_event_gallery_file_id` (`file_id`),
  CONSTRAINT `fk_event_gallery_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `resource_links` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `title` VARCHAR(200) NOT NULL,
  `url` VARCHAR(700) NOT NULL,
  `category` VARCHAR(80),
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resource_links_organization_id` (`organization_id`),
  CONSTRAINT `fk_resource_links_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `official_instructions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` LONGTEXT,
  `file_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_official_instructions_organization_id` (`organization_id`),
  CONSTRAINT `fk_official_instructions_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_official_instructions_file_id` (`file_id`),
  CONSTRAINT `fk_official_instructions_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notification_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `template_code` VARCHAR(100) NOT NULL,
  `category` VARCHAR(70) NOT NULL,
  `channel` VARCHAR(30) NOT NULL,
  `locale` VARCHAR(10) NOT NULL,
  `subject` VARCHAR(255),
  `body` LONGTEXT NOT NULL,
  `version_no` INT NOT NULL DEFAULT 1,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notification_templates_organization_id` (`organization_id`),
  CONSTRAINT `fk_notification_templates_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notification_preferences` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `channel` VARCHAR(30) NOT NULL,
  `purpose` VARCHAR(70) NOT NULL,
  `is_opted_in` BOOLEAN NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_notification_preferences_8` (`person_id`, `channel`, `purpose`),
  KEY `idx_notification_preferences_person_id` (`person_id`),
  CONSTRAINT `fk_notification_preferences_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message_campaigns` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `audience_filters` JSON,
  `status` VARCHAR(30) NOT NULL DEFAULT 'draft',
  `scheduled_at` DATETIME,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_message_campaigns_organization_id` (`organization_id`),
  CONSTRAINT `fk_message_campaigns_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_message_campaigns_created_by` (`created_by`),
  CONSTRAINT `fk_message_campaigns_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_message_campaigns_approved_by` (`approved_by`),
  CONSTRAINT `fk_message_campaigns_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message_campaign_channels` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `campaign_id` BIGINT UNSIGNED NOT NULL,
  `notification_template_id` BIGINT UNSIGNED,
  `channel` VARCHAR(30) NOT NULL,
  `content_snapshot` LONGTEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_message_campaign_channels_campaign_id` (`campaign_id`),
  CONSTRAINT `fk_message_campaign_channels_campaign_id` FOREIGN KEY (`campaign_id`) REFERENCES `message_campaigns` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_message_campaign_channels_notification_template_id` (`notification_template_id`),
  CONSTRAINT `fk_message_campaign_channels_notification_template_id` FOREIGN KEY (`notification_template_id`) REFERENCES `notification_templates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message_recipients` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `campaign_channel_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED,
  `destination_hash` CHAR(64),
  `status` VARCHAR(30) NOT NULL DEFAULT 'queued',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_message_recipients_campaign_channel_id` (`campaign_channel_id`),
  CONSTRAINT `fk_message_recipients_campaign_channel_id` FOREIGN KEY (`campaign_channel_id`) REFERENCES `message_campaign_channels` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_message_recipients_person_id` (`person_id`),
  CONSTRAINT `fk_message_recipients_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_message_recipients_membership_id` (`membership_id`),
  CONSTRAINT `fk_message_recipients_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message_delivery_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `message_recipient_id` BIGINT UNSIGNED NOT NULL,
  `attempt_no` SMALLINT UNSIGNED NOT NULL,
  `provider_message_id` VARCHAR(150),
  `provider_response` JSON,
  `status` VARCHAR(30) NOT NULL,
  `attempted_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_message_delivery_attempts_10` (`message_recipient_id`, `attempt_no`),
  KEY `idx_message_delivery_attempts_message_recipient_id` (`message_recipient_id`),
  CONSTRAINT `fk_message_delivery_attempts_message_recipient_id` FOREIGN KEY (`message_recipient_id`) REFERENCES `message_recipients` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED,
  `notification_template_id` BIGINT UNSIGNED,
  `title` VARCHAR(255),
  `body` TEXT NOT NULL,
  `read_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_person_id` (`person_id`),
  CONSTRAINT `fk_notifications_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_notifications_organization_id` (`organization_id`),
  CONSTRAINT `fk_notifications_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_notifications_notification_template_id` (`notification_template_id`),
  CONSTRAINT `fk_notifications_notification_template_id` FOREIGN KEY (`notification_template_id`) REFERENCES `notification_templates` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `renewal_reminder_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `notification_id` BIGINT UNSIGNED,
  `campaign_id` BIGINT UNSIGNED,
  `reminder_stage` VARCHAR(40) NOT NULL,
  `sent_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_renewal_reminder_logs_membership_id` (`membership_id`),
  CONSTRAINT `fk_renewal_reminder_logs_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_renewal_reminder_logs_notification_id` (`notification_id`),
  CONSTRAINT `fk_renewal_reminder_logs_notification_id` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_renewal_reminder_logs_campaign_id` (`campaign_id`),
  CONSTRAINT `fk_renewal_reminder_logs_campaign_id` FOREIGN KEY (`campaign_id`) REFERENCES `message_campaigns` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_cases` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED NOT NULL,
  `organization_unit_id` BIGINT UNSIGNED,
  `case_no` VARCHAR(70) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `status` VARCHAR(35) NOT NULL DEFAULT 'draft',
  `filed_by` BIGINT UNSIGNED,
  `filed_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_disciplinary_cases_12` (`organization_id`, `case_no`),
  KEY `idx_disciplinary_cases_organization_id` (`organization_id`),
  CONSTRAINT `fk_disciplinary_cases_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_cases_organization_unit_id` (`organization_unit_id`),
  CONSTRAINT `fk_disciplinary_cases_organization_unit_id` FOREIGN KEY (`organization_unit_id`) REFERENCES `organization_units` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_cases_filed_by` (`filed_by`),
  CONSTRAINT `fk_disciplinary_cases_filed_by` FOREIGN KEY (`filed_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_parties` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED,
  `party_role` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_parties_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_parties_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_parties_person_id` (`person_id`),
  CONSTRAINT `fk_disciplinary_parties_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_parties_membership_id` (`membership_id`),
  CONSTRAINT `fk_disciplinary_parties_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_evidence` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `file_id` BIGINT UNSIGNED NOT NULL,
  `description` TEXT,
  `uploaded_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_evidence_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_evidence_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_evidence_file_id` (`file_id`),
  CONSTRAINT `fk_disciplinary_evidence_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_evidence_uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_disciplinary_evidence_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_investigations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `investigator_id` BIGINT UNSIGNED NOT NULL,
  `findings` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_investigations_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_investigations_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_investigations_investigator_id` (`investigator_id`),
  CONSTRAINT `fk_disciplinary_investigations_investigator_id` FOREIGN KEY (`investigator_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_hearings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `scheduled_at` DATETIME NOT NULL,
  `venue` VARCHAR(255),
  `minutes` TEXT,
  `outcome` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_hearings_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_hearings_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_decisions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `action_type` VARCHAR(40) NOT NULL,
  `reason` TEXT,
  `effective_from` DATE,
  `effective_to` DATE,
  `status` VARCHAR(30) NOT NULL DEFAULT 'proposed',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_decisions_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_decisions_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_decisions_membership_id` (`membership_id`),
  CONSTRAINT `fk_disciplinary_decisions_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_decision_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `comments` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_approvals_disciplinary_decision_id` (`disciplinary_decision_id`),
  CONSTRAINT `fk_disciplinary_approvals_disciplinary_decision_id` FOREIGN KEY (`disciplinary_decision_id`) REFERENCES `disciplinary_decisions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_approvals_reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_disciplinary_approvals_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_appeals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_decision_id` BIGINT UNSIGNED NOT NULL,
  `appellant_person_id` BIGINT UNSIGNED NOT NULL,
  `grounds` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_appeals_disciplinary_decision_id` (`disciplinary_decision_id`),
  CONSTRAINT `fk_disciplinary_appeals_disciplinary_decision_id` FOREIGN KEY (`disciplinary_decision_id`) REFERENCES `disciplinary_decisions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_appeals_appellant_person_id` (`appellant_person_id`),
  CONSTRAINT `fk_disciplinary_appeals_appellant_person_id` FOREIGN KEY (`appellant_person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_reinstatements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_decision_id` BIGINT UNSIGNED NOT NULL,
  `membership_id` BIGINT UNSIGNED NOT NULL,
  `requested_by` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `approved_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_reinstatements_disciplinary_decision_id` (`disciplinary_decision_id`),
  CONSTRAINT `fk_disciplinary_reinstatements_disciplinary_decision_id` FOREIGN KEY (`disciplinary_decision_id`) REFERENCES `disciplinary_decisions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_reinstatements_membership_id` (`membership_id`),
  CONSTRAINT `fk_disciplinary_reinstatements_membership_id` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_reinstatements_requested_by` (`requested_by`),
  CONSTRAINT `fk_disciplinary_reinstatements_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_reinstatements_approved_by` (`approved_by`),
  CONSTRAINT `fk_disciplinary_reinstatements_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinary_case_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `disciplinary_case_id` BIGINT UNSIGNED NOT NULL,
  `event_type` VARCHAR(60) NOT NULL,
  `details` JSON,
  `actor_id` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_case_events_disciplinary_case_id` (`disciplinary_case_id`),
  CONSTRAINT `fk_disciplinary_case_events_disciplinary_case_id` FOREIGN KEY (`disciplinary_case_id`) REFERENCES `disciplinary_cases` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_disciplinary_case_events_actor_id` (`actor_id`),
  CONSTRAINT `fk_disciplinary_case_events_actor_id` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `consent_purposes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `policy_version` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_consent_purposes_7` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `person_consents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `consent_purpose_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(25) NOT NULL,
  `source` VARCHAR(40),
  `evidence_file_id` BIGINT UNSIGNED,
  `effective_at` DATETIME NOT NULL,
  `withdrawn_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_person_consents_person_id` (`person_id`),
  CONSTRAINT `fk_person_consents_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_person_consents_consent_purpose_id` (`consent_purpose_id`),
  CONSTRAINT `fk_person_consents_consent_purpose_id` FOREIGN KEY (`consent_purpose_id`) REFERENCES `consent_purposes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_person_consents_evidence_file_id` (`evidence_file_id`),
  CONSTRAINT `fk_person_consents_evidence_file_id` FOREIGN KEY (`evidence_file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `blood_group_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `blood_group` VARCHAR(5) NOT NULL,
  `verification_method` VARCHAR(50),
  `verified_by` BIGINT UNSIGNED,
  `verified_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blood_group_verifications_person_id` (`person_id`),
  CONSTRAINT `fk_blood_group_verifications_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_blood_group_verifications_verified_by` (`verified_by`),
  CONSTRAINT `fk_blood_group_verifications_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `donor_preferences` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `willingness` VARCHAR(30) NOT NULL,
  `availability` VARCHAR(30),
  `last_donation_date` DATE,
  `visibility` VARCHAR(30) NOT NULL DEFAULT 'private',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_donor_preferences_9` (`person_id`),
  KEY `idx_donor_preferences_person_id` (`person_id`),
  CONSTRAINT `fk_donor_preferences_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `donor_contact_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `requester_person_id` BIGINT UNSIGNED NOT NULL,
  `donor_person_id` BIGINT UNSIGNED NOT NULL,
  `organization_id` BIGINT UNSIGNED,
  `purpose` TEXT,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_donor_contact_requests_requester_person_id` (`requester_person_id`),
  CONSTRAINT `fk_donor_contact_requests_requester_person_id` FOREIGN KEY (`requester_person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_donor_contact_requests_donor_person_id` (`donor_person_id`),
  CONSTRAINT `fk_donor_contact_requests_donor_person_id` FOREIGN KEY (`donor_person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_donor_contact_requests_organization_id` (`organization_id`),
  CONSTRAINT `fk_donor_contact_requests_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sensitive_access_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_user_id` BIGINT UNSIGNED NOT NULL,
  `person_id` BIGINT UNSIGNED NOT NULL,
  `purpose` VARCHAR(100) NOT NULL,
  `access_type` VARCHAR(40) NOT NULL,
  `accessed_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sensitive_access_logs_actor_user_id` (`actor_user_id`),
  CONSTRAINT `fk_sensitive_access_logs_actor_user_id` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_sensitive_access_logs_person_id` (`person_id`),
  CONSTRAINT `fk_sensitive_access_logs_person_id` FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `archive_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `record_type` VARCHAR(60) NOT NULL,
  `retention_years` SMALLINT UNSIGNED,
  `policy_json` JSON,
  `status` VARCHAR(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_archive_policies_organization_id` (`organization_id`),
  CONSTRAINT `fk_archive_policies_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `archive_snapshots` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `archive_policy_id` BIGINT UNSIGNED NOT NULL,
  `entity_type` VARCHAR(60) NOT NULL,
  `entity_id` BIGINT UNSIGNED NOT NULL,
  `snapshot` JSON NOT NULL,
  `archived_at` DATETIME NOT NULL,
  `archived_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_archive_snapshots_archive_policy_id` (`archive_policy_id`),
  CONSTRAINT `fk_archive_snapshots_archive_policy_id` FOREIGN KEY (`archive_policy_id`) REFERENCES `archive_policies` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_archive_snapshots_archived_by` (`archived_by`),
  CONSTRAINT `fk_archive_snapshots_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `report_definitions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_id` BIGINT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `report_type` VARCHAR(70) NOT NULL,
  `filters` JSON,
  `columns_config` JSON,
  `created_by` BIGINT UNSIGNED,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_definitions_organization_id` (`organization_id`),
  CONSTRAINT `fk_report_definitions_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_report_definitions_created_by` (`created_by`),
  CONSTRAINT `fk_report_definitions_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `report_exports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_definition_id` BIGINT UNSIGNED,
  `requested_by` BIGINT UNSIGNED NOT NULL,
  `file_id` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `filters_snapshot` JSON,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_exports_report_definition_id` (`report_definition_id`),
  CONSTRAINT `fk_report_exports_report_definition_id` FOREIGN KEY (`report_definition_id`) REFERENCES `report_definitions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_report_exports_requested_by` (`requested_by`),
  CONSTRAINT `fk_report_exports_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
  KEY `idx_report_exports_file_id` (`file_id`),
  CONSTRAINT `fk_report_exports_file_id` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(150) NOT NULL,
  `setting_value` JSON,
  `is_secret` BOOLEAN NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_system_settings_7` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `backup_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `requested_by` BIGINT UNSIGNED,
  `status` VARCHAR(30) NOT NULL,
  `storage_path` VARCHAR(700),
  `started_at` DATETIME,
  `finished_at` DATETIME,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_backup_jobs_requested_by` (`requested_by`),
  CONSTRAINT `fk_backup_jobs_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `health_checks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `check_name` VARCHAR(120) NOT NULL,
  `status` VARCHAR(30) NOT NULL,
  `details` JSON,
  `checked_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `payment_reconciliation` ADD CONSTRAINT `fk_payment_reconciliation_bank_statement_line_id` FOREIGN KEY (`bank_statement_line_id`) REFERENCES `bank_statement_lines` (`id`) ON DELETE RESTRICT;
