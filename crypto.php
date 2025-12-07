<?php
// crypto.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['action'] ?? '';
    $coin = $_POST['coin'] ?? 'bitcoin';
    $amount = floatval($_POST['amount'] ?? 0); // amount in coin units (for buy: USD->coin logic not necessary here)
    if ($type === 'buy' && $amount > 0) {
        // For simplicity: user pays from balance (COIN) to buy "coin" units; we just log transaction
        // reduce user balance by $amount (simulate price as 1:1 with COIN)
        $row = get_session_row($conn,$token);
        if ($amount > floatval($row['balance'])) $msg = 'Insufficient balance to buy';
        else {
            $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount) VALUES (?, 'crypto_buy', ?, ?)");
            $det = "Bought $amount $coin";
            $stmt->bind_param('ssd', $token, $det, $amount);
            $stmt->execute(); $stmt->close();
            $up = $conn->prepare("UPDATE sessions SET balance = balance - ? WHERE session_token = ?");
            $up->bind_param('ds',$amount,$token); $up->execute(); $up->close();
            $msg = 'Buy simulated, balance updated';
        }
    } elseif ($type === 'sell' && $amount > 0) {
        // selling gives user COIN (simulate)
        $stmt = $conn->prepare("INSERT INTO transactions (session_token, type, details, amount) VALUES (?, 'crypto_sell', ?, ?)");
        $det = "Sold $amount $coin";
        $stmt->bind_param('ssd', $token, $det, $amount);
        $stmt->execute(); $stmt->close();
        $up = $conn->prepare("UPDATE sessions SET balance = balance + ? WHERE session_token = ?");
        $up->bind_param('ds',$amount,$token); $up->execute(); $up->close();
        $msg = 'Sell simulated, balance updated';
    }
}

// get prices from coingecko
$coins = ['bitcoin','ethereum','binancecoin','solana','litecoin','polygon'];
$ids = implode(',', $coins);
$api = "https://api.coingecko.com/api/v3/simple/price?ids=".urlencode($ids)."&vs_currencies=usd&include_24hr_change=true";
$prices = [];
$err = '';
$ctx = stream_context_create(['http'=>['timeout'=>5]]);
$json = @file_get_contents($api,false,$ctx);
if ($json === false) $err = 'Could not fetch prices';
else $prices = json_decode($json,true);

$session = get_session_row($conn,$token);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Crypto — IsaacPay</title>
<style>
body{font-family:Arial;background:#041026;color:#e8f7ff;padding:18px}
.wrap{max-width:1000px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;border:1px solid rgba(255,255,255,0.03);margin-top:12px}
.table{width:100%;border-collapse:collapse}
.table th{background:#062233;padding:10px;text-align:left}
.table td{padding:10px;border-bottom:1px dashed rgba(255,255,255,0.03)}
button{padding:10px 12px;border-radius:6px;border:none;background:#6f42c1;color:#fff;cursor:pointer}
input{padding:8px;border-radius:6px;border:1px solid #123;background:#071a26;color:#fff}
.small{color:#9fb3c6;font-size:13px}
a.link{color:#9fe6ff}
</style>
</head>
<body>
<div class="wrap">
    <h2>Crypto Market (simulated)</h2>
    <?php if($msg): ?><div class="card"><?=$msg?></div><?php endif; ?>
    <div class="card">
        <?php if($err): ?><div class="small"><?=$err?></div><?php else: ?>
            <table class="table">
                <tr><th>Coin</th><th>Price (USD)</th><th>24h</th><th>Action</th></tr>
                <?php foreach($coins as $c):
                    $p = $prices[$c]['usd'] ?? null;
                    $chg = $prices[$c]['usd_24h_change'] ?? null;
                ?>
                <tr>
                    <td><?=htmlspecialchars(ucfirst($c))?></td>
                    <td><?php if($p) echo '$'.number_format($p,2); else echo 'N/A' ?></td>
                    <td><?php if($chg) echo ( $chg>=0?'<span style="color:#3ce27a">+':'<span style="color:#ff5c7a">').number_format($chg,2).'%</span>'; else echo 'N/A' ?></td>
                    <td>
                        <form method="post" style="display:inline-block">
                            <input type="hidden" name="coin" value="<?=$c?>">
                            <input type="number" step="0.00000001" name="amount" placeholder="amount" style="width:100px">
                            <button name="action" value="buy" type="submit">Buy</button>
                            <button name="action" value="sell" type="submit">Sell</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        <div style="margin-top:12px"><a class="link" href="index.php">Back</a></div>
    </div>
</div>
</body>
</html>