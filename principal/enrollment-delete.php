<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$csrf = isset($_GET['csrf']) ? (string)$_GET['csrf'] : '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
    redirect(base_url('principal/enrollments.php'));
}

$pdo->prepare('DELETE FROM enrollments WHERE id=:id')->execute([':id'=>$id]);
log_activity(current_user()['id'], 'enroll_delete', "Enrollment $id removed by principal");
redirect_status(base_url('principal/enrollments.php'), 'deleted');