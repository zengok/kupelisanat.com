<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM urun_kategorileri WHERE slug=? AND durum=1");
$stmt->execute([$slug]);
$kat = $stmt->fetch();
if (!$kat) { header('Location: ' . SITE_URL . '/koleksiyon'); exit; }

$meta_title   = htmlspecialchars($kat['baslik']) . ' – Koleksiyon – ' . ayar('site_adi');
$meta_desc    = htmlspecialchars($kat['baslik']) . ' kategorisindeki özgün sanat eserleri.';
$sayfa_baslik = $kat['baslik'];

$stmt2 = $pdo->prepare("SELECT u.*, k.baslik as kat_ad FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.durum=1 AND u.kategori_id=? ORDER BY u.sira ASC, u.id ASC");
$stmt2->execute([$kat['id']]);
$urunler = $stmt2->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Koleksiyon</div>
  <h1 class="page-hero-title"><?= htmlspecialchars($kat['baslik']) ?></h1>
  <p class="page-hero-sub"><?= count($urunler) ?> eser</p>
</div>

<section style="padding:64px 48px;background:var(--warm);">
  <div class="urunler-grid">
    <?php foreach ($urunler as $u): ?>
    <?php $src = $u['gorsel'] ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']) : ''; ?>
    <a href="<?= SITE_URL ?>/urun/<?= htmlspecialchars($u['slug']) ?>" class="urun-card" style="text-decoration:none;">
      <?php if ($src): ?>
      <img src="<?= $src ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" loading="lazy">
      <?php else: ?>
      <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sienna),var(--dark));"></div>
      <?php endif; ?>
      <div class="urun-overlay">
        <div class="urun-cat"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
        <div class="urun-title"><?= htmlspecialchars($u['baslik']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
    <?php if (empty($urunler)): ?>
    <div style="grid-column:1/-1;text-align:center;padding:64px;color:var(--muted);">Bu kategoride henüz eser yok.</div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
