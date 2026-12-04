<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$myUnits = $pdo->prepare("SELECT u.id, u.unit_code, u.unit_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.lecturer_id=:u OR c.lecturer_id=:u2");
$myUnits->execute([':u'=>$uid, ':u2'=>$uid]); $units = $myUnits->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $u = post_int('unit_id'); $t = post_string('title'); $ins = post_string('instructions');
        $due = post_string('due_date'); $max = post_int('max_score', 100); $fp = null;
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $dir = upload_dir('assignments'); $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
            $target = $dir . '/' . time() . '_' . $name;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) $fp = 'uploads/assignments/' . basename($target);
        }
        if ($u<=0||$t===''||$ins===''||$due==='') $error = 'Fill all fields.';
        else {
            $pdo->prepare("INSERT INTO assignments (unit_id, title, instructions, attachment_path, due_date, max_score, created_by) VALUES (:u,:t,:i,:p,:d,:m,:by)")
                ->execute([':u'=>$u, ':t'=>$t, ':i'=>$ins, ':p'=>$fp, ':d'=>$due, ':m'=>$max, ':by'=>$uid]);
            redirect_status(base_url('lecturer/assignments.php'), 'created');
        }
    }
}
$pageTitle = 'New Assignment';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-lecturer.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>New Assignment</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Unit</label><select name="unit_id" required>
      <?php foreach ($units as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Title</label><input name="title" required></div>
    <div class="form-group"><label>Instructions</label><textarea name="instructions" rows="4" required></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Due Date</label><input type="datetime-local" name="due_date" required></div>
      <div class="form-group"><label>Max Score</label><input type="number" name="max_score" value="100"></div>
    </div>
    <div class="form-group"><label>Attachment</label><input type="file" name="file"></div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('lecturer/assignments.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>