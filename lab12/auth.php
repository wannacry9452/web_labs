<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function require_auth(): void {
    if (!is_logged_in()) {
        $current_url = urlencode($_SERVER['REQUEST_URI'] ?? 'dashboard.php');
        header("Location: login.php?error=unauthorized&redirect={$current_url}");
        exit;
    }
}

function get_current_theme(): string {

    if (isset($_COOKIE['user_theme'])) {
        return $_COOKIE['user_theme'] === 'dark' ? 'dark' : 'light';
    }
    if (isset($_SESSION['user_theme'])) {
        return $_SESSION['user_theme'] === 'dark' ? 'dark' : 'light';
    }
    return 'light';
}
