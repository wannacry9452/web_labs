CREATE DATABASE IF NOT EXISTS `lab9_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lab9_db`;

CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `tag` VARCHAR(100) NOT NULL,
    `icon` VARCHAR(50) DEFAULT '❖',
    `summary` TEXT NOT NULL,
    `details` TEXT NOT NULL,
    `features` TEXT,
    `chips` VARCHAR(255) DEFAULT '',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `projects` (`title`, `tag`, `icon`, `summary`, `details`, `features`, `chips`, `created_at`) VALUES
('Gaming Hub', 'HTML + CSS + JS', '🎮', 'Тоглоомын мэдээлэл, үнэлгээ, заавар бүхий веб платформ.', 'Тоглоомын мэдээлэл, үнэлгээ, зааврыг нэг дор цуглуулсан веб платформ. Хэрэглэгч тоглоом хайж, ангилалаар нь шүүж, товч тайлбарыг хялбар олох боломжтой.', 'Тоглоомын жагсаалт, ангилал\nҮнэлгээ ба тайлбар хэсэг\nУтас болон компьютерт тохирсон зохион байгуулалт', 'HTML, CSS, JavaScript', NOW()),
('Volleyball 101', 'HTML + CSS', '🏐', 'Волейболын дүрэм, байрлал, ур чадварыг танилцуулах сайт.', 'Волейболд шинээр орж буй хүмүүст зориулсан танилцуулга сайт. Дүрэм, тоглогчдын байрлал, үндсэн техникийг ойлгомжтой тайлбарласан.', 'Тоглоомын үндсэн дүрэм\nТоглогчдын байрлал ба үүрэг\nПас, сервис, довтолгооны техник', 'HTML, CSS', NOW()),
('Онлайн номын сан', 'UI/UX Design', '📚', 'Ном хайх, уншихад хялбар хэрэглэгчийн интерфэйсийн санаа.', 'Ном хайх, сонгох, уншихад хялбар хэрэглэгчийн интерфэйсийн загвар. Энгийн, цэвэрхэн, ойлгомжтой хэрэглээг гол зорилго болгосон.', 'Хайлт ба ангиллын дэлгэц\nНомын дэлгэрэнгүй хуудас\nУншихад тохиромжтой харагдац', 'UI/UX, Wireframe, Загвар', NOW());
