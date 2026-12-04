<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('login.php'));
if (!verify_csrf()) redirect(base_url('login.php?status=invalid'));
$email = post_string('email'); $password = post_string('password');
if ($email===''||$password===''||!filter_var($email, FILTER_VALIDATE_EMAIL)) redirect(base_url('login.php?status=required'));
try {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=:e LIMIT 1');
    $stmt->execute([':e'=>$email]); $user = $stmt->fetch();
    $ok = $user && password_verify($password, $user['password_hash']);
    if (!$ok) { log_activity($user['id'] ?? null, 'login_failed', $email); redirect(base_url('login.php?status=invalid')); }
    if ($user['status']==='pending')   redirect(base_url('login.php?status=pending'));
    if ($user['status']==='suspended') redirect(base_url('login.php?status=suspended'));
    if ($user['status']==='rejected')  redirect(base_url('login.php?status=rejected'));
    $pdo->prepare('UPDATE users SET last_login=NOW() WHERE id=:id')->execute([':id'=>$user['id']]);
    login_user($user);
    log_activity((int)$user['id'], 'login', 'Login success');
    redirect(role_home($user['role']));
} catch (PDOException $e) {
    error_log('Login err: ' . $e->getMessage());
    redirect(base_url('login.php?status=invalid'));
}