<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$rows = $pdo->query("
  SELECT ue.*, u.unique_number, u.full_name AS student_name, u.email AS student_email,
         cu.unit_code, cu.unit_title, c.title AS course_title,
         enroller.full_name AS enrolled_by_name
  FROM unit_enrollments ue
  JOIN users u ON u.id = ue.user_id
  JOIN course_units cu ON cu.id = ue.unit_id
  JOIN courses c ON c.id = cu.course_id
  LEFT JOIN users enroller ON enroller.id = ue.enrolled_by
  ORDER BY ue.created_at DESC
")->fetchAll();
$pageTitle = 'Unit Enrollments';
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
  <div class="dash-header"><h1>Unit Enrollments</h1><p>Students assigned to individual course units by lecturers or staff.</p></div>
  <?php if ($status==='deleted'): ?><div class="alert alert-success">Enrollment removed.</div><?php endif; ?>
  <?php if (empty($rows)): ?><p class="empty-state">No unit enrollments yet.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Student</th><th>Unit</th><th>Course</th><th>Enrolled By</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['unique_number']) ?><br><small><?= e($r['student_name']) ?></small></td>
        <td><?= e($r['unit_code']) ?><br><small><?= e($r['unit_title']) ?></small></td>
        <td><?= e($r['course_title']) ?></td>
        <td><?= e($r['enrolled_by_name'] ?? 'System') ?></td>
        <td><?= e(format_date($r['created_at'])) ?></td>
        <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
        <td>
          <a href="<?= e(base_url('admin/unit-enrollment-delete.php')) ?>?id=<?= (int)$r['id'] ?>&csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove?');">Remove</a>
        </td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>