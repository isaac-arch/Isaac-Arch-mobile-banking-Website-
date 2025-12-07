<?php
// profile.php
include_once 'helpers.php';
$token = ensure_session($conn);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $up = $conn->prepare("UPDATE sessions SET name = ? WHERE session_token = ?");
        $up->bind_param('ss', $name, $token);
        $up->execute();
        $up->close();
        $msg = 'Name updated';
    }
    // avatar upload
    if (!empty($_FILES['avatar']['name'])) {
        $dir = __DIR__ . '/uploads';
        if (!is_dir($dir)) mkdir($dir,0755,true);
        $tmp = $_FILES['avatar']['tmp_name'];
        $fname = 'avatar_'.$token.'_'.time().'.jpg';
        $path = $dir . '/' . $fname;
        if (move_uploaded_file($tmp, $path)) {
            $url = 'uploads/'.$fname;
            $up = $conn->prepare("UPDATE sessions SET avatar = ? WHERE session_token = ?");
            $up->bind_param('ss', $url, $token);
            $up->execute();
            $up->close();
            $msg .= ' Avatar uploaded';
        } else $msg .= ' Avatar upload failed';
    }
}
$session = get_session_row($conn,$token);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Profile - IsaacPay</title>
<style>
body{font-family:Arial;background:#071726;color:#e8f7ff;padding:18px}
.wrap{max-width:700px;margin:auto}
.card{background:#071a2a;padding:16px;border-radius:10px;margin-top:12px}
input{padding:10px;border-radius:6px;border:1px solid #123;background:#071a26;color:#fff;width:100%}
button{padding:10px;border-radius:6px;border:none;background:#6f42c1;color:#fff;cursor:pointer}
.small{color:#9fb3c6}
.avatar{width:90px;height:90px;border-radius:12px;object-fit:cover;background:#123}
</style>
</head>
<body>
<div class="wrap">
    <h2>Profile</h2>
    <?php if($msg): ?><div style="padding:8px;background:#12343a;border-radius:6px;margin-bottom:8px;"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <div class="card">
        <div style="display:flex;gap:12px;align-items:center">
            <div>
                <?php if($session['avatar']): ?>
                    <img src="<?=htmlspecialchars($session['avatar'])?>" class="avatar">
                <?php else: ?>
                    <div class="avatar"></div>
                <?php endif; ?>
            </div>
            <div style="flex:1">
                <form method="post" enctype="multipart/form-data">
                    <label class="small">Display name</label>
                    <input type="text" name="name" value="<?=htmlspecialchars($session['name'])?>">
                    <label class="small" style="margin-top:8px">Upload avatar</label>
                    <input type="file" name="avatar" accept="image/*">
                    <div style="margin-top:8px"><button type="submit">Save Profile</button> <a href="index.php" style="color:#9fe6ff;margin-left:10px">Back</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>