<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$rows = $pdo->query("
    SELECT ma.*, s.full_name AS student_name, u.unit_code, c.full_name AS changer
    FROM marks_audit ma
    JOIN users s ON s.id = ma.student_id
    JOIN course_units u ON u.id = ma.unit_id
    LEFT JOIN users c ON c.id = ma.changed_by
    ORDER BY ma.changed_at DESC LIMIT 500
")->fetchAll();
$pageTitle = 'Marks Audit';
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
  <div class="dash-header"><h1>Marks Audit Trail</h1><p>Last 500 changes to unit results.</p></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>When</th><th>Student</th><th>Unit</th><th>Old CAT1/CAT2/MAIN</th><th>New CAT1/CAT2/MAIN</th><th>Changed By</th><th>Reason</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(format_datetime($r['changed_at'])) ?></td>
        <td><?= e($r['student_name']) ?></td>
        <td><?= e($r['unit_code']) ?></td>
        <td><?= $r['old_cat1'] ?? '-' ?>/<?= $r['old_cat2'] ?? '-' ?>/<?= $r['old_main'] ?? '-' ?></td>
        <td><strong><?= $r['new_cat1'] ?? '-' ?>/<?= $r['new_cat2'] ?? '-' ?>/<?= $r['new_main'] ?? '-' ?></strong></td>
        <td><?= e($r['changer'] ?? 'System') ?></td>
        <td><?= e($r['reason']) ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>