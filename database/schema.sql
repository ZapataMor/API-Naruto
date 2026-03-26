CREATE DATABASE IF NOT EXISTS naruto_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE naruto_app;

CREATE TABLE IF NOT EXISTS characters (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id BIGINT NULL,
  name VARCHAR(180) NOT NULL,
  images_json JSON NOT NULL,
  jutsu_json JSON NOT NULL,
  nature_types_json JSON NOT NULL,
  debut_json JSON NOT NULL,
  family_json JSON NOT NULL,
  personal_json JSON NOT NULL,
  rank_json JSON NOT NULL,
  tools_json JSON NOT NULL,
  voice_actors_json JSON NOT NULL,
  raw_payload JSON NOT NULL,
  origin_source ENUM('dattebayo', 'local') NOT NULL DEFAULT 'local',
  last_synced_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_characters_external_id (external_id),
  KEY idx_characters_name (name),
  KEY idx_characters_deleted_at (deleted_at)
);

CREATE TABLE IF NOT EXISTS character_sync_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  requested_name VARCHAR(180) NULL,
  requested_page INT NOT NULL DEFAULT 1,
  requested_limit INT NOT NULL DEFAULT 12,
  imported_count INT NOT NULL DEFAULT 0,
  status ENUM('SUCCESS', 'FAILED') NOT NULL,
  error_message TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);
