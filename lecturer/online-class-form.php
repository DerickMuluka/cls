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
        $u = post_int('unit_id'); $t = post_string('title'); $pf = post_string('platform');
        $url = post_string('meeting_url'); $mid = post_string('meeting_id'); $pc = post_string('passcode');
        $sch = post_string('scheduled_at'); $dur = post_int('duration_minutes', 60);
        if ($u<=0||$t===''||$url===''||$sch==='') $error = 'Fill required fields.';
        else {
            $pdo->prepare("INSERT INTO online_classes (unit_id, title, platform, meeting_url, meeting_id, passcode, scheduled_at, duration_minutes, created_by) VALUES (:u,:t,:p,:url,:mid,:pc,:s,:d,:by)")
                ->execute([':u'=>$u, ':t'=>$t, ':p'=>$pf, ':url'=>$url, ':mid'=>$mid, ':pc'=>$pc, ':s'=>$sch, ':d'=>$dur, ':by'=>$uid]);
            redirect_status(base_url('lecturer/online-classes.php'), 'created');
        }
    }
}
$pageTitle = 'New Online Class';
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
  <div class="dash-header"><h1>New Online Class</h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Unit</label><select name="unit_id" required>
      <?php foreach ($units as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Title</label><input name="title" required></div>
    <div class="form-row">
      <div class="form-group"><label>Platform</label><select name="platform">
        <option>Zoom</option><option>Google Meet</option><option>Microsoft Teams</option><option>Other</option>
      </select></div>
      <div class="form-group"><label>Duration (min)</label><input type="number" name="duration_minutes" value="60"></div>
    </div>
    <div class="form-group"><label>Meeting URL</label><input type="url" name="meeting_url" required></div>
    <div class="form-row">
      <div class="form-group"><label>Meeting ID</label><input name="meeting_id"></div>
      <div class="form-group"><label>Passcode</label><input name="passcode"></div>
    </div>
    <div class="form-group"><label>Scheduled At</label><input type="datetime-local" name="scheduled_at" required></div>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('lecturer/online-classes.php')) ?>">Back</a></div>
  </form>
</main></div></body></html>