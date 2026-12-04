<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
header('Content-Type: application/json');
if (!verify_csrf()) { echo json_encode(['ok'=>false]); exit; }
$attemptId = post_int('attempt_id');
$eventType = post_string('event_type');
$detail = post_string('detail');
$snapshot = $_POST['snapshot'] ?? ''; // base64 data URL

$ck = $pdo->prepare("SELECT id FROM exam_attempts WHERE id=:a AND user_id=:u AND status='in_progress'");
$ck->execute([':a'=>$attemptId, ':u'=>current_user()['id']]);
if (!$ck->fetch()) { echo json_encode(['ok'=>false]); exit; }

$allowed = ['tab_switch','copy','paste','blur','devtools','webcam_snapshot','fullscreen_exit'];
if (!in_array($eventType, $allowed, true)) $eventType = 'blur';

$snapPath = null;
if ($snapshot && str_starts_with($snapshot, 'data:image/')) {
    $data = preg_replace('#^data:image/\w+;base64,#i', '', $snapshot);
    $bin = base64_decode($data, true);
    if ($bin !== false) {
        $dir = upload_dir('proctor');
        $fname = $dir . '/att_' . $attemptId . '_' . time() . '.png';
        if (file_put_contents($fname, $bin)) {
            $snapPath = 'uploads/proctor/' . basename($fname);
        }
    }
}

$pdo->prepare("INSERT INTO exam_proctor_events (attempt_id, event_type, detail, snapshot_path) VALUES (:a,:e,:d,:s)")
    ->execute([':a'=>$attemptId, ':e'=>$eventType, ':d'=>substr($detail, 0, 500), ':s'=>$snapPath]);

// Auto-cheat on tab switch or devtools
if (in_array($eventType, ['tab_switch', 'devtools', 'fullscreen_exit'], true)) {
    $count = $pdo->prepare("SELECT COUNT(*) FROM exam_proctor_events WHERE attempt_id=:a AND event_type IN ('tab_switch','devtools','fullscreen_exit')");
    $count->execute([':a'=>$attemptId]);
    $n = (int)$count->fetchColumn();
    if ($n >= 2) {
        // Flag as cheating
        $pdo->prepare("UPDATE exam_attempts SET status='cheating', finished_at=NOW(), proctor_notes=:n WHERE id=:id")
            ->execute([':n'=>'Auto-flagged: ' . $n . ' proctoring violations', ':id'=>$attemptId]);
        echo json_encode(['ok'=>true, 'flagged'=>true]);
        exit;
    }
}
echo json_encode(['ok'=>true, 'flagged'=>false]);