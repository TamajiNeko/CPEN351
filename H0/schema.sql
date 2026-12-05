-- Database creation (optional, run if database doesn't exist yet)
CREATE DATABASE IF NOT EXISTS `cpen351_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cpen351_db`;

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert a default demo user:
-- Username: admin
-- Password: password123 (hashed via password_hash('password123', PASSWORD_DEFAULT))
INSERT INTO `users` (`username`, `password`)
VALUES ('admin', '$2y$10$w0jZl8U/Yn.Xp78o5v9uUOp71P55lYyRzC9yGfF2U5Vq0k.b3HwK2')
ON DUPLICATE KEY UPDATE `username` = `username`;
