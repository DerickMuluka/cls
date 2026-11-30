<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM departments WHERE id=:id'); $stmt->execute([':id'=>$id]); $dept = $stmt->fetch();
if (!$dept) redirect(base_url('admin/departments.php'));
$heads = $pdo->query("SELECT id, full_name FROM users WHERE role IN ('lecturer','principal') AND status='active' ORDER BY full_name")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        try {
            $pdo->prepare("UPDATE departments SET name=:n, code=:c, description=:d, head_id=:h, is_active=:a WHERE id=:id")
                ->execute([':n'=>post_string('name'), ':c'=>post_string('code'), ':d'=>post_string('description'), ':h'=>post_int('head_id') ?: null, ':a'=>isset($_POST['is_active'])?1:0, ':id'=>$id]);
            redirect_status(base_url('admin/departments.php'), 'updated');
        } catch (PDOException $e) { $error = 'Update failed.'; }
    }
}
$pageTitle = 'Edit Department';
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
  <div class="dash-header"><h1>Edit Department</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" value="<?= e($dept['name']) ?>" required></div>
      <div class="form-group"><label>Code</label><input name="code" value="<?= e($dept['code']) ?>" required></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?= e($dept['description']) ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Head</label><select name="head_id"><option value="">None</option>
        <?php foreach ($heads as $h): ?><option value="<?= (int)$h['id'] ?>" <?= (int)$dept['head_id']===(int)$h['id']?'selected':'' ?>><?= e($h['full_name']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_active" <?= $dept['is_active']?'checked':'' ?>> Active</label></div>
    </div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('admin/departments.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>