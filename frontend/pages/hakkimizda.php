<?php
require_once __DIR__ . '/../../trex/config/db.php';

// sayfalar tablosundan içerik
$stmt = $pdo->prepare("SELECT * FROM sayfalar WHERE slug='hakkimizda' AND durum=1");
$stmt->execute();
$sayfa = $stmt->fetch();

// Ayarlardan ek içerik
$hakkiMetin   = ayar('hakkimizda_metin') ?: ($sayfa['icerik'] ?? '');
$hakkiGorsel  = ayar('hakkimizda_gorsel') ?: ($sayfa['gorsel'] ?? '');

// Sayaçlar
$sayaclar = $pdo->query("SELECT * FROM sayaclar WHERE durum=1 ORDER BY sira ASC")->fetchAll();

// Hizmetler
$hizmetler = $pdo->query("SELECT * FROM hizmetler WHERE durum=1 ORDER BY sira ASC")->fetchAll();

// Referanslar
$referanslar = $pdo->query("SELECT * FROM referanslar WHERE durum=1 ORDER BY sira ASC")->fetchAll();

// Yorumlar
$yorumlar = $pdo->query("SELECT * FROM gorusler WHERE durum=1 ORDER BY sira ASC LIMIT 6")->fetchAll();

$meta_title = 'Hakkımızda – ' . ayar('site_adi');
$meta_desc  = mb_substr(strip_tags($hakkiMetin), 0, 160);
$sayfa_baslik = 'Hakkımızda';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- ═══ HERO ════════════════════════════════════════════════════ -->
<div class="page-hero">
  <div class="section-tag page-hero-tag">Küpeli Sanat</div>
  <h1 class="page-hero-title">Hakkımızda</h1>
  <p class="page-hero-sub">Sanatı yaşam alanlarınıza taşıyan atölye — 2006'dan bu yana.</p>
</div>

<!-- ═══ ANA İÇERİK ══════════════════════════════════════════════ -->
<section style="display:grid;grid-template-columns:1fr 1fr;gap:0;min-height:520px;">

  <!-- Sol: Görsel -->
  <div style="position:relative;overflow:hidden;min-height:420px;background:linear-gradient(135deg,#1C130D,#3D2B1F);">
    <?php if ($hakkiGorsel): ?>
    <img src="<?= SITE_URL ?>/trex/assets/img/<?= htmlspecialchars($hakkiGorsel) ?>"
         alt="Küpeli Sanat Atölyesi"
         style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
    <?php endif; ?>
    <div style="position:absolute;bottom:24px;left:24px;background:var(--sienna);color:var(--cream);padding:8px 18px;font-size:0.78rem;letter-spacing:.12em;text-transform:uppercase;">
      Küpeli Sanat Atölyesi, İstanbul
    </div>
  </div>

  <!-- Sağ: Metin -->
  <div style="background:var(--dark);color:var(--cream);padding:64px 56px;display:flex;flex-direction:column;justify-content:center;">
    <div class="section-tag" style="color:rgba(201,168,124,0.7);">Hikayemiz</div>
    <h2 style="font-family:var(--font-serif);font-size:2.2rem;font-weight:300;margin:12px 0 24px;line-height:1.25;">
      Sanatı <em style="color:var(--sienna);">Yaşama</em> Taşıyoruz
    </h2>
    <div style="font-size:0.95rem;font-weight:300;line-height:1.8;color:rgba(245,240,234,0.8);">
      <?php if (!empty(strip_tags($hakkiMetin))): ?>
        <?= nl2br(htmlspecialchars(strip_tags($hakkiMetin))) ?>
      <?php else: ?>
        <p>2006'dan bu yana Küpeli Sanat olarak; duvar resimlerinden rölyeflere, çocuk odası tasarımlarından villa projelerine kadar binlerce metrekareye imza attık.</p>
        <p style="margin-top:16px;">Her çalışmamızda akademik eğitimimizin verdiği titizlik ve özgün artistik bakışı bir araya getiriyoruz.</p>
      <?php endif; ?>
    </div>
    <div style="margin-top:32px;display:flex;gap:12px;">
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary">Teklif Al →</a>
      <a href="<?= SITE_URL ?>/hizmetler" class="btn-outline" style="border-color:rgba(245,240,234,0.3);color:var(--cream);">Hizmetlerimiz</a>
    </div>
  </div>
</section>

<!-- ═══ SAYAÇLAR ════════════════════════════════════════════════ -->
<?php if (!empty($sayaclar)): ?>
<section style="background:var(--sienna);padding:56px 48px;">
  <div style="display:grid;grid-template-columns:repeat(<?= min(count($sayaclar),4) ?>,1fr);gap:24px;max-width:900px;margin:0 auto;text-align:center;">
    <?php foreach (array_slice($sayaclar,0,4) as $s): ?>
    <div>
      <div style="font-family:var(--font-serif);font-size:2.8rem;font-weight:300;color:var(--cream);">
        <?= (int)$s['deger'] ?><?= htmlspecialchars($s['birim'] ?? '+') ?>
      </div>
      <div style="font-size:0.78rem;letter-spacing:.14em;text-transform:uppercase;color:rgba(253,250,246,0.7);margin-top:6px;">
        <?= htmlspecialchars($s['baslik']) ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php else: ?>
<section style="background:var(--sienna);padding:56px 48px;">
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:700px;margin:0 auto;text-align:center;">
    <?php foreach ([['500+','Tamamlanan Proje'],['17+','Yıl Deneyim'],['8','Hizmet Alanı']] as $st): ?>
    <div>
      <div style="font-family:var(--font-serif);font-size:2.8rem;font-weight:300;color:var(--cream);"><?= $st[0] ?></div>
      <div style="font-size:0.78rem;letter-spacing:.14em;text-transform:uppercase;color:rgba(253,250,246,0.7);margin-top:6px;"><?= $st[1] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ HİZMETLERİMİZ ═══════════════════════════════════════════ -->
<?php if (!empty($hizmetler)): ?>
<section style="padding:80px 48px;background:var(--warm);">
  <div class="section-header reveal" style="padding:0 0 48px;">
    <div class="section-tag">Uzmanlık Alanları</div>
    <h2 class="section-title">Neler <em>Yapıyoruz</em></h2>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:2px;max-width:1280px;margin:0 auto;">
    <?php $hizIkonlar=['✦','◎','⬡','◇','△','○','◈','◆']; ?>
    <?php foreach ($hizmetler as $hi => $h): ?>
    <a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($h['slug']) ?>"
       style="background:#fff;padding:36px 28px;text-decoration:none;color:var(--dark);display:block;transition:background .2s;"
       onmouseover="this.style.background='var(--sienna)';this.style.color='var(--cream)'"
       onmouseout="this.style.background='#fff';this.style.color='var(--dark)'">
      <div style="font-size:1.4rem;margin-bottom:16px;opacity:.6;"><?= $hizIkonlar[$hi%count($hizIkonlar)] ?></div>
      <div style="font-family:var(--font-serif);font-size:1.15rem;font-weight:400;margin-bottom:10px;"><?= htmlspecialchars($h['baslik']) ?></div>
      <div style="font-size:0.82rem;font-weight:300;opacity:.65;line-height:1.5;"><?= htmlspecialchars(mb_substr(strip_tags($h['ozet']??''),0,80)) ?>…</div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ REFERANSLAR ════════════════════════════════════════════ -->
<?php if (!empty($referanslar)): ?>
<section style="padding:80px 48px;background:var(--cream);">
  <div class="section-header reveal" style="padding:0 0 48px;">
    <div class="section-tag">Referanslar</div>
    <h2 class="section-title">Birlikte Çalıştığımız <em>Mekanlar</em></h2>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:16px;justify-content:center;max-width:1000px;margin:0 auto;">
    <?php foreach ($referanslar as $r):
      $logo = $r['logo'] ?? $r['gorsel'] ?? '';
    ?>
    <div style="background:#fff;padding:20px 28px;min-width:140px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);"
         <?= !empty($r['link']) ? 'onclick="window.open(\''.htmlspecialchars($r['link']).'\',\'_blank\')" style="cursor:pointer;background:#fff;padding:20px 28px;min-width:140px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);"' : '' ?>>
      <?php if ($logo): ?>
      <img src="<?= SITE_URL ?>/trex/assets/img/referanslar/<?= htmlspecialchars($logo) ?>"
           alt="<?= htmlspecialchars($r['baslik']) ?>"
           style="max-height:48px;max-width:120px;object-fit:contain;">
      <?php else: ?>
      <div style="font-size:0.85rem;font-weight:400;color:var(--muted);"><?= htmlspecialchars($r['baslik']) ?></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ MÜŞTERİ YORUMLARI ══════════════════════════════════════ -->
<?php if (!empty($yorumlar)): ?>
<section style="padding:80px 48px;background:var(--dark);">
  <div class="section-header reveal" style="padding:0 0 48px;">
    <div class="section-tag" style="color:rgba(201,168,124,0.7);">Müşteri Yorumları</div>
    <h2 class="section-title" style="color:var(--cream);">Onlar <em>Anlatsın</em></h2>
  </div>
  <div class="yorumlar-grid" style="max-width:1100px;margin:0 auto;">
    <?php foreach ($yorumlar as $yi => $y): ?>
    <div class="yorum-card" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);">
      <div class="yorum-stars">★★★★★</div>
      <p class="yorum-text" style="color:rgba(245,240,234,0.8);">"<?= htmlspecialchars($y['yorum'] ?? '') ?>"</p>
      <div class="yorum-author">
        <?php if (!empty($y['gorsel'])): ?>
        <img class="yorum-avatar" src="<?= SITE_URL ?>/trex/assets/img/gorusler/<?= htmlspecialchars($y['gorsel']) ?>" alt="">
        <?php else: ?>
        <div class="yorum-avatar-placeholder"><?= mb_substr($y['ad_soyad'] ?? 'M', 0, 1) ?></div>
        <?php endif; ?>
        <div>
          <div class="yorum-name" style="color:var(--cream);"><?= htmlspecialchars($y['ad_soyad'] ?? '') ?></div>
          <div class="yorum-role"><?= htmlspecialchars($y['unvan'] ?? '') ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ CTA ══════════════════════════════════════════════════════ -->
<section style="background:var(--sienna);padding:80px 48px;text-align:center;">
  <div class="section-tag" style="color:rgba(253,250,246,0.6);">Bir Adım Atın</div>
  <h2 style="font-family:var(--font-serif);font-size:2.5rem;font-weight:300;color:var(--cream);margin:16px 0 24px;line-height:1.2;">
    Projenizi birlikte <em>hayata geçirelim</em>
  </h2>
  <p style="font-size:1rem;font-weight:300;color:rgba(253,250,246,0.8);max-width:480px;margin:0 auto 36px;">
    Hayalinizi anlatın, size özel sanatsal çözüm üretelim.
  </p>
  <a href="<?= SITE_URL ?>/#siparis" class="btn-primary" style="background:var(--cream);color:var(--dark);font-size:1rem;padding:16px 40px;">
    Ücretsiz Teklif Al →
  </a>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
