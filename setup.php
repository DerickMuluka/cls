<?php
require_once __DIR__ . '/includes/config.php';
$pdo->prepare("UPDATE users SET password_hash = :h WHERE email = 'admin@coastlearning.ac.ke'")
    ->execute([':h' => password_hash('Admin@2025', PASSWORD_DEFAULT)]);
echo 'Admin password set. Email: admin@coastlearning.ac.ke | Password: Admin@2025. DELETE THIS FILE.';