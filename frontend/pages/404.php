<?php
if (!defined('SITE_URL')) require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = '404 – Sayfa Bulunamadı – ' . ayar('site_adi');
$sayfa_baslik = '404';
http_response_code(404);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-hero" style="min-height:70vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
  <div style="font-family:var(--font-serif);font-size:8rem;font-weight:300;color:rgba(245,240,234,0.15);line-height:1;margin-bottom:-20px;">404</div>
  <div class="section-tag page-hero-tag">Hata</div>
  <h1 class="page-hero-title">Sayfa <em>Bulunamadı</em></h1>
  <p class="page-hero-sub">Aradığınız sayfa taşınmış veya silinmiş olabilir.</p>
  <div style="margin-top:32px;display:flex;gap:16px;">
    <a href="<?= SITE_URL ?>/" class="btn-primary">Ana Sayfaya Dön</a>
    <a href="<?= SITE_URL ?>/iletisim" class="btn-outline" style="color:var(--cream);border-color:rgba(245,240,234,0.3);">İletişim</a>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
