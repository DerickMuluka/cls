<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();

$uid = (int)current_user()['id'];

$stmt = $pdo->prepare("
    SELECT u.id, u.unit_code, u.unit_title, c.title AS course_title
    FROM course_units u
    JOIN courses c ON c.id = u.course_id
    JOIN unit_lecturers ul ON ul.unit_id = u.id AND ul.lecturer_id = :lid
    WHERE u.is_active = 1
    ORDER BY c.title, u.unit_code
");
$stmt->execute([':lid'=>$uid]);
$units = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request.';
    } else {
        $unitId = post_int('unit_id');
        $title = post_string('title');
        $platform = post_string('platform');
        $meetingUrl = post_string('meeting_url');
        $meetingId = post_string('meeting_id');
        $passcode = post_string('passcode');
        $scheduledAt = post_string('scheduled_at');
        $duration = post_int('duration_minutes', 60);

        if ($unitId <= 0 || !lecturer_can_edit_unit($pdo, $uid, $unitId)) {
            $error = 'You are not assigned to that unit.';
        } elseif ($title === '' || $meetingUrl === '' || $scheduledAt === '') {
            $error = 'Fill all required fields.';
        } elseif (!in_array($platform, ['Zoom','Google Meet','Microsoft Teams','Other'], true)) {
            $error = 'Invalid platform.';
        } else {
            try {
                $pdo->prepare("
                    INSERT INTO online_classes (unit_id, title, platform, meeting_url, meeting_id, passcode, scheduled_at, duration_minutes, created_by)
                    VALUES (:u, :t, :p, :url, :mid, :pc, :s, :d, :by)
                ")->execute([
                    ':u'=>$unitId, ':t'=>$title, ':p'=>$platform, ':url'=>$meetingUrl,
                    ':mid'=>$meetingId, ':pc'=>$passcode, ':s'=>$scheduledAt, ':d'=>$duration, ':by'=>$uid,
                ]);
                log_activity($uid, 'online_class_create', "Online class: $title on $platform");
                redirect_status(base_url('lecturer/online-classes.php'), 'created');
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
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
  <?php if (empty($units)): ?>
    <p class="empty-state">You are not assigned to any unit yet.</p>
  <?php else: ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Unit</label><select name="unit_id" required>
      <?php foreach ($units as $u): ?>
        <option value="<?= (int)$u['id'] ?>"><?= e($u['course_title']) ?> &middot; <?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option>
      <?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Title</label><input name="title" required maxlength="150"></div>
    <div class="form-row">
      <div class="form-group"><label>Platform</label><select name="platform">
        <option>Zoom</option><option>Google Meet</option><option>Microsoft Teams</option><option>Other</option>
      </select></div>
      <div class="form-group"><label>Duration (min)</label><input type="number" name="duration_minutes" value="60" min="15"></div>
    </div>
    <div class="form-group"><label>Meeting URL</label><input type="url" name="meeting_url" required placeholder="https://zoom.us/j/..."></div>
    <div class="form-row">
      <div class="form-group"><label>Meeting ID (optional)</label><input name="meeting_id"></div>
      <div class="form-group"><label>Passcode (optional)</label><input name="passcode"></div>
    </div>
    <div class="form-group"><label>Scheduled At</label><input type="datetime-local" name="scheduled_at" required></div>
    <div class="form-actions">
      <button class="btn btn-primary">Create</button>
      <a class="btn btn-outline" href="<?= e(base_url('lecturer/online-classes.php')) ?>">Cancel</a>
    </div>
  </form>
  <?php endif; ?>
</main></div></body></html>