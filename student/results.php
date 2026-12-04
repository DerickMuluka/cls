<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT r.*, u.unit_code, u.unit_title, c.title AS course_title FROM unit_results r JOIN course_units u ON u.id=r.unit_id JOIN courses c ON c.id=u.course_id WHERE r.user_id=:u ORDER BY c.title, u.unit_code");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'Results';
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
  <div class="dash-header"><h1>My Results</h1><p>CAT1 /30, CAT2 /30, MAIN /70, Final = (CAT1 + CAT2) / 2 + MAIN.</p></div>
  <?php if (empty($rows)): ?><p class="empty-state">No results recorded yet.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Course</th><th>CAT1 (/30)</th><th>CAT2 (/30)</th><th>MAIN (/70)</th><th>Final (/100)</th><th>Grade</th><th>Remarks</th></tr></thead>
    <tbody><?php foreach ($rows as $r):
      $eval = evaluate_unit(
          $r['cat1'] !== null ? (int)$r['cat1'] : null,
          $r['cat2'] !== null ? (int)$r['cat2'] : null,
          $r['main_exam'] !== null ? (int)$r['main_exam'] : null
      );
    ?>
      <tr>
        <td><?= e($r['unit_code']) ?><br><small><?= e($r['unit_title']) ?></small></td>
        <td><?= e($r['course_title']) ?></td>
        <td><?= $r['cat1'] ?? '-' ?></td>
        <td><?= $r['cat2'] ?? '-' ?></td>
        <td><?= $r['main_exam'] ?? '-' ?></td>
        <td><strong><?= $eval['total'] ?? '-' ?></strong></td>
        <td><?= e($eval['grade']) ?></td>
        <td><?= e($eval['remarks']) ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>