<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = false; $a = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id=:id'); $stmt->execute([':id'=>$id]); $a = $stmt->fetch();
    if (!$a) redirect(base_url('admin/announcements.php'));
    $editing = true;
}
$courses = $pdo->query("SELECT id, title FROM courses WHERE is_active=1 ORDER BY title")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Invalid.';
    else {
        $t = post_string('title'); $b = post_string('body');
        $au = post_string('audience'); $cid = post_int('course_id') ?: null;
        if ($t === '' || $b === '' || !in_array($au, ['all','students','lecturers','course'], true)) $error = 'Fill required fields.';
        else {
            if ($editing) {
                $pdo->prepare("UPDATE announcements SET title=:t, body=:b, audience=:a, course_id=:c, is_active=:x WHERE id=:id")
                    ->execute([':t'=>$t, ':b'=>$b, ':a'=>$au, ':c'=>$cid, ':x'=>isset($_POST['is_active'])?1:0, ':id'=>$id]);
                redirect_status(base_url('admin/announcements.php'), 'updated');
            } else {
                $pdo->prepare("INSERT INTO announcements (title, body, audience, course_id, posted_by) VALUES (:t,:b,:a,:c,:by)")
                    ->execute([':t'=>$t, ':b'=>$b, ':a'=>$au, ':c'=>$cid, ':by'=>current_user()['id']]);
                redirect_status(base_url('admin/announcements.php'), 'created');
            }
        }
    }
}
$pageTitle = $editing ? 'Edit Announcement' : 'New Announcement';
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
  <div class="dash-header"><h1><?= e($pageTitle) ?></h1></div>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-group"><label>Title</label><input name="title" value="<?= e($a['title'] ?? '') ?>" required maxlength="150"></div>
    <div class="form-group"><label>Body</label><textarea name="body" rows="6" required><?= e($a['body'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Audience</label><select name="audience">
        <?php foreach (['all','students','lecturers','course'] as $au): ?><option value="<?= $au ?>" <?= $editing && $a['audience']===$au?'selected':'' ?>><?= ucfirst($au) ?></option><?php endforeach; ?>
      </select></div>
      <div class="form-group"><label>Course (if audience = course)</label><select name="course_id"><option value="">All courses</option>
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $editing && (int)($a['course_id']??0)===(int)$c['id']?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <?php if ($editing): ?><div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_active" <?= $a['is_active']?'checked':'' ?>> Active</label></div><?php endif; ?>
    <div class="form-actions"><button class="btn btn-primary">Save</button><a class="btn btn-outline" href="<?= e(base_url('admin/announcements.php')) ?>">Cancel</a></div>
  </form>
</main></div></body></html>