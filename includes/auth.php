<?php
declare(strict_types=1);

if (!defined('BASE_URL')) {
    define('BASE_URL', '/COAST');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_logged_in(): bool  { return isset($_SESSION['user']['id']); }

function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ' . base_url('login.php'));
        exit;
    }
}
function require_role(string $role): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: ' . base_url('login.php?status=forbidden'));
        exit;
    }
}
function require_admin(): void             { require_role('admin'); }
function require_principal(): void         { require_role('principal'); }
function require_lecturer(): void          { require_role('lecturer'); }
function require_student(): void           { require_role('student'); }
function require_staff(): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'] ?? '', ['admin','principal','lecturer'], true)) {
        header('Location: ' . base_url('login.php?status=forbidden'));
        exit;
    }
}
/* Admin OR Principal - for user management pages */
function require_admin_or_principal(): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'] ?? '', ['admin','principal'], true)) {
        header('Location: ' . base_url('login.php?status=forbidden'));
        exit;
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'unique_number' => $user['unique_number'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'status' => $user['status'],
        'must_change_password' => (int)$user['must_change_password'],
    ];
}
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
function base_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path === '' ? '' : '/' . $path);
}
function role_home(string $role): string
{
    return match ($role) {
        'admin'     => base_url('admin/dashboard.php'),
        'principal' => base_url('principal/dashboard.php'),
        'lecturer'  => base_url('lecturer/dashboard.php'),
        'student'   => base_url('student/dashboard.php'),
        default     => base_url('index.php'),
    };
}