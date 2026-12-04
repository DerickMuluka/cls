<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid request.';
    else {
        $name = post_string('full_name'); $email = post_string('email');
        $phone = post_string('phone'); $role = post_string('role');
        $status = post_string('status'); $pw = post_string('password');
        if ($name===''||!filter_var($email, FILTER_VALIDATE_EMAIL)
            ||!in_array($role, ['student','lecturer','principal','admin'], true)
            ||!in_array($status, ['pending','active','suspended'], true)
            ||strlen($pw)<8) $error = 'Please fill all fields. Password must be 8+ chars.';
        else {
            try {
                $num = generate_unique_number($pdo, $role);
                $pdo->prepare("INSERT INTO users (unique_number, full_name, email, phone, password_hash, role, status, must_change_password) VALUES (:n,:f,:e,:p,:h,:r,:s,1)")
                    ->execute([':n'=>$num, ':f'=>$name, ':e'=>$email, ':p'=>$phone, ':h'=>password_hash($pw, PASSWORD_DEFAULT), ':r'=>$role, ':s'=>$status]);
                log_activity(current_user()['id'], 'user_create', "Created $role: $email ($num)");
                redirect_status(base_url('admin/users.php'), 'created');
            } catch (PDOException $e) {
                $error = str_contains($e->getMessage(), 'Duplicate') ? 'Email already exists.' : 'DB error.';
            }
        }
    }
}
$pageTitle = 'Create User';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-admin.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Create User</h1><p>A unique number is generated automatically.</p></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Full name</label><input type="text" name="full_name" required maxlength="120"></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required maxlength="190"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Phone</label><input type="tel" name="phone" maxlength="40"></div>
      <div class="form-group"><label>Role</label><select name="role" required>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
        <option value="principal">Principal</option>
        <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
          <option value="admin">Administrator</option>
        <?php endif; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Initial password</label><input type="text" name="password" value="ChangeMe123" minlength="8" required></div>
      <div class="form-group"><label>Status</label><select name="status" required>
        <option value="active">Active</option><option value="pending">Pending</option>
      </select></div>
    </div>
    <p class="hint">Unique number is generated automatically. User will be forced to change password on first login.</p>
    <div class="form-actions"><button class="btn btn-primary">Create</button><a class="btn btn-outline" href="<?= e(base_url('admin/users.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>