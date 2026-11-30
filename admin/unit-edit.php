<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM course_units WHERE id=:id'); $stmt->execute([':id'=>$id]); $u = $stmt->fetch();
if (!$u) redirect(base_url('admin/units.php'));
$courses = $pdo->query("SELECT id, title, course_code FROM courses ORDER BY title")->fetchAll();
$lecturers = $pdo->query("SELECT id, full_name FROM users WHERE role='lecturer' AND status='active'")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        try {
            $pdo->prepare("UPDATE course_units SET course_id=:c, unit_code=:uc, unit_title=:ut, description=:d, credit_hours=:ch, lecturer_id=:le, is_active=:a WHERE id=:id")
                ->execute([':c'=>post_int('course_id'), ':uc'=>post_string('unit_code'), ':ut'=>post_string('unit_title'), ':d'=>post_string('description'), ':ch'=>post_int('credit_hours',3), ':le'=>post_int('lecturer_id') ?: null, ':a'=>isset($_POST['is_active'])?1:0, ':id'=>$id]);
            redirect_status(base_url('admin/units.php'), 'updated');
        } catch (PDOException $e) { $error = 'Save failed.'; }
    }
}
$pageTitle = 'Edit Unit';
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
  <div class="dash-header"><h1>Edit Unit</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Course</label><select name="course_id">
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$u['course_id']===(int)$c['id']?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Lecturer</label><select name="lecturer_id"><option value="">Unassigned</option>
        <?php foreach ($lecturers as $l): ?><option value="<?= (int)$l['id'] ?>" <?= (int)$u['lecturer_id']===(int)$l['id']?'selected':'' ?>><?= e($l['full_name']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Unit Code</label><input name="unit_code" value="<?= e($u['unit_code']) ?>" required></div>
      <div class="form-group"><label>Unit Title</label><input name="unit_title" value="<?= e($u['unit_title']) ?>" required></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?= e($u['description']) ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Credit Hours</label><input type="number" name="credit_hours" value="<?= (int)$u['credit_hours'] ?>"></div>
      <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_active" <?= $u['is_active']?'checked':'' ?>> Active</label></div>
    </div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('admin/units.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>