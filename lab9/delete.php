<?php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: admin.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        header('Location: admin.php?error=' . urlencode('Устгахад алдаа гарлаа: ' . $e->getMessage()));
        exit;
    }
} else {
    header('Location: admin.php?error=Хүчингүй+ID');
    exit;
}
