<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('register.php'));
if (!verify_csrf()) redirect(base_url('register.php?status=invalid'));
$name = post_string('full_name'); $email = post_string('email');
$phone = post_string('phone'); $pw = post_string('password'); $cf = post_string('confirm_password');
if ($name===''||mb_strlen($name)>120||!filter_var($email, FILTER_VALIDATE_EMAIL)||mb_strlen($email)>190
    ||$phone===''||mb_strlen($phone)>40||strlen($pw)<8||$pw!==$cf) {
    redirect(base_url('register.php?status=invalid'));
}
try {
    $ck = $pdo->prepare('SELECT id FROM users WHERE email=:e'); $ck->execute([':e'=>$email]);
    if ($ck->fetch()) redirect(base_url('register.php?status=exists'));
    $hash = password_hash($pw, PASSWORD_DEFAULT);
    $num = generate_unique_number($pdo, 'student');
    $pdo->prepare("INSERT INTO users (unique_number, full_name, email, phone, password_hash, role, status) VALUES (:n,:f,:e,:p,:h,'student','pending')")
        ->execute([':n'=>$num, ':f'=>$name, ':e'=>$email, ':p'=>$phone, ':h'=>$hash]);
    log_activity((int)$pdo->lastInsertId(), 'register', $email);
    redirect(base_url('login.php?status=registered'));
} catch (PDOException $e) {
    error_log('Reg err: ' . $e->getMessage());
    redirect(base_url('register.php?status=error'));
}