<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'Banka Hesapları – ' . ayar('site_adi');
$meta_desc    = 'Ödeme yapabileceğiniz banka hesap bilgileri.';
$sayfa_baslik = 'Banka Hesapları';

$bankalar = $pdo->query("SELECT * FROM banka_hesaplari WHERE durum=1 ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Ödeme</div>
  <h1 class="page-hero-title">Banka <em>Hesapları</em></h1>
  <p class="page-hero-sub">EFT veya havale ile ödeme yapabilirsiniz.</p>
</div>

<section style="padding:64px 48px;background:var(--cream);">
  <div class="banka-grid">
    <?php foreach ($bankalar as $b): ?>
    <div class="banka-card">
      <div class="banka-name"><?= htmlspecialchars($b['banka_adi']) ?></div>
      <?php if ($b['hesap_sahibi']): ?>
      <div class="banka-field">Hesap Sahibi: <strong><?= htmlspecialchars($b['hesap_sahibi']) ?></strong></div>
      <?php endif; ?>
      <?php if ($b['sube']): ?>
      <div class="banka-field">Şube: <?= htmlspecialchars($b['sube']) ?></div>
      <?php endif; ?>
      <?php if ($b['hesap_no']): ?>
      <div class="banka-field">Hesap No: <?= htmlspecialchars($b['hesap_no']) ?></div>
      <?php endif; ?>
      <?php if ($b['iban']): ?>
      <div class="banka-field">IBAN</div>
      <div class="banka-iban"><?= htmlspecialchars($b['iban']) ?></div>
      <button class="banka-copy" type="button">Kopyala</button>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if (empty($bankalar)): ?>
  <p style="text-align:center;color:var(--muted);padding:48px;">Henüz banka hesabı eklenmemiş.</p>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
