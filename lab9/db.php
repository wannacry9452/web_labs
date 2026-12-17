<?php
$db_host = 'localhost';
$db_name = 'lab9_db';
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
            CREATE TABLE IF NOT EXISTS projects (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                tag TEXT NOT NULL,
                icon TEXT DEFAULT '❖',
                summary TEXT NOT NULL,
                details TEXT NOT NULL,
                features TEXT,
                chips TEXT DEFAULT '',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $check = $pdo->query("SELECT COUNT(*) as count FROM projects")->fetch();
        if ($check['count'] == 0) {
            $stmt = $pdo->prepare("INSERT INTO projects (title, tag, icon, summary, details, features, chips) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                'Gaming Hub',
                'HTML + CSS + JS',
                '🎮',
                'Тоглоомын мэдээлэл, үнэлгээ, заавар бүхий веб платформ.',
                'Тоглоомын мэдээлэл, үнэлгээ, зааврыг нэг дор цуглуулсан веб платформ. Хэрэглэгч тоглоом хайж, ангилалаар нь шүүж, товч тайлбарыг хялбар олох боломжтой.',
                "Тоглоомын жагсаалт, ангилал\nҮнэлгээ ба тайлбар хэсэг\nУтас болон компьютерт тохирсон зохион байгуулалт",
                'HTML, CSS, JavaScript'
            ]);
            $stmt->execute([
                'Volleyball 101',
                'HTML + CSS',
                '🏐',
                'Волейболын дүрэм, байрлал, ур чадварыг танилцуулах сайт.',
                'Волейболд шинээр орж буй хүмүүст зориулсан танилцуулга сайт. Дүрэм, тоглогчдын байрлал, үндсэн техникийг ойлгомжтой тайлбарласан.',
                "Тоглоомын үндсэн дүрэм\nТоглогчдын байрлал ба үүрэг\nПас, сервис, довтолгооны техник",
                'HTML, CSS'
            ]);
            $stmt->execute([
                'Онлайн номын сан',
                'UI/UX Design',
                '📚',
                'Ном хайх, уншихад хялбар хэрэглэгчийн интерфэйсийн санаа.',
                'Ном хайх, сонгох, уншихад хялбар хэрэглэгчийн интерфэйсийн загвар. Энгийн, цэвэрхэн, ойлгомжтой хэрэглээг гол зорилго болгосон.',
                "Хайлт ба ангиллын дэлгэц\nНомын дэлгэрэнгүй хуудас\nУншихад тохиромжтой харагдац",
                'UI/UX, Wireframe, Загвар'
            ]);
        }
    } catch (PDOException $sqlite_error) {
        die("Өгөгдлийн сантай холбогдоход алдаа гарлаа: " . $e->getMessage() . " / " . $sqlite_error->getMessage());
    }
}
