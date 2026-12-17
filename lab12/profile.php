<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_auth();

$user_id = (int)$_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!empty($fullname) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $user_id]);

            $_SESSION['fullname'] = $fullname;
            $_SESSION['email'] = $email;

            $success_msg = 'Таны мэдээлэл болон Session амжилттай шинэчлэгдлээ!';
        } catch (PDOException $e) {
            $error_msg = 'Өгөгдлийн санд шинэчлэхэд алдаа гарлаа: ' . $e->getMessage();
        }
    } else {
        $error_msg = 'Бүх талбарыг бөглөнө үү.';
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$current_user = $stmt->fetch();

$current_theme = get_current_theme();
?>
<!DOCTYPE html>
<html lang="mn" data-bs-theme="<?= $current_theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Миний Профайл | Лаб 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-body-tertiary">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fa-solid fa-arrow-left me-2"></i>Самбар руу буцах
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white small me-2"><i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Гарах</a>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="max-width: 650px;">

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-check-circle me-2"></i><?= htmlspecialchars($success_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-id-badge me-2"></i>Хэрэглэгчийн Профайл (Session дэх өгөгдөл)</h5>
            </div>
            <div class="card-body p-4">

                <div class="alert alert-info small mb-4">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Энэ хуудсанд гарсан өөрчлөлт нь <strong>$_SESSION</strong> болон өгөгдлийн санд нэгэн зэрэг хадгалагдаж, бусад бүх хуудсуудад шууд тусна.
                </div>

                <form method="POST" action="profile.php">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Хэрэглэгчийн нэр (Username - өөрчлөх боломжгүй)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['username']) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Систем дэх эрх (Role)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['role']) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Бүтэн нэр ($_POST / $_SESSION) <span class="text-danger">*</span></label>
                        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($_SESSION['fullname']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Цахим шуудан (Email) <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_SESSION['email']) ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i> Самбар руу буцах
                        </a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="fa-solid fa-save me-1"></i> Мэдээлэл шинэчлэх
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
