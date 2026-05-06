<?php
// ── Homepage ─────────────────────────────────────────────────────
require_once __DIR__ . '/trex/config/db.php';
require_once __DIR__ . '/trex/config/session.php';

$meta_title    = ayar('site_adi') . ' – ' . ayar('site_slogan');
$meta_desc     = ayar('meta_aciklama');
$meta_keywords = ayar('meta_anahtar');

// ── DB Queries ──
$sliderlar = $pdo->query("SELECT * FROM slider WHERE durum=1 ORDER BY sira ASC, id ASC")->fetchAll();
$hizmetler = $pdo->query("SELECT * FROM hizmetler WHERE durum=1 ORDER BY sira ASC, id ASC LIMIT 8")->fetchAll();
$kategoriler = $pdo->query("
    SELECT k.*,
           (SELECT u.gorsel FROM urunler u WHERE u.kategori_id=k.id AND u.gorsel!='' AND u.durum=1 ORDER BY u.sira ASC, u.id ASC LIMIT 1) as temsil_gorsel,
           (SELECT COUNT(*) FROM urunler u WHERE u.kategori_id=k.id AND u.durum=1) as urun_sayisi
    FROM urun_kategorileri k WHERE k.durum=1 ORDER BY k.sira ASC, k.id ASC
")->fetchAll();
$urunler = $pdo->query("SELECT u.*, k.baslik as kat_ad, k.slug as kat_slug FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.durum=1 ORDER BY u.sira ASC, u.id ASC LIMIT 12")->fetchAll();
$referanslar = $pdo->query("SELECT * FROM referanslar WHERE durum=1 ORDER BY sira ASC, id ASC LIMIT 8")->fetchAll();
$yorumlar  = $pdo->query("SELECT * FROM gorusler WHERE durum=1 ORDER BY sira ASC, id ASC LIMIT 6")->fetchAll();
$bloglar   = $pdo->query("SELECT b.*, k.baslik as kat_ad FROM blog b LEFT JOIN blog_kategorileri k ON b.kategori_id=k.id WHERE b.durum=1 ORDER BY b.yayin_tarihi DESC LIMIT 4")->fetchAll();
$sayaclar  = $pdo->query("SELECT * FROM sayaclar WHERE durum=1 ORDER BY sira ASC, id ASC")->fetchAll();

// Instagram images from settings
$instaGorsel = [];
for ($i = 1; $i <= 6; $i++) {
    $g = ayar('insta_gorsel_' . $i);
    if ($g) $instaGorsel[] = $g;
}

// Materials / Sertifikalar
$malzemeler = [
    ['icon'=>'✦','baslik'=>'GSF Heykel Bölümü','metin'=>'Güzel Sanatlar Fakültesi, Heykel Bölümü lisans derecesi. Üç boyutlu sanat ve form üzerine akademik eğitim.'],
    ['icon'=>'◎','baslik'=>'Resim İş Öğretmenliği','metin'=>'İkinci lisans olarak Resim İş Öğretmenliği bölümü mezunu. Pedagojik resim eğitimi sertifikası.'],
    ['icon'=>'⬡','baslik'=>'Yağlı & Akrilik Boya','metin'=>'Profesyonel sanatçı sınıfı boya malzemeleri. Uzun ömürlü ve solmaya dayanıklı pigmentler.'],
    ['icon'=>'◇','baslik'=>'Alçı & Rölyef Malzemeleri','metin'=>'Özel karışım alçı ve rölyef malzemeleri. Duvar yüzeylerine mükemmel uyum.'],
    ['icon'=>'△','baslik'=>'Organik Pigmentler','metin'=>'Çocuk odaları ve klinikler için özel olarak seçilen, toksik olmayan doğal boya malzemeleri.'],
    ['icon'=>'○','baslik'=>'17+ Yıl Deneyim','metin'=>'2006\'dan bu yana yüzlerce proje ve sergi. Her çalışmada titizlik, özen ve sanatsal mükemmellik.'],
];

require_once __DIR__ . '/frontend/includes/header.php';
?>

<!-- ═══ HERO ═══════════════════════════════════════════════════════ -->
<section id="hero">

  <!-- Left: warm text panel -->
  <div class="hero-left">
    <div class="hero-eyebrow" data-tr="Sanat · İstanbul · 2006'dan beri" data-en="Art · Istanbul · Since 2006">
      Sanat · İstanbul · 2006'dan beri
    </div>
    <?php if (!empty($sliderlar)): $ilk = $sliderlar[0]; ?>
      <h1 class="hero-title">
        <?php
          $baslik = htmlspecialchars($ilk['baslik'] ?: 'Yaşam Alanlarınızı');
          // Try to italicize last word
          $words = explode(' ', $baslik);
          if (count($words) > 1) {
              $last = array_pop($words);
              echo implode(' ', $words) . ' <em>' . $last . '</em>';
          } else { echo $baslik; }
        ?>
      </h1>
      <?php if ($ilk['altyazi']): ?>
      <p class="hero-subtitle"><?= htmlspecialchars($ilk['altyazi']) ?></p>
      <?php endif; ?>
    <?php else: ?>
      <h1 class="hero-title">Yaşam Alanlarını <em>Sanata</em></h1>
      <p class="hero-subtitle">Dönüştürüyoruz</p>
    <?php endif; ?>

    <p class="hero-quote" data-tr="Duvarlar birer tuval, mekanlar birer his — her çizgi, sizin ruhunuzdan bir yansıma." data-en="Walls are canvases, spaces are feelings — every stroke, a reflection of your spirit.">
      Duvarlar birer tuval, mekanlar birer his — her çizgi, sizin ruhunuzdan bir yansıma.
    </p>

    <div class="hero-actions">
      <?php if (!empty($sliderlar) && $sliderlar[0]['buton_metin']): ?>
      <a href="<?= htmlspecialchars($sliderlar[0]['buton_link'] ?: '#hizmetler') ?>" class="btn-primary">
        <?= htmlspecialchars($sliderlar[0]['buton_metin']) ?>
      </a>
      <?php else: ?>
      <a href="#hizmetler" class="btn-primary" data-tr="Hizmetleri Keşfet" data-en="Explore Services">Hizmetleri Keşfet</a>
      <?php endif; ?>
      <a href="#urunler" class="btn-outline" data-tr="Koleksiyonu Gör" data-en="View Collection">Koleksiyonu Gör</a>
    </div>

    <?php if (!empty($sayaclar)): ?>
    <div class="hero-stats">
      <?php foreach (array_slice($sayaclar, 0, 3) as $s): ?>
      <div>
        <div class="hero-stat-num" data-count="<?= (int)$s['deger'] ?>" data-suffix="<?= htmlspecialchars($s['birim'] ?? '+') ?>">
          <?= (int)$s['deger'] ?><?= htmlspecialchars($s['birim'] ?? '+') ?>
        </div>
        <div class="hero-stat-label"><?= htmlspecialchars($s['baslik']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="hero-stats">
      <div><div class="hero-stat-num">17+</div><div class="hero-stat-label">Yıl Deneyim</div></div>
      <div><div class="hero-stat-num">500+</div><div class="hero-stat-label">Tamamlanan Proje</div></div>
      <div><div class="hero-stat-num">8</div><div class="hero-stat-label">Hizmet Alanı</div></div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Right: sienna image panel -->
  <div class="hero-right">
    <?php
    $heroGorsel = '';
    foreach ($sliderlar as $s) { if ($s['gorsel']) { $heroGorsel = $s['gorsel']; break; } }
    $heroGorselAlt = ayar('hero_gorsel');
    if (!$heroGorsel && $heroGorselAlt) $heroGorsel = $heroGorselAlt;
    ?>
    <?php if ($heroGorsel): ?>
    <img src="<?= SITE_URL ?>/trex/assets/img/slider/<?= htmlspecialchars($heroGorsel) ?>"
         alt="<?= htmlspecialchars(ayar('site_adi')) ?>" id="heroMainImg">
    <?php else: ?>
    <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sienna),var(--dark));"></div>
    <?php endif; ?>
    <div class="hero-right-overlay">
      <span class="hero-right-label" data-tr="Küpeli Sanat Atölyesi" data-en="Küpeli Art Studio">Küpeli Sanat Atölyesi</span>
    </div>
    <?php if (count($sliderlar) > 1): ?>
    <div class="hero-nav">
      <?php foreach ($sliderlar as $i => $s): ?>
      <div class="hero-dot <?= $i===0?'active':'' ?>"
           data-img="<?= $s['gorsel'] ? SITE_URL.'/trex/assets/img/slider/'.htmlspecialchars($s['gorsel']) : '' ?>"
           onclick="heroGoTo(<?= $i ?>)"></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ═══ MARQUEE BAND ════════════════════════════════════════════ -->
<div class="marquee-band">
  <div class="marquee-track" id="marqueeTrack">
    <?php
    $items = ['Duvar Resmi','Çocuk Odası','Klinik Tasarımı','Tuval Çalışması','Rölyef','Atölye','Villa Projeleri','Mobilya Yenileme','Özgün Sanat'];
    $double = array_merge($items,$items);
    foreach ($double as $item): ?>
    <span class="marquee-item"><?= htmlspecialchars($item) ?><span class="marquee-dot">✦</span></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ═══ HİZMETLER ════════════════════════════════════════════════ -->
<section id="hizmetler">
  <div class="section-header reveal">
    <div class="section-tag">Hizmetler</div>
    <h2 class="section-title">Neler <em>Yapıyoruz</em></h2>
    <p class="section-sub">Her mekan, her yüzey, her hayal — size özel sanatsal çözümler.</p>
  </div>
  <div class="hizmetler-grid">
    <?php
    $hizmetIkonlar = ['✦','◎','⬡','◇','△','○','◈','◆'];
    foreach ($hizmetler as $hi => $h): ?>
    <div class="hizmet-card reveal reveal-delay-<?= ($hi%4)+1 ?>">
      <div class="hizmet-icon"><?= $hizmetIkonlar[$hi % count($hizmetIkonlar)] ?></div>
      <h3 class="hizmet-title"><?= htmlspecialchars($h['baslik']) ?></h3>
      <p class="hizmet-desc"><?= htmlspecialchars(mb_substr(strip_tags($h['ozet'] ?: $h['icerik']), 0, 100)) ?>…</p>
      <a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($h['slug']) ?>" class="hizmet-link">
        Detaylı Bilgi <span>→</span>
      </a>
    </div>
    <?php endforeach; ?>
    <?php if (empty($hizmetler)):
      $defaultH = [
        ['✦','Duvar Resimleri','Metrekareden bağımsız, özgün hikayeler anlatan duvar eserleri.'],
        ['◎','Çocuk Odası','Hayal gücünü besleyen, eğlenceli ve güvenli duvar tasarımları.'],
        ['⬡','Klinik & Ofis','Kurumsal kimliğinizi yansıtan, huzurlu mekan atmosferleri.'],
        ['◇','Tuval & Rölyef','Koleksiyonunuza değer katacak özgün tuval ve rölyef çalışmaları.'],
      ];
      foreach ($defaultH as $i => $dh): ?>
    <div class="hizmet-card reveal reveal-delay-<?= $i+1 ?>">
      <div class="hizmet-icon"><?= $dh[0] ?></div>
      <h3 class="hizmet-title"><?= $dh[1] ?></h3>
      <p class="hizmet-desc"><?= $dh[2] ?></p>
      <span class="hizmet-link">Detaylı Bilgi <span>→</span></span>
    </div>
    <?php endforeach; endif; ?>
  </div>
</section>

<!-- ═══ ÜRÜNLER / KOLEKSİYON ════════════════════════════════════ -->
<section id="urunler">
  <div class="urunler-header">
    <div class="reveal">
      <div class="section-tag">Koleksiyon</div>
      <h2 class="section-title" style="margin:0">Öne Çıkan <em>Eserler</em></h2>
    </div>
    <div class="filter-tabs">
      <button class="filter-tab active" data-kat="">Tümü</button>
      <?php foreach ($kategoriler as $kat): ?>
      <button class="filter-tab" data-kat="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['baslik']) ?></button>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="urunler-grid">
    <?php foreach ($urunler as $u): ?>
    <?php
      $gorselSrc = $u['gorsel'] ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']) : '';
      $katLink   = $u['kat_slug'] ? SITE_URL.'/kategori/'.htmlspecialchars($u['kat_slug']) : SITE_URL.'/koleksiyon';
    ?>
    <div class="urun-card" data-kat="<?= $u['kategori_id'] ?>"
         style="cursor:pointer;" onclick="window.location='<?= $katLink ?>'">
      <?php if ($gorselSrc): ?>
      <img src="<?= $gorselSrc ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" loading="lazy">
      <?php else: ?>
      <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sienna),var(--dark));"></div>
      <?php endif; ?>
      <div class="urun-overlay">
        <div class="urun-cat"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
        <div class="urun-title"><?= htmlspecialchars($u['baslik']) ?></div>
        <div class="urun-actions">
          <a href="<?= SITE_URL ?>/urun/<?= htmlspecialchars($u['slug']) ?>" class="urun-btn" onclick="event.stopPropagation()">Detay</a>
          <a href="<?= $katLink ?>" class="urun-btn" onclick="event.stopPropagation()">Kategori</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($urunler)):
      $colors = ['linear-gradient(145deg,#8B6B4A,#C9A87C)','linear-gradient(145deg,#3D2B1F,#6B4A30)','linear-gradient(145deg,#9A7A5A,#5A3E2B)','linear-gradient(145deg,#C9A87C,#8B6B4A)','linear-gradient(145deg,#6B4A30,#9A7A5A)','linear-gradient(145deg,#5A3E2B,#8B6B4A)'];
      for ($i=0;$i<6;$i++): ?>
    <div class="urun-card">
      <div style="width:100%;height:100%;background:<?= $colors[$i] ?>;"></div>
      <div class="urun-overlay">
        <div class="urun-cat">Eser</div>
        <div class="urun-title">Örnek Çalışma <?= $i+1 ?></div>
      </div>
    </div>
    <?php endfor; endif; ?>
  </div>

  <div style="text-align:center;padding:48px;">
    <a href="<?= SITE_URL ?>/koleksiyon" class="btn-outline">Tüm Koleksiyonu Gör</a>
  </div>
</section>

<!-- ═══ KATEGORİ VİTRİNİ ════════════════════════════════════════ -->
<?php if (!empty($kategoriler)): ?>
<section id="kategoriler">
  <div class="section-header reveal">
    <div class="section-tag">Kategoriler</div>
    <h2 class="section-title">Koleksiyon <em>Kategorileri</em></h2>
    <p class="section-sub">Tüm eserleri kategoriye göre keşfedin — her başlığa tıklayın.</p>
  </div>
  <div class="kat-vitrin-grid">
    <?php foreach ($kategoriler as $ki => $kat):
      $katGorsel = $kat['temsil_gorsel']
        ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($kat['temsil_gorsel'])
        : '';
      $bgColors  = ['linear-gradient(145deg,#8B6B4A,#C9A87C)','linear-gradient(145deg,#3D2B1F,#6B4A30)','linear-gradient(145deg,#9A7A5A,#5A3E2B)','linear-gradient(145deg,#C9A87C,#8B6B4A)','linear-gradient(145deg,#6B4A30,#9A7A5A)','linear-gradient(145deg,#5A3E2B,#8B6B4A)'];
    ?>
    <a href="<?= SITE_URL ?>/kategori/<?= htmlspecialchars($kat['slug']) ?>" class="kat-vitrin-card reveal reveal-delay-<?= ($ki%4)+1 ?>">
      <div class="kat-vitrin-img">
        <?php if ($katGorsel): ?>
        <img src="<?= $katGorsel ?>" alt="<?= htmlspecialchars($kat['baslik']) ?>" loading="lazy">
        <?php else: ?>
        <div style="width:100%;height:100%;background:<?= $bgColors[$ki % count($bgColors)] ?>;"></div>
        <?php endif; ?>
      </div>
      <div class="kat-vitrin-overlay">
        <div class="kat-vitrin-title"><?= htmlspecialchars($kat['baslik']) ?></div>
        <?php if ($kat['urun_sayisi'] > 0): ?>
        <div class="kat-vitrin-count"><?= (int)$kat['urun_sayisi'] ?> eser</div>
        <?php endif; ?>
        <div class="kat-vitrin-arrow">Keşfet →</div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ HAKKIMIZDA ═══════════════════════════════════════════════ -->
<section id="hakkimizda">
  <div class="hakkimizda-img">
    <?php $hakkiGorsel = ayar('hakkimizda_gorsel'); ?>
    <?php if ($hakkiGorsel): ?>
    <img src="<?= SITE_URL ?>/trex/assets/img/<?= htmlspecialchars($hakkiGorsel) ?>"
         alt="Hakkımızda" loading="lazy">
    <?php else: ?>
    <div style="width:100%;height:100%;background:linear-gradient(135deg,#1C130D,#3D2B1F);"></div>
    <?php endif; ?>
    <span class="hakkimizda-img-label">Küpeli Sanat Atölyesi, İstanbul</span>
  </div>
  <div class="hakkimizda-content reveal">
    <div class="section-tag">Hakkımızda</div>
    <h2 class="section-title">Sanatı <em>Yaşama</em><br>Taşıyoruz</h2>
    <p class="hakkimizda-text">
      <?= nl2br(htmlspecialchars(ayar('hakkimizda_metin') ?: '2006\'dan bu yana Küpeli Sanat olarak; duvar resimlerinden rölyeflere, çocuk odası tasarımlarından villa projelerine kadar binlerce metrekareye imza attık. Her çalışmamızda akademik eğitimimizin verdiği titizlik ve özgün artistik bakışı bir araya getiriyoruz.')) ?>
    </p>
    <div class="hakkimizda-stats">
      <?php if (!empty($sayaclar)): ?>
        <?php foreach (array_slice($sayaclar, 0, 3) as $s): ?>
        <div class="hakki-stat">
          <span class="hakki-stat-num" data-count="<?= (int)$s['deger'] ?>" data-suffix="<?= htmlspecialchars($s['birim'] ?? '+') ?>">
            <?= (int)$s['deger'] ?><?= htmlspecialchars($s['birim'] ?? '+') ?>
          </span>
          <span class="hakki-stat-label"><?= htmlspecialchars($s['baslik']) ?></span>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="hakki-stat"><span class="hakki-stat-num">500+</span><span class="hakki-stat-label">Proje</span></div>
        <div class="hakki-stat"><span class="hakki-stat-num">17+</span><span class="hakki-stat-label">Yıl</span></div>
        <div class="hakki-stat"><span class="hakki-stat-num">8</span><span class="hakki-stat-label">Hizmet</span></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ═══ REFERANSLAR ══════════════════════════════════════════════ -->
<?php if (!empty($referanslar)): ?>
<section id="referanslar">
  <div class="section-header reveal">
    <div class="section-tag">Referanslar</div>
    <h2 class="section-title">Birlikte Çalıştığımız <em>Mekanlar</em></h2>
  </div>
  <div class="referanslar-grid">
    <?php foreach ($referanslar as $r):
      $refGorsel = $r['logo'] ?? $r['gorsel'] ?? '';
    ?>
    <div class="referans-card" <?= !empty($r['link']) ? 'onclick="window.open(\''.htmlspecialchars($r['link']).'\',\'_blank\')" style="cursor:pointer;"' : '' ?>>
      <?php if ($refGorsel): ?>
      <img src="<?= SITE_URL ?>/trex/assets/img/referanslar/<?= htmlspecialchars($refGorsel) ?>"
           alt="<?= htmlspecialchars($r['baslik']) ?>" loading="lazy">
      <?php else: ?>
      <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sienna),var(--dark));display:flex;align-items:center;justify-content:center;">
        <span style="color:rgba(245,240,234,0.6);font-size:0.85rem;font-weight:300;letter-spacing:.08em;"><?= htmlspecialchars($r['baslik']) ?></span>
      </div>
      <?php endif; ?>
      <div class="referans-overlay">
        <span class="referans-name"><?= htmlspecialchars($r['baslik']) ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ YORUMLAR ═════════════════════════════════════════════════ -->
<?php if (!empty($yorumlar)): ?>
<section id="yorumlar">
  <div class="section-header reveal">
    <div class="section-tag">Müşteri Yorumları</div>
    <h2 class="section-title">Onlar <em>Anlatsın</em></h2>
  </div>
  <div class="yorumlar-grid">
    <?php foreach ($yorumlar as $yi => $y): ?>
    <div class="yorum-card reveal reveal-delay-<?= ($yi%3)+1 ?>">
      <div class="yorum-stars">★★★★★</div>
      <p class="yorum-text">"<?= htmlspecialchars($y['yorum'] ?: $y['metin'] ?? '') ?>"</p>
      <div class="yorum-author">
        <?php if (!empty($y['gorsel'])): ?>
        <img class="yorum-avatar" src="<?= SITE_URL ?>/trex/assets/img/gorusler/<?= htmlspecialchars($y['gorsel']) ?>" alt="">
        <?php else: ?>
        <div class="yorum-avatar-placeholder"><?= mb_substr($y['ad_soyad'] ?? $y['isim'] ?? $y['ad'] ?? 'M', 0, 1) ?></div>
        <?php endif; ?>
        <div>
          <div class="yorum-name"><?= htmlspecialchars($y['ad_soyad'] ?? $y['isim'] ?? $y['ad'] ?? '') ?></div>
          <div class="yorum-role"><?= htmlspecialchars($y['unvan'] ?? $y['konum'] ?? '') ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ BLOG ══════════════════════════════════════════════════════ -->
<?php if (!empty($bloglar)): ?>
<section id="blog">
  <div class="section-header reveal">
    <div class="section-tag">Blog & İlham</div>
    <h2 class="section-title">Sanat Dünyasından <em>Yazılar</em></h2>
  </div>
  <div class="blog-grid">
    <?php foreach ($bloglar as $bi => $b): ?>
    <a href="<?= SITE_URL ?>/blog/<?= htmlspecialchars($b['slug']) ?>" class="blog-card">
      <div class="blog-img">
        <?php if ($b['gorsel']): ?>
        <img src="<?= SITE_URL ?>/trex/assets/img/blog/<?= htmlspecialchars($b['gorsel']) ?>"
             alt="<?= htmlspecialchars($b['baslik']) ?>" loading="lazy">
        <?php else: ?>
        <?php
        $bgColors = ['linear-gradient(145deg,#8B6B4A,#C9A87C)','linear-gradient(145deg,#9A7A5A,#5A3E2B)','linear-gradient(145deg,#C9A87C,#8B6B4A)','linear-gradient(145deg,#3D2B1F,#6B4A30)'];
        ?>
        <div style="width:100%;height:100%;<?= $bgColors[$bi%4] ?>;"></div>
        <?php endif; ?>
      </div>
      <div class="blog-content">
        <div class="blog-cat"><?= htmlspecialchars($b['kat_ad'] ?: 'Makale') ?></div>
        <div class="blog-title"><?= htmlspecialchars($b['baslik']) ?></div>
        <div class="blog-date"><?= $b['yayin_tarihi'] ? date('F Y', strtotime($b['yayin_tarihi'])) : '' ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;padding:48px;">
    <a href="<?= SITE_URL ?>/blog" class="btn-outline">Tüm Yazıları Gör</a>
  </div>
</section>
<?php endif; ?>

<!-- ═══ INSTAGRAM ════════════════════════════════════════════════ -->
<?php if (!empty($instaGorsel) || ayar('instagram')): ?>
<section id="instagram">
  <div class="insta-header">
    <div>
      <div class="section-tag" style="color:rgba(201,168,124,0.7);">Sosyal Medya</div>
      <h2 class="section-title" style="color:var(--cream);">Instagram'da <em>takip edin</em></h2>
    </div>
    <?php $igUrl = ayar('instagram'); ?>
    <?php if ($igUrl): ?>
    <a href="<?= htmlspecialchars($igUrl) ?>" target="_blank" class="insta-handle">@kupelisanat</a>
    <?php endif; ?>
  </div>
  <div class="insta-grid">
    <?php
    $colors2 = [
      'linear-gradient(135deg,#8B6B4A,#C9A87C)',
      'linear-gradient(135deg,#6B4A30,#9A7A5A)',
      'linear-gradient(135deg,#C9A87C,#8B6B4A)',
      'linear-gradient(135deg,#3D2B1F,#6B4A30)',
      'linear-gradient(135deg,#9A7A5A,#C9A87C)',
      'linear-gradient(135deg,#5A3E2B,#8B6B4A)',
    ];
    for ($i = 0; $i < 6; $i++):
      $ig = $instaGorsel[$i] ?? null;
    ?>
    <div class="insta-item" <?= $igUrl ? 'onclick="window.open(\''.htmlspecialchars($igUrl).'\',\'_blank\')"' : '' ?>>
      <?php if ($ig): ?>
      <img src="<?= SITE_URL ?>/trex/assets/img/instagram/<?= htmlspecialchars($ig) ?>" alt="" loading="lazy">
      <?php else: ?>
      <div style="width:100%;height:100%;background:<?= $colors2[$i] ?>;"></div>
      <?php endif; ?>
    </div>
    <?php endfor; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══ SERTİFİKALAR / MALZEMELER ══════════════════════════════ -->
<section id="sertifikalar">
  <div class="section-header reveal">
    <div class="section-tag">Kalite & Malzeme</div>
    <h2 class="section-title"><em>Eğitim</em> & Malzemeler</h2>
    <p class="section-sub">Her projede sertifikalı eğitimden gelen bilgi ve yüksek kaliteli malzemeler kullanılır.</p>
  </div>
  <div class="materials-grid">
    <?php foreach ($malzemeler as $mi => $m): ?>
    <div class="material-card reveal reveal-delay-<?= ($mi%3)+1 ?>">
      <div class="material-icon"><?= $m['icon'] ?></div>
      <div class="material-name"><?= htmlspecialchars($m['baslik']) ?></div>
      <div class="material-desc"><?= htmlspecialchars($m['metin']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ═══ TÜM SAYFALARIMIZ ════════════════════════════════════════ -->
<section id="sayfalar">
  <div class="section-header reveal">
    <div class="section-tag">Site Haritası</div>
    <h2 class="section-title">Tüm <em>Sayfalarımız</em></h2>
    <p class="section-sub">İhtiyacınız olan bölüme hızlıca ulaşın.</p>
  </div>
  <div class="sayfalar-grid">

    <!-- Koleksiyon & Kategoriler -->
    <div class="sayfa-grup reveal">
      <div class="sayfa-grup-baslik">🎨 Koleksiyon</div>
      <ul class="sayfa-list">
        <li><a href="<?= SITE_URL ?>/koleksiyon">Tüm Eserler</a></li>
        <?php foreach ($kategoriler as $kat): ?>
        <li><a href="<?= SITE_URL ?>/kategori/<?= htmlspecialchars($kat['slug']) ?>"><?= htmlspecialchars($kat['baslik']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Hizmetler -->
    <div class="sayfa-grup reveal reveal-delay-2">
      <div class="sayfa-grup-baslik">✦ Hizmetler</div>
      <ul class="sayfa-list">
        <li><a href="<?= SITE_URL ?>/hizmetler">Tüm Hizmetler</a></li>
        <?php foreach ($hizmetler as $h): ?>
        <li><a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($h['slug']) ?>"><?= htmlspecialchars($h['baslik']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Blog -->
    <div class="sayfa-grup reveal reveal-delay-3">
      <div class="sayfa-grup-baslik">📝 Blog & İlham</div>
      <ul class="sayfa-list">
        <li><a href="<?= SITE_URL ?>/blog">Tüm Yazılar</a></li>
        <?php foreach ($bloglar as $b): ?>
        <li><a href="<?= SITE_URL ?>/blog/<?= htmlspecialchars($b['slug']) ?>"><?= htmlspecialchars(mb_substr($b['baslik'],0,40)) ?><?= mb_strlen($b['baslik'])>40?'…':'' ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Kurumsal -->
    <div class="sayfa-grup reveal reveal-delay-4">
      <div class="sayfa-grup-baslik">🏛️ Kurumsal</div>
      <ul class="sayfa-list">
        <li><a href="<?= SITE_URL ?>/hakkimizda">Hakkımızda</a></li>
        <li><a href="<?= SITE_URL ?>/referanslar">Referanslar</a></li>
        <li><a href="<?= SITE_URL ?>/galeri">Galeri</a></li>
        <li><a href="<?= SITE_URL ?>/iletisim">İletişim</a></li>
        <li><a href="#siparis">Teklif Al</a></li>
      </ul>
    </div>

  </div>
</section>

<!-- ═══ SİPARİŞ FORMU ════════════════════════════════════════════ -->
<section id="siparis">
  <div class="contact-grid">
    <!-- Left info -->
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
      </div>
      <?php $wa_tel = ayar('whatsapp') ?: ayar('telefon'); if ($wa_tel): ?>
      <?php $wa_link = 'https://api.whatsapp.com/send/?phone=90'.preg_replace('/\D/','',$wa_tel); ?>
      <a href="<?= $wa_link ?>" target="_blank" class="wa-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.555 4.122 1.524 5.855L0 24l6.345-1.497A11.962 11.962 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.019-1.376l-.36-.214-3.732.881.937-3.617-.234-.372A9.785 9.785 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182S21.818 6.578 21.818 12 17.422 21.818 12 21.818z"/></svg>
        <span>WhatsApp ile Ulaşın</span>
      </a>
      <?php endif; ?>
    </div>

    <!-- Right form -->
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
          <label class="form-label">Hizmet Türü</label>
          <select class="form-select form-input" name="konu">
            <option value="">Seçiniz…</option>
            <?php foreach ($hizmetler as $h): ?>
            <option value="<?= htmlspecialchars($h['baslik']) ?>"><?= htmlspecialchars($h['baslik']) ?></option>
            <?php endforeach; ?>
            <?php if (empty($hizmetler)):
              $opts=['Duvar Resmi','Çocuk Odası','Klinik / Ofis','Tuval / Rölyef','Atölye / Workshop','Mobilya Yenileme','Villa Çalışması','Diğer'];
              foreach ($opts as $o): ?>
            <option value="<?= htmlspecialchars($o) ?>"><?= htmlspecialchars($o) ?></option>
            <?php endforeach; endif; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Projenizi Anlatın</label>
          <textarea class="form-textarea form-input" name="mesaj" placeholder="Mekan türü, boyutlar, beklentileriniz…" required></textarea>
        </div>
        <button type="submit" class="form-submit">Teklif İste →</button>
      </form>
    </div>
  </div>
</section>

<?php
$extra_js = <<<JS
<script>
// Hero image switcher
var _heroImgs = [];
var _heroIdx  = 0;
document.querySelectorAll('.hero-dot[data-img]').forEach(function(d) {
  var src = d.getAttribute('data-img');
  if (src) _heroImgs.push(src);
});
function heroGoTo(idx) {
  var img = document.getElementById('heroMainImg');
  var dots = document.querySelectorAll('.hero-dot');
  _heroIdx = idx;
  if (img && _heroImgs[idx]) img.src = _heroImgs[idx];
  dots.forEach(function(d,i){ d.classList.toggle('active', i===idx); });
}
</script>
JS;
require_once __DIR__ . '/frontend/includes/footer.php';
?>
