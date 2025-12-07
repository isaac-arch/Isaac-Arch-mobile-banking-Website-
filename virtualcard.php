<?php
// virtualcard.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // generate card
    $card = '';
    for ($i=0;$i<4;$i++) $card .= str_pad(mt_rand(0,9999),4,'0',STR_PAD_LEFT).($i<3?' ':'');
    $cvv = str_pad(mt_rand(0,999),3,'0',STR_PAD_LEFT);
    $expiry = date('m/y', strtotime('+3 years'));
    $stmt = $conn->prepare("INSERT INTO virtual_cards (session_token, card_number, cvv, expiry) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss', $token, $card, $cvv, $expiry);
    $stmt->execute();
    $stmt->close();
    $msg = 'Virtual card generated';
}

// fetch existing cards
$q = $conn->prepare("SELECT card_number, cvv, expiry, created_at FROM virtual_cards WHERE session_token = ? ORDER BY id DESC");
$q->bind_param('s', $token);
$q->execute();
$res = $q->get_result();
$cards = [];
while($r = $res->fetch_assoc()) $cards[] = $r;
$q->close();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Virtual Card - IsaacPay</title>
<style>
body{font-family:Arial;background:#071726;color:#e8f7ff;padding:18px}
.wrap{max-width:700px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;margin-top:12px}
button{padding:10px;border-radius:6px;border:none;background:#6f42c1;color:#fff;cursor:pointer}
.item{padding:10px;border-bottom:1px dashed rgba(255,255,255,0.03)}
.small{color:#9fb3c6}
</style>
</head>
<body>
<div class="wrap">
    <h2>Virtual Card</h2>
    <?php if($msg): ?><div style="padding:8px;background:#12343a;border-radius:6px;margin-bottom:8px;"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <div class="card">
        <form method="post"><button type="submit">Generate Virtual Card</button></form>
        <div style="margin-top:12px">
            <?php if(empty($cards)): ?><div class="small">No cards yet</div><?php else: foreach($cards as $c): ?>
                <div class="item">
                    <div style="font-weight:700"><?=$c['card_number']?></div>
                    <div class="small">CVV: <?=$c['cvv']?> • Exp: <?=$c['expiry']?> • Created: <?=$c['created_at']?></div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
    <div style="margin-top:12px"><a href="index.php" style="color:#9fe6ff">Back</a></div>
</div>
</body>
</html>