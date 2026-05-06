<?php
require_once __DIR__ . '/../../trex/config/db.php';
$referanslar = $pdo->query("SELECT * FROM referanslar WHERE durum=1 ORDER BY sira ASC")->fetchAll();
$meta_title  = 'Referanslar – ' . ayar('site_adi');
$meta_desc   = 'Küpeli Sanat ile çalışan mekan ve projeler.';
$sayfa_baslik = 'Referanslar';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Referanslar</div>
  <h1 class="page-hero-title">Birlikte Çalıştığımız <em>Mekanlar</em></h1>
  <p class="page-hero-sub"><?= count($referanslar) ?> referans</p>
</div>

<section style="padding:64px 48px;background:var(--warm);">
  <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;max-width:1100px;margin:0 auto;">
    <?php foreach ($referanslar as $r):
      $logo = $r['logo'] ?? $r['gorsel'] ?? '';
    ?>
    <div style="background:#fff;padding:28px 36px;min-width:160px;text-align:center;box-shadow:0 2px 12px rgba(0,0,0,0.07);transition:transform .2s,box-shadow .2s;"
         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.13)'"
         onmouseout="this.style.transform='';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.07)'"
         <?= !empty($r['link']) ? 'onclick="window.open(\''.htmlspecialchars($r['link']).'\',\'_blank\')" style="cursor:pointer;background:#fff;padding:28px 36px;min-width:160px;text-align:center;"' : '' ?>>
      <?php if ($logo): ?>
      <img src="<?= SITE_URL ?>/trex/assets/img/referanslar/<?= htmlspecialchars($logo) ?>"
           alt="<?= htmlspecialchars($r['baslik']) ?>"
           style="max-height:60px;max-width:140px;object-fit:contain;">
      <?php else: ?>
      <div style="font-size:0.9rem;font-weight:400;color:var(--dark);"><?= htmlspecialchars($r['baslik']) ?></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (empty($referanslar)): ?>
    <p style="color:var(--muted);text-align:center;padding:48px;">Henüz referans eklenmemiş.</p>
    <?php endif; ?>
  </div>
  <div style="text-align:center;margin-top:56px;">
    <a href="<?= SITE_URL ?>/#siparis" class="btn-primary">Siz de Referansımız Olun →</a>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
