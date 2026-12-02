<?php
require_once __DIR__ . '/db.php';

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /tuts/login.php');
        exit;
    }
}

function require_role(string $role): void {
    require_login();
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        http_response_code(403);
        die('access denied');
    }
}

function is_admin(): bool {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}


function can_modify_cookie(array $cookie): bool {
    if (!is_logged_in()) {
        return false;
    }

    $user = current_user();
    if (!$user) {
        return false;
    }

    if ($user['role'] === 'admin') {
        return true;
    }

    return isset($cookie['user_id']) && (int)$cookie['user_id'] === (int)$user['id'];
}


function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        die('CSRF token invalid');
    }
}