<?php
// tx_summary.php
include_once 'helpers.php';
header('Content-Type: application/json');
$token = ensure_session($conn);

$row = get_session_row($conn, $token);
$balance = floatval($row['balance']);

$q = $conn->prepare("SELECT COUNT(*) AS total FROM transactions WHERE session_token = ?");
$q->bind_param('s', $token);
$q->execute();
$total = $q->get_result()->fetch_assoc()['total'];
$q->close();

$q2 = $conn->prepare("SELECT COUNT(*) AS d FROM transactions WHERE session_token = ? AND type='deposit'");
$q2->bind_param('s', $token);
$q2->execute();
$deposits = $q2->get_result()->fetch_assoc()['d'];
$q2->close();

$q3 = $conn->prepare("SELECT COUNT(*) AS w FROM transactions WHERE session_token = ? AND type='withdraw'");
$q3->bind_param('s', $token);
$q3->execute();
$withdraws = $q3->get_result()->fetch_assoc()['w'];
$q3->close();

$q4 = $conn->prepare("SELECT id, type, details, amount, created_at FROM transactions WHERE session_token = ? ORDER BY id DESC LIMIT 6");
$q4->bind_param('s', $token);
$q4->execute();
$res = $q4->get_result();
$recent = [];
while($r = $res->fetch_assoc()) $recent[] = $r;
$q4->close();

echo json_encode(['success'=>true, 'total'=>$total, 'deposits'=>$deposits, 'withdraws'=>$withdraws, 'recent'=>$recent, 'balance'=>$balance]);