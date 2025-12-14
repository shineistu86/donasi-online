-- Database: donasi_online
CREATE DATABASE IF NOT EXISTS donasi_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE donasi_online;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Using 255 to accommodate bcrypt hash
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: Insert a sample admin user (username: admin, password: password123)
-- For backward compatibility, you can still insert MD5-hashed passwords
INSERT IGNORE INTO `users` (`username`, `password`) VALUES
('admin', MD5('password123')),
('user1', MD5('userpass123'));

-- For new users with better security (using bcrypt), you would register them through the PHP application
-- which uses password_hash(). For manual insertion, you'd need to generate bcrypt hashes:
-- INSERT IGNORE INTO `users` (`username`, `password`) VALUES
-- ('secure_user', '$2y$10$example_bcrypt_hashed_password');