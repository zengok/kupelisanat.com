<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'Teklif Al – ' . ayar('site_adi');
$meta_desc    = 'Projeniz için ücretsiz teklif alın.';
$sayfa_baslik = 'Teklif Al';

$hizmetler = $pdo->query("SELECT baslik FROM hizmetler WHERE durum=1 ORDER BY sira ASC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Teklif</div>
  <h1 class="page-hero-title">Ücretsiz <em>Teklif Alın</em></h1>
  <p class="page-hero-sub">Projenizi anlatın, en kısa sürede size dönelim.</p>
</div>

<section style="background:var(--sienna);padding:80px 48px;">
  <div class="contact-grid">
    <div class="contact-info reveal">
      <div class="section-tag" style="color:rgba(253,250,246,0.6);">Neden Biz?</div>
      <h2 class="contact-title">17+ yıllık<br><em>uzmanlık</em></h2>
      <div class="contact-details">
        <div class="contact-row">
          <div class="contact-row-label">✦</div>
          <div>Akademik eğitim altyapısıyla sanatsal mükemmellik</div>
        </div>
        <div class="contact-row">
          <div class="contact-row-label">◎</div>
          <div>500+ başarıyla tamamlanan proje</div>
        </div>
        <div class="contact-row">
          <div class="contact-row-label">⬡</div>
          <div>Profesyonel sanatçı sınıfı malzemeler</div>
        </div>
        <div class="contact-row">
          <div class="contact-row-label">◇</div>
          <div>Proje sonuna kadar tam destek</div>
        </div>
      </div>
    </div>

    <div class="form-wrapper reveal">
      <form method="POST" action="<?= SITE_URL ?>/trex/controller/function.php">
        <input type="hidden" name="randevu" value="1">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Adınız Soyadınız</label>
            <input class="form-input" type="text" name="ad_soyad" placeholder="Ad Soyad" required>
          </div>
          <div class="form-group">
            <label class="form-label">Telefon</label>
            <input class="form-input" type="tel" name="telefon" placeholder="05xx xxx xx xx" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">E-posta</label>
          <input class="form-input" type="email" name="email" placeholder="ornek@email.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Hizmet Türü</label>
          <select class="form-select form-input" name="hizmet">
            <option value="">Seçiniz…</option>
            <?php foreach ($hizmetler as $h): ?>
            <option value="<?= htmlspecialchars($h['baslik']) ?>"><?= htmlspecialchars($h['baslik']) ?></option>
            <?php endforeach; ?>
            <option value="Diğer">Diğer</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tercih Ettiğiniz Tarih</label>
          <input class="form-input" type="date" name="tarih">
        </div>
        <div class="form-group">
          <label class="form-label">Proje Detayları</label>
          <textarea class="form-textarea form-input" name="aciklama" placeholder="Mekan türü, boyutlar, beklentileriniz…" required></textarea>
        </div>
        <button type="submit" class="form-submit">Teklif İste →</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
