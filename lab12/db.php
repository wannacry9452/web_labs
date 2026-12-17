<?php

$db_host = 'localhost';
$db_name = 'lab12_db';
$db_user = 'root';
$db_pass = '';
$charset = 'utf8mb4';

$pdo = null;

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {

    $sqlite_file = __DIR__ . '/database.sqlite';
    try {
        $pdo = new PDO("sqlite:" . $sqlite_file);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                fullname TEXT NOT NULL,
                email TEXT NOT NULL,
                role TEXT DEFAULT 'Оюутан',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $check = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch();
        if ($check['count'] == 0) {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname, email, role) VALUES (?, ?, ?, ?, ?)");

            $stmt->execute([
                'admin',
                password_hash('admin123', PASSWORD_BCRYPT),
                'Бат-Эрдэнэ (Админ)',
                'admin@school.edu.mn',
                'Администратор'
            ]);

            $stmt->execute([
                'student',
                password_hash('student123', PASSWORD_BCRYPT),
                'Тэмүүлэн (Оюутан)',
                'student@school.edu.mn',
                'Оюутан'
            ]);
        }
    } catch (PDOException $sqle) {
        die("Өгөгдлийн сангийн алдаа: " . $sqle->getMessage());
    }
}
