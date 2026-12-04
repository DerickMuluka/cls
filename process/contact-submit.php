<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('contact.php'));
if (!verify_csrf()) redirect(base_url('contact.php?status=invalid'));
$fn = post_string('full_name'); $em = post_string('email');
$sj = post_string('subject');   $ms = post_string('message');
if ($fn===''||mb_strlen($fn)>120||!filter_var($em, FILTER_VALIDATE_EMAIL)||mb_strlen($em)>190
    ||$sj===''||mb_strlen($sj)>160||$ms===''||mb_strlen($ms)>10000) {
    redirect(base_url('contact.php?status=invalid'));
}
try {
    $pdo->prepare('INSERT INTO contact_messages (full_name,email,subject,message) VALUES (:f,:e,:s,:m)')
        ->execute([':f'=>$fn, ':e'=>$em, ':s'=>$sj, ':m'=>$ms]);
    redirect(base_url('contact.php?status=success'));
} catch (PDOException $e) { redirect(base_url('contact.php?status=error')); }