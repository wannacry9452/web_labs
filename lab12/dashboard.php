<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_auth();

$post_action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['theme_action'])) {
        $selected_theme = $_POST['theme_action'] === 'dark' ? 'dark' : 'light';

        setcookie('user_theme', $selected_theme, time() + (30 * 24 * 60 * 60), "/");
        $_SESSION['user_theme'] = $selected_theme;
        header('Location: dashboard.php?msg=theme_updated');
        exit;
    }
}

$active_tab = $_GET['tab'] ?? 'overview';
$notice = $_GET['msg'] ?? '';

$search_query = trim($_REQUEST['search'] ?? '');

$current_theme = get_current_theme();
?>
<!DOCTYPE html>
<html lang="mn" data-bs-theme="<?= $current_theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хэрэглэгчийн Самбар | Лаб 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-body-tertiary">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fa-solid fa-shield-halved me-2 text-info"></i>Лаб 12 Хяналтын Самбар
            </a>

            <div class="d-flex align-items-center gap-3">

                <div class="text-light text-end d-none d-sm-block">
                    <div class="fw-bold small"><?= htmlspecialchars($_SESSION['fullname']) ?></div>
                    <span class="badge bg-primary text-white" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-user-tag me-1"></i><?= htmlspecialchars($_SESSION['role']) ?>
                    </span>
                </div>

                <a href="profile.php" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-id-card me-1"></i> Профайл
                </a>

                <a href="logout.php" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Та системээс гарахдаа итгэлтэй байна уу?');">
                    <i class="fa-solid fa-power-off me-1"></i> Гарах (Logout)
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <?php if ($notice === 'theme_updated'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-palette me-2"></i>Загварын тохиргоо (Theme) <code>$_COOKIE</code> болон <code>$_SESSION</code>-д амжилттай хадгалагдлаа!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-1">
                            Сайн байна уу, <?= htmlspecialchars($_SESSION['fullname']) ?>! 👋
                        </h3>
                        <p class="text-muted mb-2">
                            Та системд <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> нэрээр амжилттай нэвтэрсэн байна.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small">
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-fingerprint me-1 text-primary"></i>Session ID: <?= substr(session_id(), 0, 10) ?>...
                            </span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-regular fa-clock me-1 text-success"></i>Нэвтэрсэн цаг: <?= htmlspecialchars($_SESSION['login_time'] ?? '-') ?>
                            </span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-cookie-bite me-1 text-warning"></i>Сануулсан Cookie: <?= htmlspecialchars($_COOKIE['remember_username'] ?? 'Байхгүй') ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">

                        <form method="POST" action="dashboard.php" class="d-inline-flex gap-2">
                            <input type="hidden" name="theme_action" value="<?= $current_theme === 'dark' ? 'light' : 'dark' ?>">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="fa-solid <?= $current_theme === 'dark' ? 'fa-sun text-warning' : 'fa-moon text-dark' ?> me-1"></i>
                                <?= $current_theme === 'dark' ? 'Цайвар загварт шилжих' : 'Бараан загварт шилжих' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fa-solid fa-microchip me-2"></i>Супер Глобал Хувьсагчдын Шалгалт (Superglobals Inspector)
                </h5>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Лабораторийн шаардлагын дагуу <code>$_POST</code>, <code>$_GET</code>, <code>$_REQUEST</code>, <code>$_COOKIE</code>, <code>$_SESSION</code> таван хувьсагчийн утгуудыг бодитоор харуулж байна:
                </p>

                <form method="GET" action="dashboard.php" class="row g-2 mb-4">
                    <input type="hidden" name="tab" value="<?= htmlspecialchars($active_tab) ?>">
                    <div class="col-auto">
                        <label class="col-form-label small fw-bold">$_REQUEST / $_GET турших:</label>
                    </div>
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Ямар нэг үг бичнэ үү..." value="<?= htmlspecialchars($search_query) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Хайх
                        </button>
                    </div>
                </form>

                <div class="row g-3">

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100 bg-body">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="fa-solid fa-server me-1"></i> 1. $_SESSION
                            </h6>
                            <p class="text-muted small mb-2">Сервер талд хадгалагдсан хэрэглэгчийн аюулгүй мэдээлэл</p>
                            <pre class="bg-body-secondary p-2 rounded small" style="max-height: 160px; overflow-y: auto;"><code><?= htmlspecialchars(print_r($_SESSION, true)) ?></code></pre>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100 bg-body">
                            <h6 class="fw-bold text-warning mb-2">
                                <i class="fa-solid fa-cookie me-1"></i> 2. $_COOKIE
                            </h6>
                            <p class="text-muted small mb-2">Хэрэглэгчийн хөтөч дээр хадгалагдсан мэдээлэл</p>
                            <pre class="bg-body-secondary p-2 rounded small" style="max-height: 160px; overflow-y: auto;"><code><?= htmlspecialchars(print_r($_COOKIE, true)) ?></code></pre>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100 bg-body">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="fa-solid fa-link me-1"></i> 3. $_GET
                            </h6>
                            <p class="text-muted small mb-2">URL хаягийн параметрээр дамжиж ирсэн өгөгдөл</p>
                            <pre class="bg-body-secondary p-2 rounded small" style="max-height: 160px; overflow-y: auto;"><code><?= htmlspecialchars(print_r($_GET, true)) ?></code></pre>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6">
                        <div class="border rounded p-3 h-100 bg-body">
                            <h6 class="fw-bold text-danger mb-2">
                                <i class="fa-solid fa-paper-plane me-1"></i> 4. $_POST
                            </h6>
                            <p class="text-muted small mb-2">HTTP POST хүсэлтээр (форм илгээх үед) ирсэн өгөгдөл</p>
                            <pre class="bg-body-secondary p-2 rounded small" style="max-height: 140px; overflow-y: auto;"><code><?= htmlspecialchars(print_r($_POST, true)) ?></code></pre>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6">
                        <div class="border rounded p-3 h-100 bg-body">
                            <h6 class="fw-bold text-info mb-2">
                                <i class="fa-solid fa-inbox me-1"></i> 5. $_REQUEST
                            </h6>
                            <p class="text-muted small mb-2">$_GET, $_POST, $_COOKIE-г нэгтгэн агуулсан хүсэлт</p>
                            <pre class="bg-body-secondary p-2 rounded small" style="max-height: 140px; overflow-y: auto;"><code><?= htmlspecialchars(print_r($_REQUEST, true)) ?></code></pre>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
