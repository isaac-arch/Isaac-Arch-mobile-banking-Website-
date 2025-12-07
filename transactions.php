<?php
// transactions.php
include_once 'helpers.php';
$token = ensure_session($conn);

$q = $conn->prepare("SELECT id, type, details, amount, status, created_at FROM transactions WHERE session_token = ? ORDER BY id DESC LIMIT 200");
$q->bind_param('s', $token);
$q->execute();
$res = $q->get_result();
$rows = [];
while($r = $res->fetch_assoc()) $rows[] = $r;
$q->close();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Transactions - IsaacPay</title>
<style>
body{font-family:Arial;background:#041026;color:#e8f7ff;padding:18px}
.wrap{max-width:1000px;margin:auto}
.table{width:100%;border-collapse:collapse}
.table th{background:#062233;padding:10px;text-align:left}
.table td{padding:10px;border-bottom:1px dashed rgba(255,255,255,0.03)}
.badge{padding:6px 8px;background:#072c1a;border-radius:6px;color:#bfffe9}
</style>
</head>
<body>
<div class="wrap">
    <h2>Transactions</h2>
    <table class="table">
        <tr><th>ID</th><th>Type</th><th>Details</th><th>Amount</th><th>Status</th><th>Date</th></tr>
        <?php if(empty($rows)): ?>
            <tr><td colspan="6" class="small">No transactions</td></tr>
        <?php else: foreach($rows as $r): ?>
            <tr>
                <td><?=htmlspecialchars($r['id'])?></td>
                <td><?=htmlspecialchars($r['type'])?></td>
                <td><?=htmlspecialchars($r['details'])?></td>
                <td><?=number_format($r['amount'],8,'.','')?></td>
                <td><?=htmlspecialchars($r['status'])?></td>
                <td><?=htmlspecialchars($r['created_at'])?></td>
            </tr>
        <?php endforeach; endif; ?>
    </table>
    <div style="margin-top:12px"><a href="index.php" style="color:#9fe6ff">Back</a></div>
</div>
</body>
</html>