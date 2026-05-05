<?php
// ── Frontend Header ─────────────────────────────────────────────
if (!defined('SITE_URL')) {
    require_once __DIR__ . '/../../trex/config/db.php';
}

$_meta_title       = $meta_title       ?? ayar('site_adi');
$_meta_desc        = $meta_desc        ?? ayar('meta_aciklama');
$_meta_keywords    = $meta_keywords    ?? ayar('meta_anahtar');
$_meta_og_image    = $meta_og_image    ?? (SITE_URL . '/trex/assets/img/' . ayar('og_gorsel'));
$_sayfa_baslik     = $sayfa_baslik     ?? '';

// Menü çek
function menuCek(PDO $pdo, int $ustId = 0): array {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE ust_id=? AND durum=1 ORDER BY sira ASC, id ASC");
    $stmt->execute([$ustId]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['children'] = menuCek($pdo, $row['id']);
    }
    return $rows;
}
$menuItems = menuCek($pdo, 0);
$wa_tel    = ayar('whatsapp') ?: ayar('telefon');
$wa_link   = 'https://api.whatsapp.com/send/?phone=90' . preg_replace('/\D/','',$wa_tel);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($_meta_desc) ?>">
  <meta name="keywords"    content="<?= htmlspecialchars($_meta_keywords) ?>">

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($_meta_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($_meta_desc) ?>">
  <meta property="og:image"       content="<?= htmlspecialchars($_meta_og_image) ?>">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="<?= htmlspecialchars(SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">

  <title><?= htmlspecialchars($_meta_title) ?></title>

  <!-- Favicon -->
  <?php $favicon = ayar('favicon'); if ($favicon): ?>
  <link rel="icon" href="<?= SITE_URL ?>/trex/assets/img/<?= htmlspecialchars($favicon) ?>">
  <?php endif; ?>

  <!-- Google Fonts: Cormorant Garamond + Jost -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">

  <!-- Main CSS -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/frontend/css/gallery.css">

  <?php if (!empty($extra_css)) echo $extra_css; ?>
</head>
<body>

<!-- ═══ NAVIGATION ══════════════════════════════════════════════ -->
<nav id="mainNav">
  <!-- Logo -->
  <a href="<?= SITE_URL ?>/" class="nav-logo">
    <?php $logo = ayar('logo'); ?>
    <?php if ($logo): ?>
      <img src="<?= SITE_URL ?>/trex/assets/img/<?= htmlspecialchars($logo) ?>"
           alt="<?= htmlspecialchars(ayar('site_adi')) ?>"
           style="height:36px;width:auto;object-fit:contain;">
    <?php else: ?>
      <?= htmlspecialchars(ayar('site_adi') ?: 'Küpeli Sanat') ?>
      <span><?= htmlspecialchars(ayar('site_slogan') ?: 'Yaşam Alanlarına Dokunuşlar') ?></span>
    <?php endif; ?>
  </a>

  <!-- Desktop links -->
  <div class="nav-links">
    <?php foreach ($menuItems as $item): ?>
    <?php if (empty($item['children'])): ?>
      <a href="<?= htmlspecialchars($item['link']) ?>"><?= htmlspecialchars($item['baslik']) ?></a>
    <?php else: ?>
      <a href="<?= htmlspecialchars($item['link']) ?>"><?= htmlspecialchars($item['baslik']) ?></a>
    <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <!-- Actions -->
  <div class="nav-actions">
    <button class="lang-btn" id="langBtn" onclick="toggleLang()" title="Dili değiştir">EN</button>
    <a href="#siparis" class="nav-cta">Teklif Al</a>
    <button class="hamburger" onclick="toggleMenu()" aria-label="Menüyü aç">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ═══ MOBILE MENU ══════════════════════════════════════════════ -->
<div id="mobileMenu">
  <button class="mobile-close" onclick="closeMenu()" aria-label="Menüyü kapat">✕</button>

  <nav class="mobile-links">
    <?php foreach ($menuItems as $item): ?>
    <a href="<?= htmlspecialchars($item['link']) ?>" onclick="closeMenu()"><?= htmlspecialchars($item['baslik']) ?></a>
    <?php endforeach; ?>
  </nav>

  <div class="mobile-actions">
    <a href="#siparis" class="btn-primary" onclick="closeMenu()">Teklif Al</a>
    <a href="<?= $wa_link ?>" target="_blank" class="btn-outline" style="color:var(--cream);border-color:rgba(245,240,234,0.25);">WhatsApp</a>
  </div>

  <div style="margin-top:24px;">
    <button class="lang-btn" id="langBtnMobile" onclick="toggleLang()" style="color:rgba(245,240,234,0.6);border-color:rgba(245,240,234,0.2);">EN</button>
  </div>
</div>

<!-- ═══ PAGE CONTENT BEGINS ══════════════════════════════════════ -->
