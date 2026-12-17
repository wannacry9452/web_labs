<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error_message = '';
$success_message = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'logged_out') {
        $success_message = 'Та системээс амжилттай гарлаа (Session цуцлагдсан).';
    }
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'unauthorized') {
        $error_message = 'Энэ хуудсанд хандахын тулд эхлээд нэвтэрнэ үү! (Хандалт хязгаарлагдсан)';
    } elseif ($_GET['error'] === 'session_expired') {
        $error_message = 'Таны нэвтрэх хугацаа дууссан тул дахин нэвтэрнэ үү.';
    }
}

$saved_username = $_COOKIE['remember_username'] ?? '';
$remember_checked = !empty($saved_username);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);

    $redirect_to = $_REQUEST['redirect'] ?? 'dashboard.php';
    if (str_contains($redirect_to, '://') || str_starts_with($redirect_to, '//')) {
    $redirect_to = 'dashboard.php';
}

    if (empty($username) || empty($password)) {
        $error_message = 'Хэрэглэгчийн нэр болон нууц үгээ бүрэн оруулна уу.';
    } else {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);
            $_SESSION['user_id']     = $user['id'];
            $_SESSION['username']    = $user['username'];
            $_SESSION['fullname']    = $user['fullname'];
            $_SESSION['email']       = $user['email'];
            $_SESSION['role']        = $user['role'];
            $_SESSION['login_time']  = date('Y-m-d H:i:s');
            $_SESSION['user_ip']     = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            if ($remember) {

                setcookie('remember_username', $user['username'], time() + (30 * 24 * 60 * 60), "/");
            } else {

                setcookie('remember_username', '', time() - 3600, "/");
            }

            setcookie('last_login_cookie', date('Y-m-d H:i:s'), time() + (7 * 24 * 60 * 60), "/");

            header("Location: " . $redirect_to);
            exit;
        } else {
            $error_message = 'Хэрэглэгчийн нэр эсвэл нууц үг буруу байна!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нэвтрэх | Лаб 12 (Cookie & Session)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 440px; border-radius: 16px; border: none; }
    </style>
</head>
<body class="p-3">

    <div class="card login-card shadow-lg p-4 bg-white">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-lock fa-xl"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Системд Нэвтрэх</h4>
            <p class="text-muted small">Лаб 12: Cookie, Session & Login</p>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success small py-2">
                <i class="fa-solid fa-check-circle me-1"></i><?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger small py-2">
                <i class="fa-solid fa-triangle-exclamation me-1"></i><?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? 'dashboard.php') ?>">

            <div class="mb-3">
                <label class="form-label small fw-bold">Хэрэглэгчийн нэр ($_POST)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="form-control"
                           placeholder="admin эсвэл student"
                           value="<?= htmlspecialchars($_POST['username'] ?? $saved_username) ?>" required autofocus>
                </div>
                <?php if ($remember_checked): ?>
                    <small class="text-success"><i class="fa-solid fa-cookie me-1"></i>Cookie-ээс автоматаар уншигдсан нэр.</small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Нууц үг ($_POST)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="mb-3 form-check d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me" <?= $remember_checked ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="remember_me">Нэвтрэх нэр сануулах (Cookie)</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
                <i class="fa-solid fa-right-to-bracket me-1"></i> Нэвтрэх
            </button>
        </form>

        <div class="alert alert-light border small text-muted mb-0">
            <strong class="text-dark d-block mb-1"><i class="fa-solid fa-circle-info text-primary me-1"></i>Тест хийх аккаунтууд:</strong>
            1. Админ: <code>admin</code> / <code>admin123</code><br>
            2. Оюутан: <code>student</code> / <code>student123</code>
        </div>
    </div>

</body>
</html>
