<?php
// wallet.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['deposit'])) {
        $amount = floatval($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? 'manual';
        if ($amount <= 0) $msg = 'Enter a valid amount';
        else {
            $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount) VALUES (?, 'deposit', ?, ?)");
            $details = 'Deposit via '.$method;
            $stmt->bind_param('ssd', $token, $details, $amount);
            $stmt->execute();
            $stmt->close();

            $up = $conn->prepare("UPDATE sessions SET balance = balance + ? WHERE session_token = ?");
            $up->bind_param('ds', $amount, $token);
            $up->execute();
            $up->close();
            $msg = 'Deposit successful';
        }
    } elseif (isset($_POST['withdraw'])) {
        $amount = floatval($_POST['amount'] ?? 0);
        $address = $_POST['address'] ?? '';
        // check balance
        $row = get_session_row($conn, $token);
        if ($amount <= 0) $msg = 'Enter a valid amount';
        elseif ($amount > floatval($row['balance'])) $msg = 'Insufficient balance';
        else {
            $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount, status) VALUES (?, 'withdraw', ?, ?, 'pending')");
            $details = 'Withdraw to '.$address;
            $stmt->bind_param('ssd', $token, $details, $amount);
            $stmt->execute();
            $stmt->close();

            // deduct balance now
            $up = $conn->prepare("UPDATE sessions SET balance = balance - ? WHERE session_token = ?");
            $up->bind_param('ds', $amount, $token);
            $up->execute();
            $up->close();
            $msg = 'Withdrawal requested (pending)';
        }
    }
}
$session = get_session_row($conn, $token);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Wallet - IsaacPay</title>
<style>
body{font-family:Arial;background:#041026;color:#e8f7ff;padding:18px} .wrap{max-width:900px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;border:1px solid rgba(255,255,255,0.03);margin-top:12px}
input, select{width:100%; padding:10px; margin-top:8px; border-radius:6px; border:1px solid #123; background:#071a26; color:#fff}
button{padding:10px 12px; border-radius:6px; border:none; background:#6f42c1; color:#fff; cursor:pointer}
.notice{padding:10px; margin:8px 0; background:#12343a; border-radius:6px}
a.link{color:#9fe6ff}
</style>
</head>
<body>
<div class="wrap">
    <h2>Wallet — Balance: <?= number_format((float)$session['balance'],8,'.','') ?> COIN</h2>
    <?php if($msg): ?><div class="notice"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <div class="card">
        <h3>Deposit (Simulated)</h3>
        <form method="post">
            <label>Amount (COIN)</label>
            <input type="number" step="0.00000001" name="amount" required>
            <label>Method</label>
            <select name="method"><option value="manual">Manual</option><option value="card">Card (sim)</option><option value="bank">Bank (sim)</option></select>
            <div style="margin-top:10px"><button name="deposit" type="submit">Deposit</button> <a class="link" href="index.php" style="margin-left:10px">Back</a></div>
        </form>
    </div>

    <div class="card">
        <h3>Withdraw (Simulated)</h3>
        <form method="post">
            <label>Amount (COIN)</label>
            <input type="number" step="0.00000001" name="amount" required>
            <label>Destination Address</label>
            <input type="text" name="address" placeholder="Wallet address (sim)">
            <div style="margin-top:10px"><button name="withdraw" type="submit">Request Withdraw</button></div>
        </form>
    </div>
</div>
</body>
</html>