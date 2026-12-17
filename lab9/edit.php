<?php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: admin.php?error=Хүчингүй+ID');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: admin.php?error=Төсөл+олдсонгүй');
    exit;
}

$errors = [];
$title    = $item['title'];
$tag      = $item['tag'];
$icon     = $item['icon'];
$summary  = $item['summary'];
$details  = $item['details'];
$features = $item['features'];
$chips    = $item['chips'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $tag      = trim($_POST['tag'] ?? '');
    $icon     = trim($_POST['icon'] ?? '❖');
    $summary  = trim($_POST['summary'] ?? '');
    $details  = trim($_POST['details'] ?? '');
    $features = trim($_POST['features'] ?? '');
    $chips    = trim($_POST['chips'] ?? '');

    if (empty($title)) {
        $errors[] = 'Төслийн нэрийг оруулна уу.';
    }
    if (empty($tag)) {
        $errors[] = 'Таг / ангиллыг оруулна уу.';
    }
    if (empty($summary)) {
        $errors[] = 'Товч тайлбарыг оруулна уу.';
    }

    if (empty($errors)) {
        try {
            $update = $pdo->prepare("UPDATE projects SET title = ?, tag = ?, icon = ?, summary = ?, details = ?, features = ?, chips = ? WHERE id = ?");
            $update->execute([$title, $tag, $icon, $summary, $details, $features, $chips, $id]);

            header('Location: admin.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Шинэчлэхэд алдаа гарлаа: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Төсөл засах | Г. Тэнгисболд Портфолио</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Lora:wght@400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
.admin-card { background: var(--paper); border: 1px solid var(--gold); outline: 1px solid var(--line); outline-offset: 4px; box-shadow: var(--shadow); }
.btn-gold { background: var(--gold); color: #fff; border: 1px solid var(--gold); font-family: var(--sans); }
.btn-gold:hover { background: #8e743e; color: #fff; }
</style>
</head>
<body>

<div class="container py-5" style="max-width: 750px;">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="admin.php" class="btn btn-outline-secondary btn-sm">← Админ самбар руу буцах</a>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">❖ Вэб сайт үзэх</a>
  </div>

  <div class="admin-card p-4 p-md-5">
    <span class="kicker">Мэдээлэл засах</span>
    <h2 class="mb-4" style="color: var(--green);">Төсөл шинэчлэх (#<?= $id ?>)</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= $id ?>">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-bold">Төслийн нэр <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-bold">Эможи / Тэмдэг</label>
          <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($icon) ?>">
        </div>

        <div class="col-12">
          <label class="form-label fw-bold">Таг / Ангилал <span class="text-danger">*</span></label>
          <input type="text" name="tag" class="form-control" value="<?= htmlspecialchars($tag) ?>" required>
        </div>

        <div class="col-12">
          <label class="form-label fw-bold">Товч тайлбар <span class="text-danger">*</span></label>
          <textarea name="summary" class="form-control" rows="2" required><?= htmlspecialchars($summary) ?></textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-bold">Модал дээр гарах дэлгэрэнгүй тайлбар</label>
          <textarea name="details" class="form-control" rows="3"><?= htmlspecialchars($details) ?></textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-bold">Гол онцлогууд (Мөр бүрт нэгийг бичнэ үү)</label>
          <textarea name="features" class="form-control" rows="3"><?= htmlspecialchars($features) ?></textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-bold">Чипс / Түлхүүр үгс (Таслалаар зааглана)</label>
          <input type="text" name="chips" class="form-control" value="<?= htmlspecialchars($chips) ?>">
        </div>

        <div class="col-12 d-flex justify-content-between mt-4">
          <a href="admin.php" class="btn btn-secondary">Болих</a>
          <button type="submit" class="btn btn-gold px-4 fw-bold">Шинэчлэх</button>
        </div>
      </div>
    </form>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
