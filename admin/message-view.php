<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM contact_messages WHERE id=:id'); $stmt->execute([':id'=>$id]); $m = $stmt->fetch();
if (!$m) redirect(base_url('admin/messages.php'));
$pdo->prepare('UPDATE contact_messages SET is_read=1 WHERE id=:id')->execute([':id'=>$id]);
$pageTitle = 'View Message';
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
  <div class="dash-header"><h1><?= e($m['subject']) ?></h1></div>
  <div class="panel">
    <p><strong>From:</strong> <?= e($m['full_name']) ?> (<?= e($m['email']) ?>)</p>
    <p><strong>Received:</strong> <?= e(format_datetime($m['created_at'])) ?></p>
    <hr style="margin:1rem 0;border:none;border-top:1px solid #e2e8f0;">
    <p><?= nl2br(e($m['message'])) ?></p>
  </div>
  <a class="btn btn-outline" href="<?= e(base_url('admin/messages.php')) ?>">Back</a>
</main></div></body></html>