<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$enrollments = $pdo->prepare("SELECT e.*, c.title, c.course_code FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=:u ORDER BY e.created_at DESC");
$enrollments->execute([':u'=>$uid]); $rows = $enrollments->fetchAll();
$approved = array_filter($rows, fn($r)=>$r['status']==='approved');
$unitCount = (int)$pdo->query("SELECT COUNT(*) FROM unit_enrollments WHERE user_id=" . $uid)->fetchColumn();
$pageTitle = 'Student Dashboard';
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-student.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Welcome, <?= e(current_user()['full_name']) ?></h1><p>Admission No: <?= e(current_user()['unique_number']) ?></p></div>
  <?php if ($status==='applied'): ?><div class="alert alert-success">Application submitted. Await approval.</div><?php endif; ?>
  <div class="stat-grid">
    <div class="stat-card"><span>Total Enrollments</span><strong><?= count($rows) ?></strong></div>
    <div class="stat-card"><span>Approved Courses</span><strong><?= count($approved) ?></strong></div>
    <div class="stat-card"><span>Enrolled Units</span><strong><?= $unitCount ?></strong></div>
  </div>
  <div class="panel"><h2>My Course Enrollments</h2>
    <?php if (empty($rows)): ?><p>No courses yet. <a href="<?= e(base_url('courses.php')) ?>">Browse courses</a>.</p>
    <?php else: ?>
    <div class="table-wrap"><table class="data-table">
      <thead><tr><th>Course</th><th>Status</th><th>Date</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['title']) ?><br><small><?= e($r['course_code']) ?></small></td>
            <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td><?= e(format_date($r['created_at'])) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
    <?php endif; ?>
  </div>
</main></div></body></html>