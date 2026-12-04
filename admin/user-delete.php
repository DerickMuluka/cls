<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$csrf = isset($_GET['csrf']) ? (string)$_GET['csrf'] : '';
if ($id === current_user()['id'] || !hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
    redirect(base_url('admin/users.php'));
}
$stmt = $pdo->prepare('SELECT email FROM users WHERE id=:id'); $stmt->execute([':id'=>$id]);
if ($row = $stmt->fetch()) {
    $pdo->prepare('DELETE FROM users WHERE id=:id')->execute([':id'=>$id]);
    log_activity(current_user()['id'], 'user_delete', $row['email']);
}
redirect_status(base_url('admin/users.php'), 'deleted');