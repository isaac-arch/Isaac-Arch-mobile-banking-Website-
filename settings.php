<?php
// settings.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'] ?? 'purple';
    $up = $conn->prepare("UPDATE sessions SET theme = ? WHERE session_token = ?");
    $up->bind_param('ss', $theme, $token);
    $up->execute();
    $up->close();
    $msg = 'Theme updated';
}
$session = get_session_row($conn,$token);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Settings - IsaacPay</title>
<style>
body{font-family:Arial;background:#071726;color:#e8f7ff;padding:18px}
.wrap{max-width:700px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;margin-top:12px}
button{padding:10px;border-radius:6px;border:none;background:#6f42c1;color:#fff;cursor:pointer}
select{padding:10px;border-radius:6px;border:1px solid #123;background:#071a26;color:#fff}
</style>
</head>
<body>
<div class="wrap">
    <h2>Settings</h2>
    <?php if($msg): ?><div style="padding:8px;background:#12343a;border-radius:6px;margin-bottom:8px;"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <div class="card">
        <form method="post">
            <label>Theme</label>
            <select name="theme">
                <option value="purple" <?= $session['theme']=='purple'?'selected':'' ?>>Purple</option>
                <option value="blue" <?= $session['theme']=='blue'?'selected':'' ?>>Blue</option>
                <option value="green" <?= $session['theme']=='green'?'selected':'' ?>>Green</option>
            </select>
            <div style="margin-top:12px"><button type="submit">Save Settings</button> <a href="index.php" style="color:#9fe6ff;margin-left:10px">Back</a></div>
        </form>
    </div>
</div>
</body>
</html>