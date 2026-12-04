<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Timetable | Coast Digital Learning Centre';

$rows = $pdo->query("
  SELECT s.*, c.title AS course_title, c.course_code, u.full_name AS trainer_name
  FROM course_schedule s
  JOIN courses c ON c.id = s.course_id
  LEFT JOIN users u ON u.id = c.trainer_id
  WHERE s.is_active = 1 AND c.is_active = 1
  ORDER BY FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), s.start_time
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>Class Timetable</h1>
    <p>Weekly schedule for all active courses. Times and venues are subject to change.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (empty($rows)): ?>
      <p class="empty-state">No scheduled classes are currently available.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr><th>Course</th><th>Day</th><th>Time</th><th>Venue</th><th>Trainer</th></tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><strong><?= e($r['course_title']) ?></strong><br><small><?= e($r['course_code']) ?></small></td>
                <td><?= e($r['day_of_week']) ?></td>
                <td><?= e(format_time($r['start_time'])) ?> - <?= e(format_time($r['end_time'])) ?></td>
                <td><?= e($r['venue']) ?></td>
                <td><?= e($r['trainer_name'] ?? 'To be assigned') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>