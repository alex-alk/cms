<?php
require 'database/connection.php';
$pdo = get_PDO();

$sql = 'CREATE TABLE IF NOT EXISTS facilities (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  name varchar(150) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_facility_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS master_countries (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  iso2 char(2) DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  provider_id bigint(20) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_country_iso2 (iso2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS providers (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  code varchar(50) NOT NULL,
  name varchar(150) NOT NULL,
  api_url varchar(500) DEFAULT NULL,
  username varchar(255) DEFAULT NULL,
  password text DEFAULT NULL,
  api_key text DEFAULT NULL,
  is_active tinyint(1) NOT NULL DEFAULT 1,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_providers_code (code),
  UNIQUE KEY uq_providers_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_countries (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  master_country_id bigint(20) UNSIGNED NOT NULL,
  external_id varchar(100) NOT NULL,
  name varchar(255) NOT NULL,
  iso2 char(2) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_provider_country_external (provider_id,external_id),
  KEY idx_provider_countries_master (master_country_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_departures (
  id int(11) NOT NULL AUTO_INCREMENT,
  provider varchar(50) NOT NULL,
  external_id varchar(100) NOT NULL,
  departure_city varchar(255) NOT NULL,
  arrival_city varchar(255) NOT NULL,
  departure_date date NOT NULL,
  nights smallint(5) UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY unique_provider_departure (provider,external_id),
  KEY idx_departure_search (arrival_city,departure_city,departure_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS users (
  id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  email varchar(100) NOT NULL,
  password varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS catalog_countries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cc CHAR(2) NOT NULL,
  name VARCHAR(255) NOT NULL,
  name_ro VARCHAR(255) DEFAULT NULL,
  UNIQUE KEY unique_cc (cc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS import_history (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  import_type varchar(50) NOT NULL DEFAULT \'geography\',
  started_at datetime NOT NULL,
  finished_at datetime DEFAULT NULL,
  status enum(\'running\',\'success\',\'partial\',\'failed\') NOT NULL DEFAULT \'running\',
  countries_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  regions_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  cities_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  created_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  updated_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  unmatched_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  error_count int(10) UNSIGNED NOT NULL DEFAULT 0,
  error_message text DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_import_provider (provider_id),
  KEY idx_import_started (started_at),
  KEY idx_import_status (status),
  CONSTRAINT fk_import_history_provider FOREIGN KEY (provider_id) REFERENCES providers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS master_regions (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  country_id bigint(20) UNSIGNED NOT NULL,
  name varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_region_country_name (country_id,name),
  CONSTRAINT fk_region_country FOREIGN KEY (country_id) REFERENCES master_countries (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_facilities (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  facility_id bigint(20) UNSIGNED DEFAULT NULL,
  name varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_provider_facility (provider_id,name),
  KEY idx_provider_facility_master (facility_id),
  CONSTRAINT fk_provider_facilities_master FOREIGN KEY (facility_id) REFERENCES facilities (id),
  CONSTRAINT fk_provider_facilities_provider FOREIGN KEY (provider_id) REFERENCES providers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS master_cities (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  country_id bigint(20) UNSIGNED NOT NULL,
  region_id bigint(20) UNSIGNED DEFAULT NULL,
  name varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_city_region_name (region_id,name),
  KEY idx_city_country (country_id),
  CONSTRAINT fk_city_country FOREIGN KEY (country_id) REFERENCES master_countries (id),
  CONSTRAINT fk_city_region FOREIGN KEY (region_id) REFERENCES master_regions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_regions (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  master_region_id bigint(20) UNSIGNED NOT NULL,
  provider_country_id bigint(20) UNSIGNED NOT NULL,
  external_id varchar(100) NOT NULL,
  name varchar(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_provider_region_external (provider_id,external_id),
  KEY fk_provider_region_country (provider_country_id),
  KEY idx_provider_region_master (master_region_id),
  CONSTRAINT fk_provider_region_country FOREIGN KEY (provider_country_id) REFERENCES provider_countries (id),
  CONSTRAINT fk_provider_region_master FOREIGN KEY (master_region_id) REFERENCES master_regions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS staging_geography (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  import_id bigint(20) UNSIGNED NOT NULL,
  provider_id bigint(20) UNSIGNED NOT NULL,
  external_id varchar(100) NOT NULL,
  name varchar(255) NOT NULL,
  type enum(\'country\',\'region\',\'city\') NOT NULL,
  parent_external_id varchar(100) DEFAULT NULL,
  iso2 char(2) DEFAULT NULL,
  processed tinyint(1) NOT NULL DEFAULT 0,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_staging_import_external (import_id,external_id),
  KEY idx_staging_processing (import_id,type,processed),
  KEY idx_staging_parent (import_id,parent_external_id),
  KEY fk_staging_provider (provider_id),
  CONSTRAINT fk_staging_import FOREIGN KEY (import_id) REFERENCES import_history (id),
  CONSTRAINT fk_staging_provider FOREIGN KEY (provider_id) REFERENCES providers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS hotels (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  stars tinyint(3) UNSIGNED DEFAULT NULL,
  city_id bigint(20) UNSIGNED DEFAULT NULL,
  address varchar(500) DEFAULT NULL,
  description text DEFAULT NULL,
  latitude decimal(10,7) DEFAULT NULL,
  longitude decimal(10,7) DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_hotels_city (city_id),
  KEY idx_hotels_name (name),
  CONSTRAINT fk_hotels_city FOREIGN KEY (city_id) REFERENCES master_cities (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_cities (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  master_city_id bigint(20) UNSIGNED NOT NULL,
  provider_region_id bigint(20) UNSIGNED DEFAULT NULL,
  external_id varchar(100) NOT NULL,
  name varchar(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_provider_city_external (provider_id,external_id),
  KEY fk_provider_city_region (provider_region_id),
  KEY idx_provider_city_master (master_city_id),
  CONSTRAINT fk_provider_city_master FOREIGN KEY (master_city_id) REFERENCES master_cities (id),
  CONSTRAINT fk_provider_city_region FOREIGN KEY (provider_region_id) REFERENCES provider_regions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_hotels (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_id bigint(20) UNSIGNED NOT NULL,
  hotel_id bigint(20) UNSIGNED DEFAULT NULL,
  external_id varchar(100) NOT NULL,
  name varchar(255) NOT NULL,
  stars tinyint(3) UNSIGNED DEFAULT NULL,
  city_id bigint(20) UNSIGNED DEFAULT NULL,
  address varchar(500) DEFAULT NULL,
  latitude decimal(10,7) DEFAULT NULL,
  longitude decimal(10,7) DEFAULT NULL,
  description text DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uq_provider_external_hotel (provider_id,external_id),
  KEY idx_provider_hotels_hotel (hotel_id),
  KEY idx_provider_hotels_city (city_id),
  CONSTRAINT fk_provider_hotels_city FOREIGN KEY (city_id) REFERENCES master_cities (id),
  CONSTRAINT fk_provider_hotels_hotel FOREIGN KEY (hotel_id) REFERENCES hotels (id),
  CONSTRAINT fk_provider_hotels_provider FOREIGN KEY (provider_id) REFERENCES providers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_hotel_facilities (
  provider_hotel_id bigint(20) UNSIGNED NOT NULL,
  provider_facility_id bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (provider_hotel_id,provider_facility_id),
  KEY fk_hotel_facilities_facility (provider_facility_id),
  CONSTRAINT fk_hotel_facilities_facility FOREIGN KEY (provider_facility_id) REFERENCES provider_facilities (id) ON DELETE CASCADE,
  CONSTRAINT fk_hotel_facilities_hotel FOREIGN KEY (provider_hotel_id) REFERENCES provider_hotels (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);

$sql = 'CREATE TABLE IF NOT EXISTS provider_hotel_images (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  provider_hotel_id bigint(20) UNSIGNED NOT NULL,
  image_url varchar(1000) NOT NULL,
  position int(10) UNSIGNED DEFAULT 0,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_provider_hotel_images_hotel (provider_hotel_id,position),
  CONSTRAINT fk_provider_hotel_images_hotel FOREIGN KEY (provider_hotel_id) REFERENCES provider_hotels (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
$pdo->exec($sql);
