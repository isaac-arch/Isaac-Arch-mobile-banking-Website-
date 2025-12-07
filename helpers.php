<?php
// helpers.php
include_once 'config.php';
session_start();

function ensure_session($conn) {
    if (!isset($_SESSION['session_token'])) {
        $token = bin2hex(random_bytes(16));
        $_SESSION['session_token'] = $token;
        // create record
        $stmt = $conn->prepare("INSERT INTO sessions (session_token) VALUES (?)");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $stmt->close();
    } else {
        $token = $_SESSION['session_token'];
        // ensure in DB
        $stmt = $conn->prepare("SELECT id FROM sessions WHERE session_token = ?");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            $ins = $conn->prepare("INSERT INTO sessions (session_token) VALUES (?)");
            $ins->bind_param('s', $token);
            $ins->execute();
            $ins->close();
        } else {
            $stmt->close();
            $upd = $conn->prepare("UPDATE sessions SET last_seen = NOW() WHERE session_token = ?");
            $upd->bind_param('s', $token);
            $upd->execute();
            $upd->close();
        }
    }
    return $_SESSION['session_token'];
}

// get session row
function get_session_row($conn, $token) {
    $stmt = $conn->prepare("SELECT * FROM sessions WHERE session_token = ?");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $res;
}

// log a transaction
function log_tx($conn, $token, $type, $details, $amount, $status='completed') {
    $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount, status) VALUES (?,?,?,?,?)");
    $stmt->bind_param('sssds', $token, $type, $details, $amount, $status);
    $stmt->execute();
    $stmt->close();
}
?>