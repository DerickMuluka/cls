<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM users WHERE id=:id'); $stmt->execute([':id'=>$id]); $u = $stmt->fetch();
if (!$u) redirect(base_url('admin/users.php'));

$action = isset($_GET['action']) ? (string)$_GET['action'] : '';
if ($action === 'approve')  { $pdo->prepare("UPDATE users SET status='active' WHERE id=:id")->execute([':id'=>$id]);    redirect_status(base_url('admin/users.php'), 'approved'); }
if ($action === 'reject')   { $pdo->prepare("UPDATE users SET status='rejected' WHERE id=:id")->execute([':id'=>$id]);  redirect_status(base_url('admin/users.php'), 'updated'); }
if ($action === 'suspend')  { $pdo->prepare("UPDATE users SET status='suspended' WHERE id=:id")->execute([':id'=>$id]); redirect_status(base_url('admin/users.php'), 'suspended'); }
if ($action === 'activate') { $pdo->prepare("UPDATE users SET status='active' WHERE id=:id")->execute([':id'=>$id]);    redirect_status(base_url('admin/users.php'), 'approved'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $name = post_string('full_name'); $email = post_string('email');
        $phone = post_string('phone'); $role = post_string('role');
        $status = post_string('status'); $newpw = post_string('new_password');
        // Prevent non-admins from editing admins
        if ($u['role'] === 'admin' && ($_SESSION['user']['role'] ?? '') !== 'admin') {
            $error = 'Only an administrator can edit another administrator.';
        } elseif ($role === 'admin' && ($_SESSION['user']['role'] ?? '') !== 'admin') {
            $error = 'Only an administrator can assign the admin role.';
        } else {
            try {
                $sql = "UPDATE users SET full_name=:f, email=:e, phone=:p, role=:r, status=:s";
                $params = [':f'=>$name, ':e'=>$email, ':p'=>$phone, ':r'=>$role, ':s'=>$status, ':id'=>$id];
                if ($newpw !== '') {
                    if (strlen($newpw) < 8) $error = 'Password too short.';
                    else { $sql .= ", password_hash=:h, must_change_password=1"; $params[':h'] = password_hash($newpw, PASSWORD_DEFAULT); }
                }
                if (!$error) {
                    $sql .= " WHERE id=:id";
                    $pdo->prepare($sql)->execute($params);
                    log_activity(current_user()['id'], 'user_update', $email);
                    redirect_status(base_url('admin/users.php'), 'updated');
                }
            } catch (PDOException $e) { $error = 'DB error.'; }
        }
    }
}
$pageTitle = 'Edit User';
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
  <div class="dash-header"><h1>Edit User</h1><p><?= e($u['unique_number']) ?> &middot; <?= e($u['full_name']) ?></p></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <div class="panel">
    <h2>Quick Actions</h2>
    <div class="form-actions">
      <?php if ($u['status']!=='active'): ?><a class="btn btn-primary" href="?id=<?= $id ?>&action=approve">Approve / Activate</a><?php endif; ?>
      <?php if ($u['status']!=='suspended'): ?><a class="btn btn-outline" href="?id=<?= $id ?>&action=suspend">Suspend</a><?php endif; ?>
      <?php if ($u['status']!=='rejected'): ?><a class="btn btn-danger" href="?id=<?= $id ?>&action=reject">Reject</a><?php endif; ?>
    </div>
  </div>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Full name</label><input type="text" name="full_name" value="<?= e($u['full_name']) ?>" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($u['email']) ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?= e($u['phone']) ?>"></div>
      <div class="form-group"><label>Role</label><select name="role">
        <?php foreach (['student','lecturer','principal','admin'] as $r): ?>
          <option value="<?= $r ?>" <?= $u['role']===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
        <?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Status</label><select name="status">
        <?php foreach (['pending','active','suspended','rejected'] as $s): ?>
          <option value="<?= $s ?>" <?= $u['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>New password (blank to keep)</label><input type="text" name="new_password" placeholder="Optional"></div>
    </div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('admin/users.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>