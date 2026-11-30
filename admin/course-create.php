<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$depts = $pdo->query("SELECT id, name FROM departments WHERE is_active=1 ORDER BY name")->fetchAll();
$lecturers = $pdo->query("SELECT id, full_name FROM users WHERE role='lecturer' AND status='active' ORDER BY full_name")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $cc = post_string('course_code'); $t = post_string('title'); $d = post_string('description');
        $dp = post_int('department_id'); $le = post_int('lecturer_id') ?: null;
        $w = post_int('duration_weeks', 8); $lv = post_string('skill_level');
        $fee = (float)($_POST['fee'] ?? 0); $img = post_string('image_url');
        $out = post_string('learning_outcomes'); $cap = post_int('capacity', 30);
        if ($cc===''||$t===''||$d===''||$dp<=0||!in_array($lv, ['Certificate','Diploma','Advanced'], true)) $error = 'Fill all required fields.';
        else {
            try {
                $pdo->prepare("INSERT INTO courses (course_code,title,description,department_id,lecturer_id,duration_weeks,skill_level,fee,image_url,learning_outcomes,capacity) VALUES (:cc,:t,:d,:dp,:le,:w,:lv,:fee,:img,:out,:cap)")
                    ->execute([':cc'=>$cc, ':t'=>$t, ':d'=>$d, ':dp'=>$dp, ':le'=>$le, ':w'=>$w, ':lv'=>$lv, ':fee'=>$fee, ':img'=>$img, ':out'=>$out, ':cap'=>$cap]);
                redirect_status(base_url('admin/courses.php'), 'created');
            } catch (PDOException $e) { $error = 'Course code already exists.'; }
        }
    }
}
$pageTitle = 'Create Course';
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
  <div class="dash-header"><h1>Create Course</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row">
      <div class="form-group"><label>Course Code</label><input name="course_code" required maxlength="20"></div>
      <div class="form-group"><label>Title</label><input name="title" required maxlength="150"></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="4" required></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Department</label><select name="department_id" required>
        <?php foreach ($depts as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Lecturer</label><select name="lecturer_id"><option value="">Unassigned</option>
        <?php foreach ($lecturers as $l): ?><option value="<?= (int)$l['id'] ?>"><?= e($l['full_name']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Duration (weeks)</label><input type="number" name="duration_weeks" value="8" min="1" required></div>
      <div class="form-group"><label>Level</label><select name="skill_level">
        <option>Certificate</option><option>Diploma</option><option>Advanced</option>
      </select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Fee (KES)</label><input type="number" name="fee" value="0" step="0.01"></div>
      <div class="form-group"><label>Capacity</label><input type="number" name="capacity" value="30" min="1"></div>
    </div>
    <div class="form-group"><label>Image URL</label><input type="url" name="image_url"></div>
    <div class="form-group"><label>Learning outcomes (semicolon-separated)</label><textarea name="learning_outcomes" rows="3"></textarea></div>
    <div class="form-actions"><button class="btn btn-primary">Create</button><a class="btn btn-outline" href="<?= e(base_url('admin/courses.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>