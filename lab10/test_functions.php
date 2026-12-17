<?php
require_once __DIR__ . '/functions.php';

$tests = [];
$pdo = null;

try {
    $pdo = get_db_connection();
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $tests[] = [
        'name' => 'get_db_connection()',
        'args' => 'Байхгүй (Lab 9 db.php-тэй холбогдох)',
        'return_type' => get_class($pdo),
        'returned' => "PDO Object (Driver: {$driver})",
        'passed' => $pdo instanceof PDO
    ];
} catch (Throwable $e) {
    $tests[] = [
        'name' => 'get_db_connection()',
        'args' => 'Байхгүй',
        'return_type' => 'Exception',
        'returned' => $e->getMessage(),
        'passed' => false
    ];
}

$raw = "  <script>alert('XSS');</script>  \"Тест\" & 'Код'  ";
$cleaned = sanitize_input($raw);
$tests[] = [
    'name' => 'sanitize_input($value)',
    'args' => $raw,
    'return_type' => gettype($cleaned),
    'returned' => $cleaned,
    'passed' => is_string($cleaned) && !str_contains($cleaned, '<script>')
];

$created_id = false;
if ($pdo instanceof PDO) {
    $created_id = create_project(
        $pdo,
        'Туршилтын Төсөл',
        'PHP + Test',
        '⚗',
        'Функц шалгах түр төсөл.',
        'Дэлгэрэнгүй тайлбар.',
        "Функц 1\nФункц 2",
        'PHP, PDO'
    );
}
$tests[] = [
    'name' => 'create_project($pdo, ...)',
    'args' => "'Туршилтын Төсөл', 'PHP + Test', '⚗', ...",
    'return_type' => gettype($created_id),
    'returned' => $created_id !== false ? "Шинэ ID = {$created_id}" : 'false',
    'passed' => is_int($created_id) && $created_id > 0
];

$all_projects = $pdo instanceof PDO ? get_all_projects($pdo) : [];
$tests[] = [
    'name' => 'get_all_projects($pdo, $tag)',
    'args' => '$pdo, null',
    'return_type' => gettype($all_projects),
    'returned' => 'Нийт ' . count($all_projects) . ' төсөл олдлоо',
    'passed' => is_array($all_projects) && count($all_projects) > 0
];

$found_project = ($pdo instanceof PDO && is_int($created_id)) ? get_project_by_id($pdo, $created_id) : null;
$tests[] = [
    'name' => 'get_project_by_id($pdo, $id)',
    'args' => '$pdo, ' . ($created_id ?: 0),
    'return_type' => is_array($found_project) ? 'array' : gettype($found_project),
    'returned' => is_array($found_project) ? ($found_project['title'] . ' (' . $found_project['tag'] . ')') : 'null',
    'passed' => is_array($found_project) && $found_project['title'] === 'Туршилтын Төсөл'
];

$updated_ok = ($pdo instanceof PDO && is_int($created_id))
    ? update_project($pdo, $created_id, 'Шинэчилсэн Төсөл', 'PHP + PDO', '✅', 'Шинэчилсэн товч тайлбар.', 'Шинэчилсэн дэлгэрэнгүй.', "Шинэ мөр 1\nШинэ мөр 2", 'PHP, SQL')
    : false;
$updated_row = ($pdo instanceof PDO && is_int($created_id)) ? get_project_by_id($pdo, $created_id) : null;
$tests[] = [
    'name' => 'update_project($pdo, $id, ...)',
    'args' => '$pdo, ' . ($created_id ?: 0) . ", 'Шинэчилсэн Төсөл', ...",
    'return_type' => gettype($updated_ok),
    'returned' => ($updated_ok ? 'true' : 'false') . ($updated_row ? ' -> ' . $updated_row['title'] : ''),
    'passed' => $updated_ok === true && is_array($updated_row) && $updated_row['title'] === 'Шинэчилсэн Төсөл'
];

$parsed_features = parse_project_list("  Онцлог 1 \n\n Онцлог 2 \n Онцлог 3  ", "\n");
$tests[] = [
    'name' => 'parse_project_list($text, $delimiter)',
    'args' => '"  Онцлог 1 \\n\\n Онцлог 2 \\n Онцлог 3  ", "\\n"',
    'return_type' => gettype($parsed_features),
    'returned' => json_encode($parsed_features, JSON_UNESCAPED_UNICODE),
    'passed' => count($parsed_features) === 3 && $parsed_features[0] === 'Онцлог 1'
];

$formatted_date = format_project_date('2026-12-01 20:57:00');
$tests[] = [
    'name' => 'format_project_date($datetime)',
    'args' => "'2026-12-01 20:57:00'",
    'return_type' => gettype($formatted_date),
    'returned' => $formatted_date,
    'passed' => $formatted_date === '2026 оны 12 сарын 01'
];

$tag_stats = $pdo instanceof PDO ? count_projects_by_tag($pdo) : [];
$tests[] = [
    'name' => 'count_projects_by_tag($pdo)',
    'args' => '$pdo',
    'return_type' => gettype($tag_stats),
    'returned' => count($tag_stats) . ' төрлийн ангилал (' . json_encode($tag_stats[0] ?? [], JSON_UNESCAPED_UNICODE) . ')',
    'passed' => is_array($tag_stats) && count($tag_stats) > 0
];

$truncated = truncate_text('Энэ бол урт өгүүлбэрийг товчлох функцийн туршилтын бичвэр юм.', 20);
$tests[] = [
    'name' => 'truncate_text($text, $limit)',
    'args' => "'Энэ бол урт өгүүлбэрийг...', 20",
    'return_type' => gettype($truncated),
    'returned' => $truncated,
    'passed' => is_string($truncated) && str_ends_with($truncated, '...')
];

$deleted_ok = ($pdo instanceof PDO && is_int($created_id)) ? delete_project($pdo, $created_id) : false;
$after_delete = ($pdo instanceof PDO && is_int($created_id)) ? get_project_by_id($pdo, $created_id) : ['exists'];
$tests[] = [
    'name' => 'delete_project($pdo, $id)',
    'args' => '$pdo, ' . ($created_id ?: 0),
    'return_type' => gettype($deleted_ok),
    'returned' => ($deleted_ok ? 'true' : 'false') . ' (Түр төсөл устгагдсан)',
    'passed' => $deleted_ok === true && $after_delete === null
];

$passed_count = count(array_filter($tests, fn($t) => $t['passed']));
$total_count = count($tests);

$interactive_raw = $_POST['sample_text'] ?? '<b onclick="alert(1)">Г. Тэнгисболд</b> & Лаб 10';
$interactive_clean = sanitize_input($interactive_raw);
$interactive_date = $_POST['sample_date'] ?? date('Y-m-d H:i:s');
$interactive_date_out = format_project_date($interactive_date);
$interactive_list = $_POST['sample_list'] ?? "HTML\nCSS\nPHP Functions";
$interactive_list_out = parse_project_list($interactive_list, "\n");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Функц туршилт | Лаб 10</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Lora:wght@400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../lab9/style.css">
<style>
.admin-card { background: var(--paper); border: 1px solid var(--gold); outline: 1px solid var(--line); outline-offset: 4px; box-shadow: var(--shadow); }
.admin-header { background: var(--green); color: #f1e8d0; border-bottom: 2px solid var(--gold); }
.btn-gold { background: var(--gold); color: #fff; border: 1px solid var(--gold); font-family: var(--sans); }
.btn-gold:hover { background: #8e743e; color: #fff; }
.btn-outline-gold { border: 1px solid var(--gold); color: var(--gold); background: transparent; }
.btn-outline-gold:hover { background: var(--gold); color: #fff; }
.table-custom { color: var(--ink); border-color: var(--line); }
.table-custom thead th { background: var(--cream); color: var(--green); border-bottom: 2px solid var(--gold); font-family: var(--serif); font-size: 18px; }
</style>
</head>
<body>

<header class="admin-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="d-flex align-items-center gap-3">
    <a href="index.php" class="brand mb-0 text-decoration-none">G. T.<small>Lab 10 Tests</small></a>
    <span class="d-none d-md-inline" style="color: var(--gold);">| PHP Functions Туршилтын Хуудас</span>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="index.php" class="btn btn-outline-gold btn-sm">❖ Лаб 10 Сайт</a>
    <a href="admin.php" class="btn btn-outline-gold btn-sm">⚙ Лаб 10 Админ</a>
    <a href="../lab9/index.php" class="btn btn-gold btn-sm">↩ Лаб 9 Сайт</a>
  </div>
</header>

<div class="container py-5" style="max-width: 1150px;">

  <div class="admin-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <span class="kicker">Автомат шалгалт (<?= $passed_count ?> / <?= $total_count ?> амжилттай)</span>
        <h2 class="mb-0" style="color: var(--green);"><code>functions.php</code> дахь <?= $total_count ?> функцийн туршилт</h2>
      </div>
      <span class="badge <?= $passed_count === $total_count ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-2">
        <?= $passed_count === $total_count ? 'БҮХ ФУНКЦ АМЖИЛТТАЙ (PASS)' : 'АЛДАА ИЛЭРЛЭЭ' ?>
      </span>
    </div>

    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Функцийн нэр</th>
            <th>Дамжуулсан утга</th>
            <th>Буцах төрөл</th>
            <th>Буцаасан утга (Return Value)</th>
            <th class="text-center">Төлөв</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tests as $idx => $t): ?>
            <tr>
              <td class="fw-bold text-muted"><?= $idx + 1 ?></td>
              <td><code class="fw-bold" style="color: var(--wine);"><?= sanitize_input($t['name']) ?></code></td>
              <td class="small text-muted" style="max-width: 240px; word-break: break-word;"><?= sanitize_input($t['args']) ?></td>
              <td><span class="badge bg-secondary-subtle text-dark border"><?= sanitize_input($t['return_type']) ?></span></td>
              <td class="small font-monospace" style="max-width: 300px; word-break: break-word;"><?= sanitize_input($t['returned']) ?></td>
              <td class="text-center">
                <?php if ($t['passed']): ?>
                  <span class="badge bg-success">PASS</span>
                <?php else: ?>
                  <span class="badge bg-danger">FAIL</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="admin-card p-4">
    <span class="kicker">Гараар турших хэсэг</span>
    <h3 class="mb-3" style="color: var(--green);">Функцүүдийг шууд утга өгч шалгах</h3>
    <form method="POST" action="test_functions.php" class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-bold"><code>sanitize_input()</code> оролт</label>
        <input type="text" name="sample_text" class="form-control" value="<?= sanitize_input($interactive_raw) ?>">
        <div class="mt-2 small text-muted">Буцаасан утга: <code><?= sanitize_input($interactive_clean) ?></code></div>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold"><code>format_project_date()</code> оролт</label>
        <input type="text" name="sample_date" class="form-control" value="<?= sanitize_input($interactive_date) ?>">
        <div class="mt-2 small text-muted">Буцаасан утга: <strong><?= sanitize_input($interactive_date_out) ?></strong></div>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold"><code>parse_project_list()</code> оролт</label>
        <textarea name="sample_list" class="form-control" rows="2"><?= sanitize_input($interactive_list) ?></textarea>
        <div class="mt-2 small text-muted">Буцаасан массив: <code><?= sanitize_input(json_encode($interactive_list_out, JSON_UNESCAPED_UNICODE)) ?></code></div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold fw-bold">Функцүүдийг ажиллуулж утга буцаах</button>
      </div>
    </form>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
