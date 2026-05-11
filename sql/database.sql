-- Databáze pro Chores Tracker
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS `chores_tracker` CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;
USE `chores_tracker`;

-- Tabulka uživatelů
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('user', 'manager', 'admin') DEFAULT 'user',
  `points` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` BOOLEAN DEFAULT TRUE,
  `profile_image` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka kategorií úkolů
CREATE TABLE `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE,
  `color` VARCHAR(7) DEFAULT '#6c757d',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka odměn
CREATE TABLE `rewards` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `cost_points` INT NOT NULL DEFAULT 50,
  `is_active` BOOLEAN DEFAULT TRUE,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka úkolů
CREATE TABLE `chores` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `points` INT DEFAULT 10,
  `category_id` INT UNSIGNED,
  `frequency` ENUM('once', 'daily', 'weekly', 'monthly') DEFAULT 'once',
  `estimated_time` INT DEFAULT 30,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka přiřazených úkolů
CREATE TABLE `user_chores` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `chore_id` INT UNSIGNED NOT NULL,
  `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `completed_at` TIMESTAMP NULL,
  `status` ENUM('in_progress', 'completed', 'rejected') DEFAULT 'in_progress',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`chore_id`) REFERENCES `chores`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Indexy pro lepší výkon
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_chores_category ON chores(category_id);
CREATE INDEX idx_user_chores_status ON user_chores(status);
CREATE INDEX idx_user_chores_due_date ON user_chores(due_date);

-- Testovací data - kategorie
INSERT INTO `categories` (`name`, `color`) VALUES
('Kuchyně', '#e74c3c'),
('Domácí práce', '#3498db'),
('Úklid', '#2ecc71'),
('Nákupy', '#f39c12'),
('Zvířata', '#9b59b6');

-- Testovací data - uživatelé
INSERT INTO `users` (`email`, `username`, `password_hash`, `role`, `points`) VALUES
('admin@example.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 100),
('manager@example.com', 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 50),
('user@example.com', 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 30),
('john@example.com', 'john_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 15),
('jane@example.com', 'jane_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 25);

-- Testovací data - úkoly (category_id odkazuje na categories.id)
INSERT INTO `chores` (`title`, `description`, `points`, `category_id`, `frequency`, `estimated_time`, `created_by`) VALUES
('Umyj nádobí', 'Umytí všech špinavých nádobí v dřezu a jejich uložení', 15, 1, 'daily', 20, 2),
('Vynést koš', 'Vynesení odpadkového koše a výměna pytle', 10, 2, 'daily', 5, 2),
('Vysát byt', 'Důkladné vysání všech místností v bytě', 25, 3, 'weekly', 45, 2),
('Nakoupit potraviny', 'Nákup podle předem připraveného seznamu', 20, 4, 'weekly', 60, 2),
('Vyvenčit psa', 'Procházka se psem po okolí', 10, 5, 'daily', 30, 2);

-- Testovací data - odměny
INSERT INTO `rewards` (`title`, `description`, `cost_points`, `created_by`) VALUES
('Vyhni si úkol', 'Přeskoč jednou svůj úkol bez sankce', 30, 1),
('Výběr filmů na večer', 'Zvol si filmy na filmový večer', 50, 1),
('Volný čas', 'Odpočiň si si klidně 1 hodinu', 20, 1);

-- Testovací data - přiřazené úkoly
INSERT INTO `user_chores` (`user_id`, `chore_id`, `assigned_by`, `due_date`, `status`, `completed_at`) VALUES
(3, 1, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'completed', NOW()),
(4, 2, 2, CURDATE(), 'in_progress', NULL),
(5, 3, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'in_progress', NULL),
(3, 4, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'in_progress', NULL);