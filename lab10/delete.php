<?php
require_once __DIR__ . '/functions.php';

$pdo = get_db_connection();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        if (delete_project($pdo, $id)) {
            header('Location: admin.php?msg=deleted');
            exit;
        }
        header('Location: admin.php?error=Төсөл+олдсонгүй');
        exit;
    } catch (PDOException $e) {
        header('Location: admin.php?error=' . urlencode('Устгахад алдаа гарлаа: ' . $e->getMessage()));
        exit;
    }
}

header('Location: admin.php?error=Хүчингүй+ID');
exit;
