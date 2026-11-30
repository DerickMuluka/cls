<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$courses = $pdo->query("SELECT id, title, course_code FROM courses WHERE is_active=1 ORDER BY title")->fetchAll();
$lecturers = $pdo->query("SELECT id, full_name FROM users WHERE role='lecturer' AND status='active'")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $c = post_int('course_id'); $uc = post_string('unit_code'); $ut = post_string('unit_title');
        $d = post_string('description'); $ch = post_int('credit_hours', 3); $le = post_int('lecturer_id') ?: null;
        if ($c<=0||$uc===''||$ut==='') $error = 'Fill required fields.';
        else {
            try {
                $pdo->prepare("INSERT INTO course_units (course_id, unit_code, unit_title, description, credit_hours, lecturer_id) VALUES (:c,:uc,:ut,:d,:ch,:le)")
                    ->execute([':c'=>$c, ':uc'=>$uc, ':ut'=>$ut, ':d'=>$d, ':ch'=>$ch, ':le'=>$le]);
                redirect_status(base_url('admin/units.php'), 'created');
            } catch (PDOException $e) { $error = 'Unit code exists.'; }
        }
    }
}
$pageTitle = 'Create Unit';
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
  <div class="dash-header"><h1>Create Unit</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Course</label><select name="course_id" required>
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['title']) ?> (<?= e($c['course_code']) ?>)</option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Lecturer</label><select name="lecturer_id"><option value="">Unassigned</option>
        <?php foreach ($lecturers as $l): ?><option value="<?= (int)$l['id'] ?>"><?= e($l['full_name']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Unit Code</label><input name="unit_code" required maxlength="30"></div>
      <div class="form-group"><label>Unit Title</label><input name="unit_title" required maxlength="150"></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
    <div class="form-group"><label>Credit Hours</label><input type="number" name="credit_hours" value="3" min="1"></div>
    <div class="form-actions"><button class="btn btn-primary">Create</button><a class="btn btn-outline" href="<?= e(base_url('admin/units.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>