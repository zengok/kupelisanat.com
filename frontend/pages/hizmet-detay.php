<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: ' . SITE_URL . '/hizmetler'); exit; }
$stmt = $pdo->prepare("SELECT * FROM hizmetler WHERE slug=? AND durum=1");
$stmt->execute([$slug]);
$h = $stmt->fetch();
if (!$h) { header('Location: ' . SITE_URL . '/hizmetler'); exit; }

$meta_title   = htmlspecialchars($h['baslik']) . ' – ' . ayar('site_adi');
$meta_desc    = mb_substr(strip_tags($h['aciklama']), 0, 160);
$sayfa_baslik = $h['baslik'];

$diger = $pdo->query("SELECT baslik,slug FROM hizmetler WHERE durum=1 ORDER BY sira ASC LIMIT 4")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Hizmetler</div>
  <h1 class="page-hero-title"><?= htmlspecialchars($h['baslik']) ?></h1>
  <?php if ($h['kisa_aciklama']): ?>
  <p class="page-hero-sub"><?= htmlspecialchars($h['kisa_aciklama']) ?></p>
  <?php endif; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:48px;padding:64px 48px;max-width:1200px;margin:0 auto;">
  <div>
    <?php if ($h['gorsel']): ?>
    <div style="aspect-ratio:16/9;overflow:hidden;margin-bottom:40px;background:var(--warm);">
      <img src="<?= SITE_URL ?>/trex/assets/img/hizmetler/<?= htmlspecialchars($h['gorsel']) ?>"
           alt="<?= htmlspecialchars($h['baslik']) ?>"
           style="width:100%;height:100%;object-fit:cover;">
    </div>
    <?php endif; ?>
    <div class="prose">
      <?= $h['aciklama'] ?>
    </div>
  </div>
  <div>
    <div style="background:var(--warm);padding:32px;margin-bottom:24px;">
      <div class="section-tag" style="margin-bottom:16px;">Diğer Hizmetler</div>
      <?php foreach ($diger as $d): ?>
      <?php if ($d['slug'] !== $slug): ?>
      <a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($d['slug']) ?>"
         style="display:block;padding:12px 0;border-bottom:1px solid rgba(61,43,31,0.1);font-size:14px;font-weight:300;color:var(--dark);transition:color .3s;"
         onmouseover="this.style.color='var(--sienna)'" onmouseout="this.style.color='var(--dark)'">
        <?= htmlspecialchars($d['baslik']) ?> →
      </a>
      <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <div style="background:var(--sienna);padding:32px;">
      <div class="section-tag" style="color:rgba(253,250,246,0.6);margin-bottom:12px;">Hızlı İletişim</div>
      <p style="font-size:14px;color:rgba(253,250,246,0.8);font-weight:300;margin-bottom:20px;">Bu hizmet hakkında teklif almak ister misiniz?</p>
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary" style="display:inline-block;">Teklif Al →</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
