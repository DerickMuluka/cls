<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
header('Content-Type: application/json');
if (!verify_csrf()) { echo json_encode(['ok'=>false]); exit; }
$attemptId = post_int('attempt_id'); $qid = post_int('question_id'); $ans = post_string('answer');
if ($attemptId<=0 || $qid<=0 || !in_array($ans, ['A','B','C','D'], true)) { echo json_encode(['ok'=>false]); exit; }
$ck = $pdo->prepare("SELECT id FROM exam_attempts WHERE id=:a AND user_id=:u AND status='in_progress'");
$ck->execute([':a'=>$attemptId, ':u'=>current_user()['id']]);
if (!$ck->fetch()) { echo json_encode(['ok'=>false]); exit; }
$existing = $pdo->prepare("SELECT id FROM exam_answers WHERE attempt_id=:a AND question_id=:q");
$existing->execute([':a'=>$attemptId, ':q'=>$qid]);
if ($row = $existing->fetch()) {
    $pdo->prepare("UPDATE exam_answers SET answer=:x WHERE id=:id")->execute([':x'=>$ans, ':id'=>$row['id']]);
} else {
    $pdo->prepare("INSERT INTO exam_answers (attempt_id, question_id, answer) VALUES (:a,:q,:x)")
        ->execute([':a'=>$attemptId, ':q'=>$qid, ':x'=>$ans]);
}
echo json_encode(['ok'=>true]);