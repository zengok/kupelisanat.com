<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT u.*, k.baslik as kat_ad FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.slug=? AND u.durum=1");
$stmt->execute([$slug]);
$u = $stmt->fetch();
if (!$u) { header('Location: ' . SITE_URL . '/koleksiyon'); exit; }

$meta_title   = htmlspecialchars($u['baslik']) . ' – ' . ayar('site_adi');
$meta_desc    = mb_substr(strip_tags($u['meta_desc'] ?: $u['ozet'] ?: $u['icerik'] ?? ''), 0, 160);
$meta_og_image = $u['gorsel'] ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']) : '';
$sayfa_baslik  = $u['baslik'];

$gorseller = array_filter([
    $u['gorsel']  ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel'])  : null,
    !empty($u['gorsel2']) ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel2']) : null,
    !empty($u['gorsel3']) ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel3']) : null,
]);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero" style="padding-bottom:40px;">
  <div class="section-tag page-hero-tag"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
  <h1 class="page-hero-title"><?= htmlspecialchars($u['baslik']) ?></h1>
</div>

<div class="urun-detail-grid">
  <div class="urun-detail-gallery">
    <div class="urun-detail-main" id="mainThumb"
         onclick="openLightbox('<?= $gorseller ? reset($gorseller) : '' ?>', <?= json_encode(array_values($gorseller)) ?>, 0)">
      <?php if ($gorseller): ?>
      <img src="<?= reset($gorseller) ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" id="mainImg">
      <?php endif; ?>
    </div>
    <?php if (count($gorseller) > 1): ?>
    <div class="urun-detail-thumbs">
      <?php foreach (array_values($gorseller) as $gi => $g): ?>
      <div class="urun-detail-thumb <?= $gi===0?'active':'' ?>" onclick="switchImg('<?= $g ?>',<?= $gi ?>)">
        <img src="<?= $g ?>" alt="" loading="lazy">
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="urun-detail-info">
    <div class="section-tag"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
    <h2 style="font-family:var(--font-serif);font-size:2rem;font-weight:300;color:var(--dark);margin:8px 0;">
      <?= htmlspecialchars($u['baslik']) ?>
    </h2>
    <?php if (!empty($u['fiyat'])): ?>
    <div class="urun-price"><?= number_format($u['fiyat'], 2, ',', '.') ?> ₺</div>
    <?php endif; ?>
    <?php if (!empty($u['ozet'])): ?>
    <p style="font-size:1.05rem;color:var(--muted);font-weight:300;line-height:1.7;margin-bottom:24px;"><?= nl2br(htmlspecialchars($u['ozet'])) ?></p>
    <?php endif; ?>
    <?php if (!empty($u['icerik'])): ?>
    <div class="prose" style="margin-bottom:24px;"><?= $u['icerik'] ?></div>
    <?php endif; ?>
    <?php if (!empty($u['malzeme']) || !empty($u['boyut'])): ?>
    <div style="display:flex;gap:24px;flex-wrap:wrap;padding:20px;background:var(--warm);margin-bottom:32px;">
      <?php if (!empty($u['boyut'])): ?>
      <div><div style="font-size:0.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--sienna);margin-bottom:4px;">Boyut</div>
      <div style="font-size:0.9rem;font-weight:300;"><?= htmlspecialchars($u['boyut']) ?></div></div>
      <?php endif; ?>
      <?php if (!empty($u['malzeme'])): ?>
      <div><div style="font-size:0.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--sienna);margin-bottom:4px;">Malzeme</div>
      <div style="font-size:0.9rem;font-weight:300;"><?= htmlspecialchars($u['malzeme']) ?></div></div>
      <?php endif; ?>
      <?php if (!empty($u['fiyat'])): ?>
      <div><div style="font-size:0.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--sienna);margin-bottom:4px;">Fiyat</div>
      <div style="font-size:1.1rem;font-weight:400;"><?= number_format((float)$u['fiyat'],2,',','.') ?> <?= htmlspecialchars($u['para_birimi'] ?: '₺') ?></div></div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary">Teklif Al →</a>
      <a href="<?= SITE_URL ?>/koleksiyon" class="btn-outline">← Koleksiyona Dön</a>
    </div>
  </div>
</div>

<?php
$gorsArr = json_encode(array_values($gorseller));
$extra_js = <<<JS
<script>
var _thumbs = $gorsArr;
function switchImg(src, idx) {
  document.getElementById('mainImg').src = src;
  document.querySelectorAll('.urun-detail-thumb').forEach(function(t,i){
    t.classList.toggle('active', i===idx);
  });
}
</script>
JS;
require_once __DIR__ . '/../includes/footer.php';
?>
