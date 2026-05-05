<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title    = 'Hizmetler – ' . ayar('site_adi');
$meta_desc     = 'Duvar resmi, çocuk odası, klinik tasarımı ve daha fazlası.';
$sayfa_baslik  = 'Hizmetler';

$hizmetler = $pdo->query("SELECT * FROM hizmetler WHERE durum=1 ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Hizmetler</div>
  <h1 class="page-hero-title">Neler <em>Yapıyoruz</em></h1>
  <p class="page-hero-sub">Her mekan, her yüzey, her hayal — size özel sanatsal çözümler.</p>
</div>

<section style="padding:64px 48px;background:var(--cream);">
  <div class="hizmetler-grid" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));">
    <?php
    $icons = ['✦','◎','⬡','◇','△','○','◈','◆'];
    foreach ($hizmetler as $i => $h): ?>
    <div class="hizmet-card reveal">
      <div class="hizmet-icon"><?= $icons[$i % count($icons)] ?></div>
      <h2 class="hizmet-title"><?= htmlspecialchars($h['baslik']) ?></h2>
      <p class="hizmet-desc"><?= htmlspecialchars(mb_substr(strip_tags($h['ozet'] ?: $h['icerik']), 0, 140)) ?>…</p>
      <a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($h['slug']) ?>" class="hizmet-link">Detaylı Bilgi <span>→</span></a>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
