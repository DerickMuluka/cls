<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? (string)$_GET['action'] : '';
if ($id && in_array($action, ['approve','reject'], true)) {
    $new = $action === 'approve' ? 'approved' : 'rejected';
    $pdo->prepare("UPDATE enrollments SET status=:s, reviewed_by=:rb, reviewed_at=NOW() WHERE id=:id")
        ->execute([':s'=>$new, ':rb'=>current_user()['id'], ':id'=>$id]);
}
redirect_status(base_url('admin/enrollments.php'), $action === 'approve' ? 'approved' : 'updated');