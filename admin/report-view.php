<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$studentId = isset($_GET['student']) ? (int)$_GET['student'] : 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=:id AND role='student'");
$stmt->execute([':id'=>$studentId]); $student = $stmt->fetch();
if (!$student) redirect(base_url('admin/reports.php'));

$courses = $pdo->prepare("SELECT c.id, c.course_code, c.title FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=:u AND e.status='approved'");
$courses->execute([':u'=>$studentId]); $enrolled = $courses->fetchAll();

$data = [];
foreach ($enrolled as $c) {
    $units = $pdo->prepare("SELECT id, unit_code, unit_title FROM course_units WHERE course_id=:c AND is_active=1 ORDER BY unit_code");
    $units->execute([':c'=>$c['id']]);
    $rows = [];
    foreach ($units->fetchAll() as $u) {
        $rs = $pdo->prepare("SELECT cat1, cat2, main_exam FROM unit_results WHERE user_id=:u AND unit_id=:ui");
        $rs->execute([':u'=>$studentId, ':ui'=>$u['id']]);
        $r = $rs->fetch() ?: ['cat1'=>null,'cat2'=>null,'main_exam'=>null];
        $eval = evaluate_unit(
            $r['cat1'] !== null ? (int)$r['cat1'] : null,
            $r['cat2'] !== null ? (int)$r['cat2'] : null,
            $r['main_exam'] !== null ? (int)$r['main_exam'] : null
        );
        $rows[] = ['unit'=>$u, 'cat1'=>$r['cat1'], 'cat2'=>$r['cat2'], 'main'=>$r['main_exam'], 'total'=>$eval['total'], 'grade'=>$eval['grade'], 'remarks'=>$eval['remarks']];
    }
    $data[] = ['course'=>$c, 'rows'=>$rows];
}
$pageTitle = 'Student Report';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/report.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-admin.php'; ?>
<main class="dash-main">
  <div class="dash-header">
    <h1>Academic Report</h1>
    <a class="btn btn-outline" href="<?= e(base_url('admin/reports.php')) ?>">Back</a>
    <button class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
  </div>
  <div class="report-sheet">
    <header class="report-head">
      <div><h2>Coast Digital Learning Centre</h2><p>Mombasa County, Kenya &middot; info@coastlearning.ac.ke</p></div>
      <div class="report-meta">
        <p><strong>Admission No.</strong> <?= e($student['unique_number']) ?></p>
        <p><strong>Name</strong> <?= e($student['full_name']) ?></p>
        <p><strong>Email</strong> <?= e($student['email']) ?></p>
        <p><strong>Date</strong> <?= date('j M Y') ?></p>
      </div>
    </header>
    <?php if (empty($data)): ?>
      <p>No enrolled courses yet.</p>
    <?php else: foreach ($data as $block): ?>
      <section class="report-course">
        <h3><?= e($block['course']['title']) ?> (<?= e($block['course']['course_code']) ?>)</h3>
        <table class="report-table">
          <thead><tr><th>Unit</th><th>CAT1 (/30)</th><th>CAT2 (/30)</th><th>Main (/70)</th><th>Final (/100)</th><th>Grade</th><th>Remarks</th></tr></thead>
          <tbody>
            <?php foreach ($block['rows'] as $r): ?>
              <tr>
                <td><?= e($r['unit']['unit_code']) ?> - <?= e($r['unit']['unit_title']) ?></td>
                <td><?= $r['cat1'] ?? '-' ?></td>
                <td><?= $r['cat2'] ?? '-' ?></td>
                <td><?= $r['main'] ?? '-' ?></td>
                <td><strong><?= $r['total'] ?? '-' ?></strong></td>
                <td><?= e($r['grade']) ?></td>
                <td><?= e($r['remarks']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    <?php endforeach; endif; ?>
    <footer class="report-foot">
      <p><strong>Calculation:</strong> CAT1 (/30) + CAT2 (/30), average = (CAT1 + CAT2) / 2, final = average + MAIN (/70).</p>
      <p><strong>Grade Scale:</strong> A:70-100 &middot; B:60-69 &middot; C:50-59 &middot; D:40-49 &middot; E:0-39</p>
      <p>This report is computer-generated. Results are final unless appealed within 14 days.</p>
    </footer>
  </div>
</main></div></body></html>