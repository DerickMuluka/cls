<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$flash = isset($_GET['status']) ? (string)$_GET['status'] : '';
$filterStudent = isset($_GET['student']) ? (int)$_GET['student'] : 0;
$filterCourse  = isset($_GET['course']) ? (int)$_GET['course'] : 0;
$addCourse     = isset($_GET['add_course']) ? (int)$_GET['add_course'] : 0;

$students = $pdo->query("SELECT id, unique_number, full_name, email FROM users WHERE role='student' AND status='active' ORDER BY full_name")->fetchAll();
$courses  = $pdo->query("SELECT id, course_code, title FROM courses WHERE is_active=1 ORDER BY title")->fetchAll();

$sql = "SELECT e.*, u.unique_number, u.full_name AS student_name, u.email AS student_email,
        c.title AS course_title, c.course_code, rv.full_name AS reviewed_by_name
        FROM enrollments e
        JOIN users u ON u.id=e.user_id
        JOIN courses c ON c.id=e.course_id
        LEFT JOIN users rv ON rv.id=e.reviewed_by
        WHERE 1=1";
$params = [];
if ($filterStudent) { $sql .= " AND e.user_id = :s"; $params[':s'] = $filterStudent; }
if ($filterCourse)  { $sql .= " AND e.course_id = :c"; $params[':c'] = $filterCourse; }
$sql .= " ORDER BY e.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();

$pageTitle = 'Course Enrollments';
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
  <div class="dash-header">
    <h1>Course Enrollments</h1>
    <p>Enrol students to courses, change their course, or remove them.</p>
  </div>

  <?php if ($flash==='created'): ?><div class="alert alert-success">Student enrolled successfully.</div><?php endif; ?>
  <?php if ($flash==='updated'): ?><div class="alert alert-success">Enrollment updated.</div><?php endif; ?>
  <?php if ($flash==='deleted'): ?><div class="alert alert-success">Enrollment removed.</div><?php endif; ?>
  <?php if ($flash==='exists'): ?><div class="alert alert-error">That student is already enrolled in this course.</div><?php endif; ?>
  <?php if ($flash==='invalid'): ?><div class="alert alert-error">Please check the form fields.</div><?php endif; ?>

    <div class="panel">
    <h2>Enrol a Student to a Course</h2>
    <form method="post" action="<?= e(base_url('admin/enrollment-save.php')) ?>" class="form-card">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-row">
        <div class="form-group">
          <label>Student</label>
          <select name="user_id" required>
            <option value="">-- Select student --</option>
            <?php foreach ($students as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= $filterStudent===(int)$s['id']?'selected':'' ?>>
                <?= e($s['unique_number']) ?> &middot; <?= e($s['full_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Course</label>
          <select name="course_id" required>
            <option value="">-- Select course --</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= ($addCourse ?: $filterCourse)===(int)$c['id']?'selected':'' ?>>
                <?= e($c['course_code']) ?> &middot; <?= e($c['title']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Enrollment date (optional — defaults to today)</label>
        <input type="date" name="enrollment_date">
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Enrol Student</button>
      </div>
    </form>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>All Enrollments</h2>
      <form method="get" class="filter-bar">
        <select name="student" onchange="this.form.submit()">
          <option value="">All students</option>
          <?php foreach ($students as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= $filterStudent===(int)$s['id']?'selected':'' ?>><?= e($s['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="course" onchange="this.form.submit()">
          <option value="">All courses</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $filterCourse===(int)$c['id']?'selected':'' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <a href="<?= e(base_url('admin/enrollments.php')) ?>" class="btn btn-sm btn-outline">Clear</a>
      </form>
    </div>
    <?php if (empty($rows)): ?>
      <p class="empty-state">No enrollments yet.</p>
    <?php else: ?>
      <div class="table-wrap"><table class="data-table">
                <thead><tr>
          <th>Admission No.</th><th>Student</th><th>Course</th>
          <th>Status</th><th>Enrolled</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= e($r['unique_number']) ?></td>
            <td><?= e($r['student_name']) ?><br><small><?= e($r['student_email']) ?></small></td>
            <td><?= e($r['course_title']) ?><br><small><?= e($r['course_code']) ?></small></td>
            <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td><?= e(format_date($r['created_at'])) ?></td>
            <td class="row-actions">
              <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/enrollment-edit.php')) ?>?id=<?= (int)$r['id'] ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="<?= e(base_url('admin/enrollment-delete.php')) ?>?id=<?= (int)$r['id'] ?>&csrf=<?= e(csrf_token()) ?>"
                 onclick="return confirm('Remove this enrollment?');">Remove</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</main></div></body></html>