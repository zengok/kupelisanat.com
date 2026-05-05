<?php
// trex/includes/header.php — Admin Panel Üst Menü & Kenar Çubuğu
$_ayar     = tumAyarlar();
$_siteRenk = $_ayar['site_renk'] ?? '#90C8B4';
$_siteAdi  = $_ayar['site_adi']  ?? 'Küpeli Sanat';
$_okunmamis = okunmamisMesaj();
$_yeniRandevu = yeniRandevu();
$_adminAdi  = $_SESSION['admin_kullanici'] ?? 'Admin';

$currentFile = basename($_SERVER['PHP_SELF']);
function isActive(string $file): string {
    global $currentFile;
    return $currentFile === $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($sayfa_baslik) ? htmlspecialchars($sayfa_baslik) . ' — ' : '' ?>Yönetim Paneli</title>

<!-- Bootstrap 4 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- Select2 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css">

<style>
:root { --renk: <?= htmlspecialchars($_siteRenk) ?>; }
*{ box-sizing:border-box; }
body { font-family:'Inter',sans-serif; background:#f0f2f5; margin:0; }

/* ── SIDEBAR */
#sidebar {
    position:fixed; top:0; left:0; height:100vh; width:260px;
    background:#1a1e2e; color:#cdd0e0; z-index:1000;
    display:flex; flex-direction:column;
    transition:width .3s;
    overflow:hidden;
}
#sidebar.collapsed { width:64px; }
.sidebar-brand {
    padding:20px 18px; border-bottom:1px solid rgba(255,255,255,.06);
    display:flex; align-items:center; gap:12px; white-space:nowrap;
}
.sidebar-brand .brand-text { font-weight:700; font-size:15px; color:#fff; }
.sidebar-brand .brand-dot { width:32px; height:32px; border-radius:8px; background:var(--renk); display:flex; align-items:center; justify-content:center; font-weight:900; color:#fff; font-size:16px; flex-shrink:0; }
.sidebar-nav { flex:1; overflow-y:auto; padding:12px 0; }
.sidebar-nav::-webkit-scrollbar { width:4px; }
.sidebar-nav::-webkit-scrollbar-thumb { background:rgba(255,255,255,.15); border-radius:2px; }
.nav-section-title { font-size:10px; text-transform:uppercase; letter-spacing:1.2px; color:rgba(255,255,255,.3); padding:14px 20px 6px; white-space:nowrap; }
#sidebar.collapsed .nav-section-title { opacity:0; }
.sidebar-nav a {
    display:flex; align-items:center; gap:12px; padding:10px 20px;
    color:#cdd0e0; text-decoration:none; font-size:13.5px; white-space:nowrap;
    border-left:3px solid transparent; transition:.2s;
}
.sidebar-nav a:hover { background:rgba(255,255,255,.06); color:#fff; }
.sidebar-nav a.active { background:rgba(144,200,180,.12); color:var(--renk); border-left-color:var(--renk); }
.sidebar-nav a i { width:20px; text-align:center; font-size:14px; flex-shrink:0; }
.sidebar-nav a .nav-badge { margin-left:auto; background:#e74c3c; color:#fff; font-size:10px; padding:2px 6px; border-radius:10px; }
.sidebar-nav .nav-label { transition:opacity .3s; }
#sidebar.collapsed .nav-label { opacity:0; }

/* ── TOPBAR */
#topbar {
    position:fixed; top:0; left:260px; right:0; height:60px;
    background:#fff; border-bottom:1px solid #e8eaf0; z-index:999;
    display:flex; align-items:center; padding:0 24px;
    transition:left .3s; gap:12px;
}
#topbar.collapsed { left:64px; }
#sidebarToggle { background:none; border:none; font-size:18px; color:#444; cursor:pointer; padding:6px 8px; border-radius:6px; }
#sidebarToggle:hover { background:#f0f2f5; }
.topbar-title { font-weight:600; font-size:15px; color:#1a1e2e; margin-left:4px; }
.topbar-right { margin-left:auto; display:flex; align-items:center; gap:16px; }
.topbar-right a { color:#666; font-size:15px; text-decoration:none; }
.topbar-right a:hover { color:var(--renk); }
.topbar-avatar { width:36px; height:36px; border-radius:50%; background:var(--renk); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; cursor:pointer; }

/* ── MAIN CONTENT */
#main-content {
    margin-left:260px; margin-top:60px;
    padding:28px; min-height:calc(100vh - 60px);
    transition:margin-left .3s;
}
#main-content.collapsed { margin-left:64px; }

/* ── CARDS & UTILITIES */
.admin-card { background:#fff; border-radius:12px; box-shadow:0 1px 4px rgba(0,0,0,.06); border:1px solid #eaecf0; }
.admin-card .card-header-custom { padding:18px 22px; border-bottom:1px solid #f0f2f5; display:flex; align-items:center; justify-content:space-between; }
.admin-card .card-header-custom h5 { font-size:15px; font-weight:700; margin:0; color:#1a1e2e; }
.admin-card .card-body-custom { padding:22px; }
.btn-renk { background:var(--renk); color:#fff; border:none; }
.btn-renk:hover { filter:brightness(.92); color:#fff; }
.stat-card { border-radius:12px; padding:22px; display:flex; align-items:center; gap:16px; color:#fff; }
.stat-card .stat-icon { width:48px; height:48px; border-radius:10px; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; font-size:20px; }
.stat-card .stat-num { font-size:28px; font-weight:800; }
.stat-card .stat-label { font-size:12px; opacity:.85; }
.badge-status { padding:4px 10px; border-radius:100px; font-size:11px; font-weight:600; }
.badge-aktif { background:#d1fae5; color:#059669; }
.badge-pasif { background:#fee2e2; color:#dc2626; }
.table-img { width:48px; height:48px; border-radius:8px; object-fit:cover; background:#f0f2f5; }
</style>
<?php if (!empty($extra_css)) echo $extra_css; ?>
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-dot">K</div>
        <span class="brand-text nav-label"><?= htmlspecialchars($_siteAdi) ?></span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Genel</div>
        <a href="<?= adminUrl('dashboard.php') ?>" class="<?= isActive('dashboard.php') ?>">
            <i class="fas fa-tachometer-alt"></i><span class="nav-label">Gösterge Paneli</span>
        </a>

        <div class="nav-section-title">🤖 Yapay Zeka</div>
        <a href="<?= adminUrl('ai-asistan.php') ?>" class="<?= isActive('ai-asistan.php') ?>"
           style="<?= isActive('ai-asistan.php') ? '' : 'background:linear-gradient(90deg,rgba(99,102,241,.12),transparent);color:#a5b4fc;' ?>">
            <i class="fas fa-robot"></i><span class="nav-label">AI İçerik Asistanı</span>
        </a>

        <div class="nav-section-title">İçerik</div>
        <a href="<?= adminUrl('hizmetler.php') ?>" class="<?= isActive('hizmetler.php') ?>">
            <i class="fas fa-paint-brush"></i><span class="nav-label">Hizmetler</span>
        </a>
        <a href="<?= adminUrl('urunler.php') ?>" class="<?= isActive('urunler.php') ?>">
            <i class="fas fa-images"></i><span class="nav-label">Ürünler</span>
        </a>
        <a href="<?= adminUrl('blog.php') ?>" class="<?= isActive('blog.php') ?>">
            <i class="fas fa-newspaper"></i><span class="nav-label">Blog</span>
        </a>
        <a href="<?= adminUrl('sayfalar.php') ?>" class="<?= isActive('sayfalar.php') ?>">
            <i class="fas fa-file-alt"></i><span class="nav-label">Sayfalar</span>
        </a>
        <a href="<?= adminUrl('kategoriler.php') ?>" class="<?= isActive('kategoriler.php') ?>">
            <i class="fas fa-folder"></i><span class="nav-label">Kategoriler</span>
        </a>

        <div class="nav-section-title">Medya & Görsel</div>
        <a href="<?= adminUrl('gorsel-yonetimi.php') ?>" class="<?= isActive('gorsel-yonetimi.php') ?>">
            <i class="fas fa-photo-video"></i><span class="nav-label">Görsel Yönetimi</span>
        </a>
        <a href="<?= adminUrl('slider.php') ?>" class="<?= isActive('slider.php') ?>">
            <i class="fas fa-film"></i><span class="nav-label">Slider</span>
        </a>

        <div class="nav-section-title">Talepler</div>
        <a href="<?= adminUrl('mesajlar.php') ?>" class="<?= isActive('mesajlar.php') ?>">
            <i class="fas fa-envelope"></i><span class="nav-label">Mesajlar</span>
            <?php if ($_okunmamis > 0): ?><span class="nav-badge"><?= $_okunmamis ?></span><?php endif; ?>
        </a>
        <a href="<?= adminUrl('randevular.php') ?>" class="<?= isActive('randevular.php') ?>">
            <i class="fas fa-calendar-check"></i><span class="nav-label">Teklifler</span>
            <?php if ($_yeniRandevu > 0): ?><span class="nav-badge"><?= $_yeniRandevu ?></span><?php endif; ?>
        </a>

        <div class="nav-section-title">Tasarım</div>
        <a href="<?= adminUrl('menu-yonetimi.php') ?>" class="<?= isActive('menu-yonetimi.php') ?>">
            <i class="fas fa-bars"></i><span class="nav-label">Menü Yönetimi</span>
        </a>
        <a href="<?= adminUrl('kolay-erisim.php') ?>" class="<?= isActive('kolay-erisim.php') ?>">
            <i class="fas fa-grip-dots-vertical"></i><span class="nav-label">Kolay Erişim</span>
        </a>

        <div class="nav-section-title">Diğer</div>
        <a href="<?= adminUrl('gorusler.php') ?>" class="<?= isActive('gorusler.php') ?>">
            <i class="fas fa-star"></i><span class="nav-label">Görüşler</span>
        </a>
        <a href="<?= adminUrl('referanslar.php') ?>" class="<?= isActive('referanslar.php') ?>">
            <i class="fas fa-handshake"></i><span class="nav-label">Referanslar</span>
        </a>
        <a href="<?= adminUrl('sayaclar.php') ?>" class="<?= isActive('sayaclar.php') ?>">
            <i class="fas fa-chart-bar"></i><span class="nav-label">Sayaçlar</span>
        </a>
        <a href="<?= adminUrl('sss.php') ?>" class="<?= isActive('sss.php') ?>">
            <i class="fas fa-question-circle"></i><span class="nav-label">SSS</span>
        </a>
        <a href="<?= adminUrl('banka-hesaplari.php') ?>" class="<?= isActive('banka-hesaplari.php') ?>">
            <i class="fas fa-university"></i><span class="nav-label">Banka Hesapları</span>
        </a>

        <div class="nav-section-title">Ayarlar</div>
        <a href="<?= adminUrl('genel-ayarlar.php') ?>" class="<?= isActive('genel-ayarlar.php') ?>">
            <i class="fas fa-cog"></i><span class="nav-label">Genel Ayarlar</span>
        </a>
        <a href="<?= adminUrl('profil.php') ?>" class="<?= isActive('profil.php') ?>">
            <i class="fas fa-user-cog"></i><span class="nav-label">Profil</span>
        </a>
        <a href="<?= adminUrl('cikis.php') ?>">
            <i class="fas fa-sign-out-alt"></i><span class="nav-label">Çıkış</span>
        </a>
    </nav>
</div>

<!-- TOPBAR -->
<div id="topbar">
    <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <span class="topbar-title"><?= isset($sayfa_baslik) ? htmlspecialchars($sayfa_baslik) : 'Yönetim Paneli' ?></span>
    <div class="topbar-right">
        <a href="<?= SITE_URL ?>/" target="_blank" title="Siteyi Görüntüle"><i class="fas fa-external-link-alt"></i></a>
        <a href="<?= adminUrl('mesajlar.php') ?>" title="Mesajlar">
            <i class="fas fa-envelope"></i>
            <?php if ($_okunmamis > 0): ?><sup style="background:#e74c3c;color:#fff;font-size:9px;padding:1px 4px;border-radius:6px;"><?= $_okunmamis ?></sup><?php endif; ?>
        </a>
        <div class="topbar-avatar" title="<?= htmlspecialchars($_adminAdi) ?>"><?= strtoupper(substr($_adminAdi, 0, 1)) ?></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div id="main-content">
<?php echo flashGoster(); ?>
