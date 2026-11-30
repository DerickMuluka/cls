<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$u = current_user();
if ($u) log_activity((int)$u['id'], 'logout', 'User logged out');
logout_user();
header('Location: ' . base_url('login.php?status=logged_out'));
exit;