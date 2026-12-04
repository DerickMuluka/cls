<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$myUnitsStmt = $pdo->prepare("SELECT u.id, u.unit_code, u.unit_title, c.title AS course_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.lecturer_id=:u OR c.lecturer_id=:u2 ORDER BY u.unit_code");
$myUnitsStmt->execute([':u'=>$uid, ':u2'=>$uid]); $myUnits = $myUnitsStmt->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $unit = post_int('unit_id'); $t = post_string('title'); $d = post_string('description');
        $url = post_string('external_url'); $tut = post_string('tutorial_url'); $pub = isset($_POST['is_public'])?1:0;
        $fp = null;
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $dir = upload_dir('notes'); $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
            $target = $dir . '/' . time() . '_' . $name;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) $fp = 'uploads/notes/' . basename($target);
        }
        if ($unit<=0||$t==='') $error = 'Unit and title required.';
        else {
            $pdo->prepare("INSERT INTO notes (unit_id, title, description, file_path, external_url, tutorial_url, uploaded_by, is_public) VALUES (:u,:t,:d,:f,:e,:tu,:by,:p)")
                ->execute([':u'=>$unit, ':t'=>$t, ':d'=>$d, ':f'=>$fp, ':e'=>$url, ':tu'=>$tut, ':by'=>$uid, ':p'=>$pub]);
            redirect_status(base_url('lecturer/notes.php'), 'created');
        }
    }
}
$pageTitle = 'Add Note';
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
  <div class="dash-header"><h1>Add Note</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Unit</label><select name="unit_id" required>
      <?php foreach ($myUnits as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['course_title']) ?> - <?= e($u['unit_code']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Title</label><input name="title" required></div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
    <div class="form-group"><label>Upload file</label><input type="file" name="file"></div>
    <div class="form-group"><label>External URL</label><input type="url" name="external_url"></div>
    <div class="form-group"><label>Tutorial URL</label><input type="url" name="tutorial_url"></div>
    <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_public" checked> Public</label></div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('lecturer/notes.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>