-- Ghost Note Database Schema
-- Database: ghost_note

CREATE DATABASE IF NOT EXISTS `ghost_note` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ghost_note`;

-- Table structure for table `notes`
CREATE TABLE IF NOT EXISTS `notes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `message` TEXT NOT NULL,
    `color` VARCHAR(50) NOT NULL DEFAULT 'glass-blue',
    `likes` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional starter sample notes
INSERT INTO `notes` (`message`, `color`, `likes`) VALUES
('Sometimes I listen to rain sounds just to feel calm. 🌧️', 'glass-blue', 12),
('I pretend to be confident, but I have no idea what I am doing half the time. 🤫', 'glass-pink', 34),
('I secretly love listening to 2000s pop songs when coding. 🎧', 'glass-purple', 19),
('I hope whoever is reading this has an amazing day! ✨', 'glass-green', 42);
