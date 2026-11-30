<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id=:id'); $stmt->execute([':id'=>$id]); $c = $stmt->fetch();
if (!$c) redirect(base_url('admin/courses.php'));
$depts = $pdo->query("SELECT id, name FROM departments WHERE is_active=1")->fetchAll();
$lecturers = $pdo->query("SELECT id, full_name FROM users WHERE role='lecturer' AND status='active'")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        try {
            $pdo->prepare("UPDATE courses SET course_code=:cc, title=:t, description=:d, department_id=:dp, lecturer_id=:le, duration_weeks=:w, skill_level=:lv, fee=:fee, image_url=:img, learning_outcomes=:out, capacity=:cap, is_active=:a WHERE id=:id")
                ->execute([':cc'=>post_string('course_code'), ':t'=>post_string('title'), ':d'=>post_string('description'), ':dp'=>post_int('department_id'), ':le'=>post_int('lecturer_id') ?: null, ':w'=>post_int('duration_weeks',8), ':lv'=>post_string('skill_level'), ':fee'=>(float)($_POST['fee'] ?? 0), ':img'=>post_string('image_url'), ':out'=>post_string('learning_outcomes'), ':cap'=>post_int('capacity',30), ':a'=>isset($_POST['is_active'])?1:0, ':id'=>$id]);
            redirect_status(base_url('admin/courses.php'), 'updated');
        } catch (PDOException $e) { $error = 'Update failed.'; }
    }
}
$pageTitle = 'Edit Course';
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
  <div class="dash-header"><h1>Edit Course</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Code</label><input name="course_code" value="<?= e($c['course_code']) ?>" required></div>
      <div class="form-group"><label>Title</label><input name="title" value="<?= e($c['title']) ?>" required></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="4" required><?= e($c['description']) ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Department</label><select name="department_id">
        <?php foreach ($depts as $d): ?><option value="<?= (int)$d['id'] ?>" <?= (int)$c['department_id']===(int)$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Lecturer</label><select name="lecturer_id"><option value="">Unassigned</option>
        <?php foreach ($lecturers as $l): ?><option value="<?= (int)$l['id'] ?>" <?= (int)$c['lecturer_id']===(int)$l['id']?'selected':'' ?>><?= e($l['full_name']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Duration</label><input type="number" name="duration_weeks" value="<?= (int)$c['duration_weeks'] ?>"></div>
      <div class="form-group"><label>Level</label><select name="skill_level">
        <?php foreach (['Certificate','Diploma','Advanced'] as $lv): ?><option <?= $c['skill_level']===$lv?'selected':'' ?>><?= $lv ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Fee</label><input type="number" name="fee" value="<?= e((string)$c['fee']) ?>" step="0.01"></div>
      <div class="form-group"><label>Capacity</label><input type="number" name="capacity" value="<?= (int)$c['capacity'] ?>"></div>
    </div>
    <div class="form-group"><label>Image URL</label><input type="url" name="image_url" value="<?= e($c['image_url']) ?>"></div>
    <div class="form-group"><label>Learning Outcomes</label><textarea name="learning_outcomes" rows="3"><?= e($c['learning_outcomes']) ?></textarea></div>
    <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_active" <?= $c['is_active']?'checked':'' ?>> Active</label></div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('admin/courses.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>