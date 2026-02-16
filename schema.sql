CREATE DATABASE IF NOT EXISTS esahub_africa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE esahub_africa;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE
);

CREATE TABLE programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  summary TEXT NOT NULL,
  description LONGTEXT NOT NULL,
  delivery_mode ENUM('online','physical','both') NOT NULL DEFAULT 'online',
  duration VARCHAR(120) NULL,
  price_label VARCHAR(120) NULL,
  featured_image VARCHAR(255) NULL,
  whatsapp_prefill TEXT NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_program_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  excerpt TEXT NULL,
  content LONGTEXT NOT NULL,
  featured_image VARCHAR(255) NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  program_id INT NOT NULL,
  full_name VARCHAR(180) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(180) NULL,
  gender VARCHAR(40) NULL,
  age_range VARCHAR(50) NULL,
  preferred_mode ENUM('online','physical','both') NOT NULL,
  message TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip_address VARCHAR(64) NOT NULL,
  user_agent TEXT NOT NULL,
  CONSTRAINT fk_lead_program FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE settings (
  id INT PRIMARY KEY,
  hub_address TEXT NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(180) NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES
('Career Development', 'career-development'),
('Personal Development', 'personal-development'),
('Business Development', 'business-development'),
('Skills Development', 'skills-development'),
('HDC', 'hdc');

INSERT INTO settings (id, hub_address, phone, email) VALUES
(1, '1st floor of Risk Mitigation and Engineering Plaza opp zone 1 police station Buk Road Kano.', '+2347013596333', 'esahubafrica@gmail.com');

-- Default admin credentials: username=admin, password=Admin@12345 (change immediately after first login)
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$12$Am1aMaoBwtQsNkpssvjZTehRE3vBXf7Igac1vDg7mmaJrmh8utbWq');
