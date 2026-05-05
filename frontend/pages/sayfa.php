<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: ' . SITE_URL . '/'); exit; }

$stmt = $pdo->prepare("SELECT * FROM sayfalar WHERE slug=? AND durum=1");
$stmt->execute([$slug]);
$sayfa = $stmt->fetch();
if (!$sayfa) { header('HTTP/1.0 404 Not Found'); include __DIR__ . '/404.php'; exit; }

$meta_title    = htmlspecialchars($sayfa['baslik']) . ' – ' . ayar('site_adi');
$meta_desc     = mb_substr(strip_tags($sayfa['icerik']), 0, 160);
$meta_og_image = $sayfa['gorsel'] ? SITE_URL.'/trex/assets/img/sayfalar/'.htmlspecialchars($sayfa['gorsel']) : '';
$sayfa_baslik  = $sayfa['baslik'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <?php if ($sayfa['gorsel']): ?>
  <div style="position:absolute;inset:0;overflow:hidden;z-index:0;">
    <img src="<?= SITE_URL ?>/trex/assets/img/sayfalar/<?= htmlspecialchars($sayfa['gorsel']) ?>"
         alt="" style="width:100%;height:100%;object-fit:cover;opacity:0.2;">
  </div>
  <?php endif; ?>
  <div style="position:relative;z-index:1;">
    <div class="section-tag page-hero-tag"><?= htmlspecialchars(ayar('site_adi')) ?></div>
    <h1 class="page-hero-title"><?= htmlspecialchars($sayfa['baslik']) ?></h1>
  </div>
</div>

<div class="page-content">
  <div class="prose">
    <?= $sayfa['icerik'] ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
