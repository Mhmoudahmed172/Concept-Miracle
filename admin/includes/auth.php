<?php
/**
 * Admin Auth Helper – Concept Miracle CMS
 */
require_once __DIR__ . '/../../includes/config.php';

session_name('cm_admin');
session_start();

function isLoggedIn(): bool {
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . adminUrl('login.php'));
        exit;
    }
}

function adminLogin(string $username, string $password): bool {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, username, password, full_name, role FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->execute([trim($username)]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id']        = $user['id'];
            $_SESSION['admin_username']  = $user['username'];
            $_SESSION['admin_fullname']  = $user['full_name'];
            $_SESSION['admin_role']      = $user['role'];
            session_regenerate_id(true);
            return true;
        }
    } catch (Exception $e) { }
    return false;
}

function adminLogout(): void {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . adminUrl('login.php'));
    exit;
}

function getSetting(string $key, string $default = ''): string {
    try {
        $db   = getDB();
        $stmt = $db->prepare("SELECT value FROM settings WHERE key_name = ? LIMIT 1");
        $stmt->execute([$key]);
        $val  = $stmt->fetchColumn();
        return $val !== false ? $val : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function setSetting(string $key, string $value): bool {
    try {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO settings (key_name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (Exception $e) {
        return false;
    }
}

function adminUrl(string $page = ''): string {
    return SITE_URL . '/admin/' . ltrim($page, '/');
}

function csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function getCurrentUser(): array {
    return [
        'id'       => $_SESSION['admin_id']       ?? 0,
        'username' => $_SESSION['admin_username']  ?? '',
        'fullname' => $_SESSION['admin_fullname']  ?? '',
        'role'     => $_SESSION['admin_role']      ?? '',
    ];
}
