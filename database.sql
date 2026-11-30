CREATE DATABASE IF NOT EXISTS candiv_estate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE candiv_estate;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO admins (id, full_name, email, password_hash)
VALUES (1, 'CANDIV Admin', 'admin@candiv.com', '$2y$10$ynFDhhgYiPee4azJs9tXx.7AN/aoRzJg7EW.Iql1rI58jnF68B4rK')
ON DUPLICATE KEY UPDATE email = VALUES(email), password_hash = VALUES(password_hash);

CREATE TABLE IF NOT EXISTS properties (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_no VARCHAR(40) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  property_type ENUM('building','apartment','land','commercial') NOT NULL,
  listing_type ENUM('sale','rent') NOT NULL DEFAULT 'sale',
  location VARCHAR(190) NOT NULL,
  state VARCHAR(100) NULL,
  price DECIMAL(18,2) NOT NULL,
  bedrooms VARCHAR(20) NULL,
  bathrooms INT UNSIGNED NULL,
  plots DECIMAL(10,2) NULL,
  description TEXT NOT NULL,
  title_document VARCHAR(140) NULL,
  status ENUM('pending','draft','active','sold','rented','archived') NOT NULL DEFAULT 'active',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  cover_image VARCHAR(255) NULL,
  video_path VARCHAR(255) NULL,
  owner_name VARCHAR(140) NULL,
  owner_phone VARCHAR(60) NULL,
  owner_email VARCHAR(190) NULL,
  owner_type VARCHAR(60) NULL DEFAULT 'owner',
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_property_status (status), INDEX idx_property_type (property_type), INDEX idx_property_price (price),
  CONSTRAINT fk_property_admin FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blog_posts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  category VARCHAR(100) NOT NULL DEFAULT 'Property Guide',
  excerpt TEXT NOT NULL,
  content LONGTEXT NOT NULL,
  featured_image VARCHAR(255) NULL,
  author_name VARCHAR(120) NOT NULL DEFAULT 'CANDIV Editorial',
  read_time VARCHAR(30) NOT NULL DEFAULT '5 min read',
  status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  views_count INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_blog_status (status),
  INDEX idx_blog_category (category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS property_images (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  property_id BIGINT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_image_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  email VARCHAR(190) NOT NULL,
  enquiry_type VARCHAR(100) NOT NULL,
  preferred_location VARCHAR(190) NULL,
  min_budget DECIMAL(18,2) NULL,
  max_budget DECIMAL(18,2) NULL,
  message TEXT NOT NULL,
  status ENUM('new','contacted','closed','spam') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_status (status), INDEX idx_contact_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inspections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  email VARCHAR(190) NOT NULL,
  property_type VARCHAR(100) NULL,
  property_reference VARCHAR(100) NULL,
  location VARCHAR(190) NOT NULL,
  preferred_date DATE NOT NULL,
  preferred_time VARCHAR(30) NOT NULL,
  attendees INT UNSIGNED NOT NULL DEFAULT 1,
  inspection_type VARCHAR(60) NOT NULL DEFAULT 'Physical Inspection',
  message TEXT NULL,
  status ENUM('new','confirmed','completed','cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS email_templates (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS email_messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  template_id BIGINT UNSIGNED NULL,
  recipient_name VARCHAR(140) NULL,
  recipient_email VARCHAR(190) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('sent','failed') NOT NULL,
  error_message VARCHAR(255) NULL,
  sent_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email_created (created_at)
) ENGINE=InnoDB;
