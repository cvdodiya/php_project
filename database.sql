-- database.sql
-- Run this SQL to set up the project database

CREATE DATABASE IF NOT EXISTS php_crud_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_crud_demo;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Parent categories table (for dropdown)
CREATE TABLE IF NOT EXISTS parent_categories (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    image       VARCHAR(255) DEFAULT NULL,
    parent_id   INT UNSIGNED DEFAULT NULL,
    status      TINYINT(1) DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parent_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sample parent categories
INSERT INTO parent_categories (name) VALUES
('Electronics'), ('Clothing'), ('Food & Beverages'), ('Books'), ('Sports'), ('Home & Garden');
