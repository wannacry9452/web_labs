<?php
function get_db_connection(): PDO
{
    static $cached_pdo = null;
    if ($cached_pdo !== null) {
        return $cached_pdo;
    }

    require __DIR__ . '/../lab9/db.php';
    $cached_pdo = $pdo;
    return $cached_pdo;
}

function sanitize_input(string $value): string
{
    $value = trim($value);
    $value = stripslashes($value);
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function get_all_projects(PDO $pdo, ?string $tag = null): array
{
    if ($tag !== null && trim($tag) !== '') {
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE tag = ? ORDER BY id DESC");
        $stmt->execute([trim($tag)]);
        return $stmt->fetchAll();
    }

    $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
    return $stmt->fetchAll();
}

function get_project_by_id(PDO $pdo, int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();

    return $item ? $item : null;
}

function create_project(
    PDO $pdo,
    string $title,
    string $tag,
    string $icon,
    string $summary,
    string $details = '',
    string $features = '',
    string $chips = ''
): int|false {
    $title = trim($title);
    $tag = trim($tag);
    $icon = trim($icon) !== '' ? trim($icon) : '❖';
    $summary = trim($summary);
    $details = trim($details) !== '' ? trim($details) : $summary;
    $features = trim($features);
    $chips = trim($chips);

    if ($title === '' || $tag === '' || $summary === '') {
        return false;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO projects (title, tag, icon, summary, details, features, chips) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $ok = $stmt->execute([$title, $tag, $icon, $summary, $details, $features, $chips]);

    if (!$ok) {
        return false;
    }

    return (int)$pdo->lastInsertId();
}

function update_project(
    PDO $pdo,
    int $id,
    string $title,
    string $tag,
    string $icon,
    string $summary,
    string $details = '',
    string $features = '',
    string $chips = ''
): bool {
    if ($id <= 0) {
        return false;
    }

    $title = trim($title);
    $tag = trim($tag);
    $icon = trim($icon) !== '' ? trim($icon) : '❖';
    $summary = trim($summary);
    $details = trim($details) !== '' ? trim($details) : $summary;
    $features = trim($features);
    $chips = trim($chips);

    if ($title === '' || $tag === '' || $summary === '') {
        return false;
    }

    $stmt = $pdo->prepare(
        "UPDATE projects SET title = ?, tag = ?, icon = ?, summary = ?, details = ?, features = ?, chips = ? WHERE id = ?"
    );
    return $stmt->execute([$title, $tag, $icon, $summary, $details, $features, $chips, $id]);
}

function delete_project(PDO $pdo, int $id): bool
{
    if ($id <= 0) {
        return false;
    }

    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

function parse_project_list(?string $text, string $delimiter = "\n"): array
{
    if ($text === null || trim($text) === '') {
        return [];
    }

    $parts = explode($delimiter, $text);
    $result = [];
    foreach ($parts as $part) {
        $cleaned = trim($part);
        if ($cleaned !== '') {
            $result[] = $cleaned;
        }
    }

    return $result;
}

function format_project_date(?string $datetime): string
{
    if ($datetime === null || trim($datetime) === '') {
        return 'Огноо байхгүй';
    }

    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }

    return date('Y', $timestamp) . ' оны ' . date('m', $timestamp) . ' сарын ' . date('d', $timestamp);
}

function count_projects_by_tag(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT tag, COUNT(*) AS total FROM projects GROUP BY tag ORDER BY total DESC, tag ASC");
    return $stmt->fetchAll();
}

function truncate_text(string $text, int $limit = 65): string
{
    $text = trim($text);
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($text, 'UTF-8') > $limit ? mb_substr($text, 0, $limit, 'UTF-8') . '...' : $text;
    }

    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($chars) || count($chars) <= $limit) {
        return $text;
    }

    return implode('', array_slice($chars, 0, $limit)) . '...';
}
