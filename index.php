<?php
// index.php
include_once 'helpers.php';
$token = ensure_session($conn);
$session = get_session_row($conn, $token);

// quick values
$name = htmlspecialchars($session['name'] ?? 'Guest');
$balance = number_format((float)($session['balance'] ?? 0),8,'.','');
$points = intval($session['points'] ?? 0);
$theme = $session['theme'] ?? 'purple';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>IsaacPay — Dashboard</title>

<!-- Inline CSS (PalmPay-inspired purple theme) -->
<style>
:root {
    --accent: #6f42c1;
    --accent-2: #5a32a3;
    --bg: #0b0f1a;
    --card: #0f1724;
    --muted: #9fb3c6;
    --success: #2dd4bf;
}
body { margin:0; font-family: Arial, sans-serif; background: linear-gradient(180deg,#05060a 0%, #071226 100%); color:#eaf6ff; padding:18px; }
.container { max-width:1100px; margin:auto; }
.header { display:flex; justify-content:space-between; align-items:center; gap:12px; }
.brand { display:flex; gap:12px; align-items:center; }
.brand .logo { width:56px; height:56px; background:var(--accent); border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:800; color:white; font-size:20px; box-shadow:0 6px 18px rgba(111,66,193,0.15);}
.brand h1 { margin:0; font-size:20px; }
.user { text-align:right; }
.card { background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); padding:18px; border-radius:12px; border:1px solid rgba(255,255,255,0.03); margin-top:16px; }
.grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; margin-top:12px; }
.col { grid-column: span 1; }
.balance { font-size:28px; font-weight:800; color:#fff; }
.small { color:var(--muted); font-size:13px; margin-top:6px; }
.actions { display:flex; gap:10px; margin-top:12px; flex-wrap:wrap; }
.btn { padding:10px 14px; background:var(--accent); border:none; color:white; border-radius:8px; cursor:pointer; font-weight:700; }
.btn.alt { background:transparent; border:1px solid rgba(255,255,255,0.06); color:#d6e9ff; }
.quick { display:flex; gap:10px; margin-top:12px; }
.quick .q { background:#081122; padding:12px; border-radius:8px; width:100%; text-align:center; }
.nav { margin-top:12px; display:flex; gap:8px; flex-wrap:wrap; }
.nav a { display:inline-block; padding:10px 12px; background:#07112a; color:#cfefff; border-radius:8px; text-decoration:none; border:1px solid rgba(255,255,255,0.02); }
.footer { margin-top:18px; color:var(--muted); font-size:13px; text-align:center; }
@media(max-width:900px){ .grid{ grid-template-columns:1fr; } .brand h1{ display:none } }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="brand">
            <div class="logo">IA</div>
            <div>
                <h1>IsaacPay</h1>
                <div class="small">PalmPay-inspired web wallet for Isaac Arch</div>
            </div>
        </div>

        <div class="user">
            <div style="font-weight:700"><?= $name ?></div>
            <div class="small">Points: <?= $points ?> • Theme: <?= htmlspecialchars($theme) ?></div>
        </div>
    </div>

    <div class="card">
        <div class="grid">
            <div class="col">
                <div class="small">Wallet Balance</div>
                <div class="balance" id="balanceDisplay"><?= $balance ?> COIN</div>
                <div class="small">Available balance for spending and withdraw</div>
                <div class="actions">
                    <a class="btn" href="wallet.php">Deposit</a>
                    <a class="btn alt" href="withdraw.php">Withdraw</a>
                </div>
            </div>

            <div class="col">
                <div class="small">Quick Actions</div>
                <div class="quick">
                    <div class="q">
                        <div style="font-weight:700" id="q-total">0</div>
                        <div class="small">Transactions</div>
                    </div>
                    <div class="q">
                        <div style="font-weight:700" id="q-deposits">0</div>
                        <div class="small">Deposits</div>
                    </div>
                    <div class="q">
                        <div style="font-weight:700" id="q-withdraws">0</div>
                        <div class="small">Withdraws</div>
                    </div>
                </div>

                <div class="nav">
                    <a href="crypto.php">Crypto</a>
                    <a href="bills.php">Pay Bills</a>
                    <a href="virtualcard.php">Virtual Card</a>
                    <a href="transactions.php">Transactions</a>
                    <a href="profile.php">Profile</a>
                    <a href="settings.php">Settings</a>
                </div>
            </div>

            <div class="col">
                <div class="small">Rewards</div>
                <div style="font-weight:800; font-size:20px; margin-top:6px; color:var(--success)"><?= $points ?> pts</div>
                <div class="small">Earn points on deposits and payments</div>
                <div style="margin-top:10px">
                    <button class="btn" onclick="earnSample()">Earn 10 pts</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div style="font-weight:700">Recent activity</div>
                <div class="small">Latest transactions performed in this session</div>
            </div>
            <div><a href="transactions.php" class="btn alt">View All</a></div>
        </div>

        <div id="recentList" style="margin-top:12px;"></div>
    </div>

    <div class="footer">IsaacPay — Demo fintech website for Isaac Arch. This is a simulated environment for demos only.</div>
</div>

<!-- Inline JS to load recent transactions and counts -->
<script>
async function fetchAPI(url, data=null) {
    const opts = data ? { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)} : {};
    const res = await fetch(url, opts);
    return res.json();
}

async function loadSummary() {
    const r = await fetchAPI('tx_summary.php');
    if (r && r.success) {
        document.getElementById('q-total').innerText = r.total;
        document.getElementById('q-deposits').innerText = r.deposits;
        document.getElementById('q-withdraws').innerText = r.withdraws;
        document.getElementById('balanceDisplay').innerText = parseFloat(r.balance).toFixed(8) + ' COIN';
        // recent
        const list = document.getElementById('recentList');
        list.innerHTML = '';
        if (r.recent && r.recent.length) {
            r.recent.forEach(it => {
                const d = document.createElement('div');
                d.style.padding = '10px';
                d.style.borderBottom = '1px dashed rgba(255,255,255,0.03)';
                d.innerHTML = '<div style="font-weight:700">'+it.type.toUpperCase()+' • $'+parseFloat(it.amount).toFixed(8)+'</div><div class="small">'+it.details+' • '+it.created_at+'</div>';
                list.appendChild(d);
            });
        } else {
            list.innerHTML = '<div class="small">No recent transactions</div>';
        }
    }
}

async function earnSample() {
    const r = await fetchAPI('earn_points.php', { points: 10 });
    if (r && r.success) {
        alert('You earned 10 points');
        loadSummary();
    }
}

window.onload = loadSummary;
</script>

</body>
</html>