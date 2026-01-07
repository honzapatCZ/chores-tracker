-- Databáze pro Chores Tracker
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

-- Tabulka úkolů
CREATE TABLE `chores` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `points` INT DEFAULT 10,
  `category` VARCHAR(50) DEFAULT 'general',
  `frequency` ENUM('once', 'daily', 'weekly', 'monthly') DEFAULT 'once',
  `estimated_time` INT DEFAULT 30,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka přiřazených úkolů
CREATE TABLE `user_chores` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `chore_id` INT UNSIGNED NOT NULL,
  `assigned_by` INT UNSIGNED,
  `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `due_date` DATE,
  `completed_at` TIMESTAMP NULL,
  `proof_image` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT,
  `status` ENUM('pending', 'in_progress', 'completed', 'verified', 'rejected') DEFAULT 'pending',
  `rating` TINYINT CHECK (rating >= 1 AND rating <= 5),
  `verified_by` INT UNSIGNED,
  `verified_at` TIMESTAMP NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`chore_id`) REFERENCES `chores`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`verified_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabulka notifikací
CREATE TABLE `notifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `type` ENUM('assigned', 'completed', 'verified', 'system', 'message') DEFAULT 'system',
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `related_id` INT UNSIGNED,
  `related_type` VARCHAR(50),
  `is_read` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Indexy pro lepší výkon
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_chores_category ON chores(category);
CREATE INDEX idx_user_chores_status ON user_chores(status);
CREATE INDEX idx_user_chores_due_date ON user_chores(due_date);
CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read);

-- Testovací data
INSERT INTO `users` (`email`, `username`, `password_hash`, `role`, `points`) VALUES
('admin@example.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 100),
('manager@example.com', 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 50),
('user@example.com', 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 30),
('john@example.com', 'john_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 15),
('jane@example.com', 'jane_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 25);

INSERT INTO `chores` (`title`, `description`, `points`, `category`, `frequency`, `estimated_time`, `created_by`) VALUES
('Umyj nádobí', 'Umytí všech špinavých nádobí v dřezu a jejich uložení', 15, 'kitchen', 'daily', 20, 2),
('Vynést koš', 'Vynesení odpadkového koše a výměna pytle', 10, 'house', 'daily', 5, 2),
('Vysát byt', 'Důkladné vysání všech místností v bytě', 25, 'cleaning', 'weekly', 45, 2),
('Nakoupit potraviny', 'Nákup podle předem připraveného seznamu', 20, 'shopping', 'weekly', 60, 2),
('Vyvenčit psa', 'Procházka se psem po okolí', 10, 'pets', 'daily', 30, 2);

INSERT INTO `user_chores` (`user_id`, `chore_id`, `assigned_by`, `due_date`, `status`, `completed_at`) VALUES
(3, 1, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'completed', NOW()),
(4, 2, 2, CURDATE(), 'pending', NULL),
(5, 3, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'in_progress', NULL),
(3, 4, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'pending', NULL);

INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `related_id`, `related_type`) VALUES
(3, 'assigned', 'Nový úkol', 'Byl vám přiřazen nový úkol: "Umyj nádobí"', 1, 'chore'),
(4, 'assigned', 'Nový úkol', 'Byl vám přiřazen nový úkol: "Vynést koš"', 2, 'chore'),
(2, 'completed', 'Úkol dokončen', 'Uživatel user dokončil úkol: "Umyj nádobí"', 1, 'chore');