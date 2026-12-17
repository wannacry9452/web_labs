CREATE DATABASE IF NOT EXISTS `lab12_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lab12_db`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `fullname` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `role` VARCHAR(50) DEFAULT 'Оюутан',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`, `password`, `fullname`, `email`, `role`, `created_at`) VALUES
('admin', '$2y$12$6jT2806s41m5v/8b3iL1quJz0a0a5E/5eK7UvhP38xGq23.cI155W', 'Бат-Эрдэнэ (Админ)', 'admin@school.edu.mn', 'Администратор', NOW()),
('student', '$2y$12$R.B7gXh8B8/FkZ5K2l1fsu2f05iX0z.f8e.b6b81jL5VdK9j3m5mS', 'Тэмүүлэн (Оюутан)', 'student@school.edu.mn', 'Оюутан', NOW());
