<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$heads = $pdo->query("SELECT id, full_name FROM users WHERE role IN ('lecturer','principal') AND status='active' ORDER BY full_name")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $n = post_string('name'); $c = post_string('code'); $d = post_string('description'); $h = post_int('head_id') ?: null;
        if ($n===''||$c==='') $error = 'Name and code required.';
        else {
            try {
                $pdo->prepare("INSERT INTO departments (name, code, description, head_id) VALUES (:n,:c,:d,:h)")
                    ->execute([':n'=>$n, ':c'=>$c, ':d'=>$d, ':h'=>$h]);
                redirect_status(base_url('admin/departments.php'), 'created');
            } catch (PDOException $e) { $error = 'Name or code already exists.'; }
        }
    }
}
$pageTitle = 'Create Department';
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
  <div class="dash-header"><h1>Create Department</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" required maxlength="120"></div>
      <div class="form-group"><label>Code</label><input name="code" required maxlength="20"></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
    <div class="form-group"><label>Head</label><select name="head_id"><option value="">None</option>
      <?php foreach ($heads as $h): ?><option value="<?= (int)$h['id'] ?>"><?= e($h['full_name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-actions"><button class="btn btn-primary">Create</button><a class="btn btn-outline" href="<?= e(base_url('admin/departments.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>