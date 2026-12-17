<?php
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
$projects = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Админ удирдлага | Г. Тэнгисболд Портфолио</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Lora:wght@400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
.admin-card { background: var(--paper); border: 1px solid var(--gold); outline: 1px solid var(--line); outline-offset: 4px; box-shadow: var(--shadow); }
.admin-header { background: var(--green); color: #f1e8d0; border-bottom: 2px solid var(--gold); }
.btn-gold { background: var(--gold); color: #fff; border: 1px solid var(--gold); font-family: var(--sans); }
.btn-gold:hover { background: #8e743e; color: #fff; }
.btn-outline-gold { border: 1px solid var(--gold); color: var(--gold); background: transparent; }
.btn-outline-gold:hover { background: var(--gold); color: #fff; }
.btn-wine { background: var(--wine); color: #fff; border: none; }
.btn-wine:hover { background: #50151f; color: #fff; }
.table-custom { color: var(--ink); border-color: var(--line); }
.table-custom thead th { background: var(--cream); color: var(--green); border-bottom: 2px solid var(--gold); font-family: var(--serif); font-size: 18px; }
.tag-badge { border: 1px solid var(--line); padding: 2px 8px; font-size: 11px; text-transform: uppercase; color: var(--wine); background: var(--cream); }
</style>
</head>
<body>

<header class="admin-header py-3 px-4 d-flex justify-content-between align-items-center">
  <div class="d-flex align-items-center gap-3">
    <a href="index.php" class="brand mb-0 text-decoration-none">G. T.<small>Admin</small></a>
    <span class="d-none d-md-inline" style="color: var(--gold);">| Портфолио төслийн удирдлага</span>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php" class="btn btn-outline-gold btn-sm">❖ Вэб сайт үзэх</a>
    <a href="create.php" class="btn btn-gold btn-sm fw-bold">+ Шинэ төсөл нэмэх</a>
  </div>
</header>

<div class="container py-5" style="max-width: 1100px;">

  <?php if ($msg === 'created'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      Төсөл амжилттай нэмэгдлээ!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php elseif ($msg === 'updated'): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      Төслийн мэдээлэл амжилттай засагдлаа!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php elseif ($msg === 'deleted'): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      Төслийг амжилттай устгалаа!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="admin-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
      <div>
        <span class="kicker">Удирдлагын хэсэг</span>
        <h2 class="mb-0" style="color: var(--green);">Бүртгэлтэй төслүүд</h2>
      </div>
      <a href="create.php" class="btn btn-gold">+ Шинэ төсөл нэмэх</a>
    </div>

    <div class="table-responsive">
      <table class="table table-custom align-middle">
        <thead>
          <tr>
            <th style="width: 50px;">ID</th>
            <th style="width: 60px;">Тэмдэг</th>
            <th>Төслийн нэр</th>
            <th>Tag / Ангилал</th>
            <th>Товч тайлбар</th>
            <th>Чипс</th>
            <th style="width: 160px;" class="text-center">Үйлдэл</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">
                Одоогоор ямар нэг төсөл бүртгэгдээгүй байна.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($projects as $p): ?>
              <tr>
                <td class="fw-bold text-muted"><?= $p['id'] ?></td>
                <td style="font-size: 24px; text-align: center;"><?= htmlspecialchars($p['icon']) ?></td>
                <td class="fw-bold" style="font-family: var(--serif); font-size: 19px; color: var(--green);">
                  <?= htmlspecialchars($p['title']) ?>
                </td>
                <td><span class="tag-badge"><?= htmlspecialchars($p['tag']) ?></span></td>
                <td class="small" style="max-width: 260px; color: var(--soft);">
                  <?= htmlspecialchars(mb_substr($p['summary'], 0, 70)) . (mb_strlen($p['summary']) > 70 ? '...' : '') ?>
                </td>
                <td class="small"><?= htmlspecialchars($p['chips'] ?? '') ?></td>
                <td class="text-center">
                  <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-outline-secondary btn-sm me-1">Засах</a>
                  <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-wine btn-sm" onclick="return confirm('Та энэ төслийг устгахдаа итгэлтэй байна уу?');">Устгах</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
