<?php
// earn_points.php
include_once 'helpers.php';
header('Content-Type: application/json');
$token = ensure_session($conn);
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$points = intval($data['points'] ?? 0);
if ($points <= 0) { echo json_encode(['success'=>false,'error'=>'Invalid points']); exit; }
$stmt = $conn->prepare("UPDATE sessions SET points = points + ? WHERE session_token = ?");
$stmt->bind_param('is', $points, $token);
$stmt->execute();
$stmt->close();
log_tx($conn, $token, 'reward', 'earned points', 0);
echo json_encode(['success'=>true]);