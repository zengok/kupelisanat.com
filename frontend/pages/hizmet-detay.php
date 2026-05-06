<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: ' . SITE_URL . '/hizmetler'); exit; }
$stmt = $pdo->prepare("SELECT * FROM hizmetler WHERE slug=? AND durum=1");
$stmt->execute([$slug]);
$h = $stmt->fetch();
if (!$h) { header('Location: ' . SITE_URL . '/hizmetler'); exit; }

$meta_title   = htmlspecialchars($h['baslik']) . ' – ' . ayar('site_adi');
$meta_desc    = mb_substr(strip_tags($h['meta_desc'] ?: $h['ozet'] ?: $h['icerik'] ?? ''), 0, 160);
$sayfa_baslik = $h['baslik'];

$diger = $pdo->query("SELECT baslik,slug FROM hizmetler WHERE durum=1 ORDER BY sira ASC LIMIT 8")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Hizmetler</div>
  <h1 class="page-hero-title"><?= htmlspecialchars($h['baslik']) ?></h1>
  <?php if (!empty($h['ozet'])): ?>
  <p class="page-hero-sub"><?= htmlspecialchars(mb_substr(strip_tags($h['ozet']), 0, 180)) ?></p>
  <?php endif; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:48px;padding:64px 48px;max-width:1280px;margin:0 auto;">

  <!-- Sol: İçerik -->
  <div>
    <?php if (!empty($h['gorsel'])): ?>
    <div style="aspect-ratio:16/9;overflow:hidden;margin-bottom:40px;background:var(--warm);">
      <img src="<?= SITE_URL ?>/trex/assets/img/hizmetler/<?= htmlspecialchars($h['gorsel']) ?>"
           alt="<?= htmlspecialchars($h['baslik']) ?>"
           style="width:100%;height:100%;object-fit:cover;">
    </div>
    <?php endif; ?>

    <?php if (!empty($h['icerik'])): ?>
    <div class="prose"><?= $h['icerik'] ?></div>
    <?php elseif (!empty($h['ozet'])): ?>
    <p style="font-size:1.05rem;color:var(--muted);font-weight:300;line-height:1.8;"><?= nl2br(htmlspecialchars($h['ozet'])) ?></p>
    <?php else: ?>
    <p style="color:var(--muted);font-weight:300;">Bu hizmet hakkında detaylı bilgi almak için bizimle iletişime geçin.</p>
    <?php endif; ?>

    <div style="margin-top:40px;display:flex;gap:12px;flex-wrap:wrap;">
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary">Teklif Al →</a>
      <a href="<?= SITE_URL ?>/hizmetler" class="btn-outline">← Tüm Hizmetler</a>
    </div>
  </div>

  <!-- Sağ: Sidebar -->
  <div>
    <!-- Diğer Hizmetler -->
    <div style="background:var(--warm);padding:32px;margin-bottom:24px;">
      <div class="section-tag" style="margin-bottom:16px;">Diğer Hizmetler</div>
      <?php foreach ($diger as $d): ?>
      <?php if ($d['slug'] !== $slug): ?>
      <a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($d['slug']) ?>"
         style="display:block;padding:12px 0;border-bottom:1px solid rgba(61,43,31,0.1);font-size:14px;font-weight:300;color:var(--dark);text-decoration:none;transition:color .3s;"
         onmouseover="this.style.color='var(--sienna)'" onmouseout="this.style.color='var(--dark)'">
        <?= htmlspecialchars($d['baslik']) ?> →
      </a>
      <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <!-- Teklif Kutusu -->
    <div style="background:var(--sienna);padding:32px;">
      <div class="section-tag" style="color:rgba(253,250,246,0.6);margin-bottom:12px;">Hızlı İletişim</div>
      <p style="font-size:14px;color:rgba(253,250,246,0.85);font-weight:300;line-height:1.6;margin-bottom:20px;">
        <strong style="font-weight:400;"><?= htmlspecialchars($h['baslik']) ?></strong> hizmeti hakkında<br>ücretsiz teklif alın.
      </p>
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary" style="display:inline-block;background:var(--cream);color:var(--dark);">Teklif Al →</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
