<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'Sık Sorulan Sorular – ' . ayar('site_adi');
$meta_desc    = 'Merak ettiğiniz her şey burada.';
$sayfa_baslik = 'SSS';

$sssler = $pdo->query("SELECT * FROM sss WHERE durum=1 ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Yardım</div>
  <h1 class="page-hero-title">Sık Sorulan <em>Sorular</em></h1>
  <p class="page-hero-sub">Aklınızdaki soruların cevaplarını burada bulabilirsiniz.</p>
</div>

<section style="padding:80px 48px;background:var(--cream);">
  <div class="sss-list">
    <?php foreach ($sssler as $s): ?>
    <div class="sss-item">
      <div class="sss-q">
        <?= htmlspecialchars($s['soru']) ?>
        <em class="sss-icon">+</em>
      </div>
      <div class="sss-a"><?= $s['cevap'] ?></div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($sssler)): ?>
    <p style="text-align:center;color:var(--muted);font-size:15px;padding:40px 0;">Henüz soru eklenmemiş.</p>
    <?php endif; ?>
  </div>

  <div style="text-align:center;margin-top:64px;padding:48px;background:var(--warm);">
    <div class="section-tag" style="margin-bottom:12px;">Cevap Bulamadınız mı?</div>
    <h3 style="font-family:var(--font-serif);font-size:1.8rem;font-weight:300;color:var(--dark);margin-bottom:16px;">Doğrudan bize ulaşın</h3>
    <a href="<?= SITE_URL ?>/iletisim" class="btn-primary">İletişime Geç →</a>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
