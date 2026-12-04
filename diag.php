<?php
require_once __DIR__ . '/includes/auth.php';
echo 'BASE_URL: <strong>' . BASE_URL . '</strong><br>';
echo 'Session user: <pre>' . print_r($_SESSION['user'] ?? 'NOT LOGGED IN', true) . '</pre>';
echo 'Login URL: <a href="' . base_url('login.php') . '">' . base_url('login.php') . '</a><br>';
echo 'Admin URL: <a href="' . base_url('admin/dashboard.php') . '">' . base_url('admin/dashboard.php') . '</a><br>';
echo 'role_home(admin): ' . role_home('admin') . '<br>';