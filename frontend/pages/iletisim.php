<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'İletişim – ' . ayar('site_adi');
$meta_desc    = 'Bizimle iletişime geçin, projeniz için teklif alın.';
$sayfa_baslik = 'İletişim';

$hizmetler = $pdo->query("SELECT baslik FROM hizmetler WHERE durum=1 ORDER BY sira ASC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">İletişim</div>
  <h1 class="page-hero-title">Projenizi Konuşalım</h1>
  <p class="page-hero-sub">En kısa sürede size dönüş yapacağız.</p>
</div>

<section id="siparis" style="padding:80px 48px;">
  <div class="contact-grid">
    <div class="contact-info reveal">
      <div class="section-tag" style="color:rgba(253,250,246,0.6);">İletişim</div>
      <h2 class="contact-title">
        Projenizi birlikte <em>hayata geçirelim</em>
      </h2>
      <div class="contact-details">
        <?php $adres = ayar('adres'); if ($adres): ?>
        <div class="contact-row">
          <div class="contact-row-label">Adres</div>
          <div><?= nl2br(htmlspecialchars($adres)) ?></div>
        </div>
        <?php endif; ?>
        <?php $tel = ayar('telefon'); if ($tel): ?>
        <div class="contact-row">
          <div class="contact-row-label">Telefon</div>
          <a href="tel:<?= preg_replace('/\s/','',$tel) ?>" style="color:inherit;"><?= htmlspecialchars($tel) ?></a>
        </div>
        <?php endif; ?>
        <?php $email = ayar('email'); if ($email): ?>
        <div class="contact-row">
          <div class="contact-row-label">E-posta</div>
          <a href="mailto:<?= htmlspecialchars($email) ?>" style="color:inherit;"><?= htmlspecialchars($email) ?></a>
        </div>
        <?php endif; ?>
        <?php $calisma = ayar('calisma_saatleri'); if ($calisma): ?>
        <div class="contact-row">
          <div class="contact-row-label">Saatler</div>
          <div><?= nl2br(htmlspecialchars($calisma)) ?></div>
        </div>
        <?php endif; ?>
      </div>
      <?php $wa_tel = ayar('whatsapp') ?: ayar('telefon'); if ($wa_tel): ?>
      <?php $wa_link = 'https://api.whatsapp.com/send/?phone=90'.preg_replace('/\D/','',$wa_tel); ?>
      <a href="<?= $wa_link ?>" target="_blank" class="wa-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.555 4.122 1.524 5.855L0 24l6.345-1.497A11.962 11.962 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.019-1.376l-.36-.214-3.732.881.937-3.617-.234-.372A9.785 9.785 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182S21.818 6.578 21.818 12 17.422 21.818 12 21.818z"/></svg>
        <span>WhatsApp ile Ulaşın</span>
      </a>
      <?php endif; ?>
    </div>

    <div class="form-wrapper reveal">
      <form method="POST" action="<?= SITE_URL ?>/trex/controller/function.php">
        <input type="hidden" name="iletisimform" value="1">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Adınız</label>
            <input class="form-input" type="text" name="ad_soyad" placeholder="Adınız Soyadınız" required>
          </div>
          <div class="form-group">
            <label class="form-label">Telefon</label>
            <input class="form-input" type="tel" name="telefon" placeholder="05xx xxx xx xx">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">E-posta</label>
          <input class="form-input" type="email" name="email" placeholder="ornek@email.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konu</label>
          <select class="form-select form-input" name="konu">
            <option value="">Seçiniz…</option>
            <?php foreach ($hizmetler as $h): ?>
            <option value="<?= htmlspecialchars($h['baslik']) ?>"><?= htmlspecialchars($h['baslik']) ?></option>
            <?php endforeach; ?>
            <option value="Diğer">Diğer</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Mesajınız</label>
          <textarea class="form-textarea form-input" name="mesaj" placeholder="Bize projenizi anlatın…" required></textarea>
        </div>
        <button type="submit" class="form-submit">Gönder →</button>
      </form>
    </div>
  </div>
</section>

<?php if (ayar('harita_embed')): ?>
<div style="width:100%;height:400px;overflow:hidden;filter:grayscale(30%);">
  <?= ayar('harita_embed') ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
