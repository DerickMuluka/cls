<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$courseId = isset($_GET['course']) ? (int)$_GET['course'] : 0;
$courses = $pdo->query("SELECT id, title, course_code FROM courses ORDER BY title")->fetchAll();
$sql = "SELECT u.*, c.title AS course_title, c.course_code,
       (SELECT GROUP_CONCAT(us.full_name SEPARATOR ', ')
        FROM unit_lecturers ul JOIN users us ON us.id = ul.lecturer_id
        WHERE ul.unit_id = u.id) AS lecturers,
       (SELECT COUNT(*) FROM unit_lecturers WHERE unit_id = u.id) AS lecturer_count
       FROM course_units u JOIN courses c ON c.id=u.course_id";
$params = [];
if ($courseId) { $sql .= " WHERE u.course_id=:c"; $params[':c'] = $courseId; }
$sql .= " ORDER BY c.title, u.unit_code";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Units';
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
  <div class="dash-header"><h1>Course Units</h1><p>Units can be taught by one or more lecturers.</p></div>
  <?php if ($status==='created'||$status==='updated'||$status==='deleted'): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar">
    <form method="get" class="filter-bar">
      <select name="course" onchange="this.form.submit()">
        <option value="">All Courses</option>
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $courseId===(int)$c['id']?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
      </select>
    </form>
    <a class="btn btn-primary" href="<?= e(base_url('admin/unit-form.php')) ?>">+ Create Unit</a>
  </div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Code</th><th>Title</th><th>Course</th><th>Lecturers</th><th>Credits</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unit_code']) ?></td><td><?= e($r['unit_title']) ?></td>
          <td><?= e($r['course_title']) ?></td>
          <td><?= (int)$r['lecturer_count'] ?> &mdash; <small><?= e($r['lecturers'] ?: 'None assigned') ?></small></td>
          <td><?= (int)$r['credit_hours'] ?></td>
          <td class="row-actions">
            <a class="btn btn-sm btn-primary" href="<?= e(base_url('admin/unit-lecturers.php')) ?>?id=<?= (int)$r['id'] ?>">Assign Lecturers</a>
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/unit-form.php')) ?>?id=<?= (int)$r['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= e(base_url('admin/unit-delete.php')) ?>?id=<?= (int)$r['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?');">Delete</a>
          </td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>