<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';

// Zaten giriş yapmışsa dashboard'a yönlendir
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . SITE_URL . '/trex/dashboard.php');
    exit;
}

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici = trim($_POST['kullanici'] ?? '');
    $sifre     = $_POST['sifre'] ?? '';

    if ($kullanici && $sifre) {
        $stmt = $pdo->prepare("SELECT id, kullanici, sifre, ad_soyad FROM admin WHERE kullanici = ? LIMIT 1");
        $stmt->execute([$kullanici]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($sifre, $admin['sifre'])) {
            $_SESSION['admin_id']        = $admin['id'];
            $_SESSION['admin_kullanici'] = $admin['kullanici'];
            $_SESSION['admin_adi']       = $admin['ad_soyad'];

            // Son giriş güncelle
            $pdo->prepare("UPDATE admin SET son_giris = NOW() WHERE id = ?")->execute([$admin['id']]);

            $sid = session_id();
            session_write_close();
            header('Location: ' . SITE_URL . '/trex/dashboard.php?' . session_name() . '=' . $sid);
            exit;
        } else {
            $hata = 'Kullanıcı adı veya şifre hatalı.';
        }
    } else {
        $hata = 'Lütfen tüm alanları doldurun.';
    }
}

$_ayar    = tumAyarlar();
$siteAdi  = $_ayar['site_adi']  ?? 'Küpeli Sanat';
$siteRenk = $_ayar['site_renk'] ?? '#90C8B4';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yönetim Girişi — <?= htmlspecialchars($siteAdi) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root { --renk: <?= htmlspecialchars($siteRenk) ?>; }
*{ box-sizing:border-box; }
body { margin:0; font-family:'Inter',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center;
    background: linear-gradient(135deg, #1a1e2e 0%, #2d3250 50%, #1a1e2e 100%); }
.login-card {
    width:100%; max-width:420px; background:#fff; border-radius:20px;
    box-shadow:0 24px 80px rgba(0,0,0,.3); overflow:hidden;
}
.login-header {
    background:var(--renk); padding:36px 40px 28px;
    text-align:center; color:#fff;
}
.login-header .login-logo {
    width:60px; height:60px; border-radius:16px; background:rgba(255,255,255,.2);
    display:flex; align-items:center; justify-content:center;
    font-size:28px; font-weight:900; margin:0 auto 14px;
}
.login-header h1 { font-size:20px; font-weight:700; margin:0 0 4px; }
.login-header p  { font-size:12.5px; opacity:.8; margin:0; }
.login-body { padding:32px 40px 36px; }
.form-group label { font-size:13px; font-weight:600; color:#444; margin-bottom:6px; }
.form-control {
    border-radius:10px; border:1.5px solid #e0e4ea; padding:11px 14px;
    font-size:14px; transition:.2s;
}
.form-control:focus { border-color:var(--renk); box-shadow:0 0 0 3px rgba(144,200,180,.15); }
.input-group .form-control { border-right:0; }
.input-group .input-group-text {
    background:#fff; border:1.5px solid #e0e4ea; border-left:0;
    border-radius:0 10px 10px 0; cursor:pointer; color:#999;
}
.btn-login {
    width:100%; padding:13px; border-radius:10px; font-weight:700;
    font-size:15px; border:none; background:var(--renk); color:#fff; margin-top:8px;
    transition:.2s;
}
.btn-login:hover { filter:brightness(.92); }
.alert-danger { border-radius:10px; font-size:13.5px; }
.back-link { text-align:center; margin-top:18px; }
.back-link a { font-size:13px; color:#999; text-decoration:none; }
.back-link a:hover { color:var(--renk); }
</style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="login-logo">K</div>
        <h1><?= htmlspecialchars($siteAdi) ?></h1>
        <p>Yönetim Paneli</p>
    </div>
    <div class="login-body">
        <?php if ($hata): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                    <input type="text" name="kullanici" class="form-control" placeholder="Kullanıcı adı" value="<?= htmlspecialchars($_POST['kullanici'] ?? '') ?>" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <div class="input-group">
                    <input type="password" name="sifre" id="sifreField" class="form-control" placeholder="Şifre" required>
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="toggleSifre()"><i class="fas fa-eye" id="sifreIcon"></i></span>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt mr-2"></i>Giriş Yap</button>
        </form>
        <div class="back-link"><a href="<?= SITE_URL ?>/" target="_blank"><i class="fas fa-external-link-alt mr-1"></i>Siteye Dön</a></div>
    </div>
</div>
<script>
function toggleSifre(){
    var f = document.getElementById('sifreField');
    var i = document.getElementById('sifreIcon');
    if(f.type==='password'){ f.type='text'; i.classList.replace('fa-eye','fa-eye-slash'); }
    else { f.type='password'; i.classList.replace('fa-eye-slash','fa-eye'); }
}
</script>
</body>
</html>
