<?php
// bills.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
$types = ['Airtime','Data','Electricity','TV'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $target = $_POST['target'] ?? '';
    if ($type=='' || $amount<=0) $msg='Enter valid details';
    else {
        $row = get_session_row($conn,$token);
        if ($amount > floatval($row['balance'])) $msg='Insufficient balance';
        else {
            $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount) VALUES (?, 'bill', ?, ?)");
            $details = $type.' payment to '.$target;
            $stmt->bind_param('ssd', $token, $details, $amount);
            $stmt->execute(); $stmt->close();
            $up = $conn->prepare("UPDATE sessions SET balance = balance - ? WHERE session_token = ?");
            $up->bind_param('ds',$amount,$token); $up->execute(); $up->close();
            $msg = $type.' paid successfully';
        }
    }
}
$session = get_session_row($conn,$token);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Pay Bills - IsaacPay</title>
<style>
body{font-family:Arial;background:#071726;color:#e8f7ff;padding:18px}
.wrap{max-width:800px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;margin-top:12px;border:1px solid rgba(255,255,255,0.03)}
select,input{padding:10px;border-radius:6px;border:1px solid #123;background:#071a26;color:#fff;width:100%}
button{padding:10px;border-radius:6px;border:none;background:#6f42c1;color:#fff;cursor:pointer}
.small{color:#9fb3c6}
</style>
</head>
<body>
<div class="wrap">
    <h2>Pay Bills — Balance: <?= number_format((float)$session['balance'],8,'.','') ?> COIN</h2>
    <?php if($msg): ?><div style="padding:10px;background:#12343a;border-radius:6px;margin-bottom:8px;"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <div class="card">
        <form method="post">
            <label>Service</label>
            <select name="type">
                <?php foreach($types as $t): ?><option value="<?=$t?>"><?=$t?></option><?php endforeach; ?>
            </select>
            <label style="margin-top:8px">Amount (COIN)</label>
            <input type="number" step="0.00000001" name="amount" required>
            <label style="margin-top:8px">Phone / Meter / Smartcard</label>
            <input type="text" name="target" placeholder="Enter target">
            <div style="margin-top:10px"><button type="submit">Pay</button> <a href="index.php" style="margin-left:10px;color:#9fe6ff">Back</a></div>
        </form>
    </div>
</div>
</body>
</html>